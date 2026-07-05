<?php

namespace App\Http\Controllers;

use App\Models\LoanApplication;
use App\Models\EnforcementLog;
use App\Models\User;
use App\Models\Notification;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\RafikiSmsService;

class EnforcementController extends Controller
{

public function __construct(RafikiSmsService $smsService)
{
    $this->smsService = $smsService;
}
    
    // Main enforcement dashboard
    public function index()
    {
        return view('officer.enforcement.index');
    }
    
    // Get stats for dashboard (API)
    public function getStats()
    {
        $totalOverdue = LoanApplication::where('status', 'disbursed')
            ->where('due_date', '<', now())
            ->count();
            
        $overdueLoans = LoanApplication::where('status', 'disbursed')
            ->where('due_date', '<', now())
            ->get();
            
        $totalOutstanding = $overdueLoans->sum(function($loan) {
            return $loan->requested_amount - $loan->repayments->sum('amount_paid');
        });
        
        // Safely get total reminders
        $totalReminders = 0;
        $successful = 0;
        
        if (class_exists('App\Models\EnforcementLog')) {
            $totalReminders = EnforcementLog::count();
            $successful = EnforcementLog::where('status', 'sent')->count();
        }
        
        $successRate = $totalReminders > 0 ? round(($successful / $totalReminders) * 100, 2) : 0;
        
        return response()->json([
            'total_overdue' => $totalOverdue,
            'total_outstanding' => $totalOutstanding,
            'total_reminders' => $totalReminders,
            'success_rate' => $successRate,
        ]);
    }
    
    // Get recent loans for dashboard (API)
    public function getRecentLoans()
    {
        $loans = LoanApplication::where('status', 'disbursed')
            ->where('due_date', '<', now())
            ->with(['debtor', 'loan.creditor'])
            ->orderBy('due_date', 'asc')
            ->limit(10)
            ->get();
            
        $result = [];
        foreach ($loans as $loan) {
            $outstanding = $loan->requested_amount - $loan->repayments->sum('amount_paid');
            $days_overdue = now()->diffInDays($loan->due_date);
            
            $result[] = [
                'id' => $loan->id,
                'debtor_name' => $loan->debtor->name,
                'debtor_email' => $loan->debtor->email,
                'debtor_phone' => $loan->debtor->phone,
                'outstanding' => $outstanding,
                'days_overdue' => $days_overdue,
                'enforcement_status' => $this->getEnforcementStatus($days_overdue),
            ];
        }
        
        return response()->json($result);
    }
    
    // Preview message for bulk SMS
    public function previewMessage(Request $request)
    {
        $type = $request->get('type', 'all');
        
        $messages = [
            'all' => "REMINDER: Dear debtor, your loan payment is due. Please make payment immediately.",
            'warning' => "⚠️ WARNING: Dear debtor, your loan is overdue. Please pay immediately.",
            'critical' => "🔴 CRITICAL: Dear debtor, your loan is significantly overdue. Immediate action required.",
            'escalated' => "❗ ESCALATED: Dear debtor, your case has been escalated due to non-payment.",
        ];
        
        return response()->json([
            'message' => $messages[$type] ?? $messages['all']
        ]);
    }
    
    // View all overdue loans
public function overdueLoans()
{
    $overdueLoans = LoanApplication::where('status', 'disbursed')
        ->where('due_date', '<', now())
        ->with(['debtor', 'loan.creditor', 'repayments'])
        ->orderBy('due_date', 'asc')
        ->get();

    foreach ($overdueLoans as $loan) {

        $paid = $loan->repayments->sum('amount_paid');
        $loan->outstanding = $loan->requested_amount - $paid;

        $loan->days_overdue = now()->diffInDays($loan->due_date);

        if ($loan->days_overdue >= 60) {

            $loan->enforcement_status = 'escalated';

            $loan->sms_preview =
                "ESCALATION: {$loan->debtor->name}, overdue {$loan->days_overdue} days. "
                . "Balance TZS " . number_format($loan->outstanding, 0) . ". Call officer.";

        } elseif ($loan->days_overdue >= 30) {

            $loan->enforcement_status = 'critical';

            $loan->sms_preview =
                "FINAL NOTICE: {$loan->debtor->name}, overdue {$loan->days_overdue} days. "
                . "Debt TZS " . number_format($loan->outstanding, 0) . ". Pay now.";

        } elseif ($loan->days_overdue >= 14) {

            $loan->enforcement_status = 'warning';

            $loan->sms_preview =
                "WARNING: {$loan->debtor->name}, overdue {$loan->days_overdue} days. "
                . "Pay TZS " . number_format($loan->outstanding, 0) . " ASAP.";

        } else {

            $loan->enforcement_status = 'normal';

            $loan->sms_preview =
                "REMINDER: {$loan->debtor->name}, loan due " .
                $loan->due_date->format('d/m/Y') .
                ". Pay TZS " . number_format($loan->outstanding, 0) . ".";
        }
    }

    $stats = [
        'total_overdue' => $overdueLoans->count(),
        'total_outstanding' => $overdueLoans->sum('outstanding'),
        'avg_days_overdue' => $overdueLoans->count()
            ? round($overdueLoans->avg('days_overdue'))
            : 0,
        'escalated_count' => $overdueLoans->where('enforcement_status', 'escalated')->count(),
        'critical_count' => $overdueLoans->where('enforcement_status', 'critical')->count(),
        'warning_count' => $overdueLoans->where('enforcement_status', 'warning')->count(),
    ];

    return view('officer.enforcement.overdue', compact('overdueLoans', 'stats'));
}
    
    // Send reminder to specific debtor (API)
public function sendReminder($id)
{
    $loan = LoanApplication::with([
        'debtor',
        'loan.creditor.assignedOfficer',
        'repayments'
    ])->findOrFail($id);

    $paid = $loan->repayments->sum('amount_paid');
    $outstanding = $loan->requested_amount - $paid;

    $daysOverdue = now()->diffInDays($loan->due_date);

    // INLINE MESSAGE SELECTION
    if ($daysOverdue >= 60) {

        $officerPhone = $loan->loan->creditor->assignedOfficer->phone ?? 'N/A';

        $reminderType = 'escalation';

        $message = "Taarifa Muhimu: Ndugu {$loan->debtor->name}, "
            . "mkopo wako umechelewa kwa siku {$daysOverdue}. "
            . "Kiasi kinachodaiwa ni TZS " . number_format($outstanding, 0) . ". "
            . "Suala limefikia hatua ya juu ya ufuatiliaji. "
            . "Wasiliana na afisa wa mikopo kupitia {$officerPhone} mara moja.";

    } elseif ($daysOverdue >= 30) {

        $officerPhone = $loan->loan->creditor->assignedOfficer->phone ?? 'N/A';

        $reminderType = 'final';

        $message = "Taarifa ya Mwisho: Ndugu {$loan->debtor->name}, "
            . "mkopo wako umechelewa kwa siku {$daysOverdue}. "
            . "Kiasi kinachodaiwa ni TZS " . number_format($outstanding, 0) . ". "
            . "Wasiliana na afisa wa mikopo kupitia {$officerPhone} mara moja.";

    } elseif ($daysOverdue >= 14) {

        $reminderType = 'warning';

        $message = "Onyo: Ndugu {$loan->debtor->name}, "
            . "malipo yako ya mkopo yamechelewa kwa siku {$daysOverdue}. "
            . "Kiasi kinachodaiwa ni TZS " . number_format($outstanding, 0) . ". "
            . "Tafadhali fanya malipo haraka iwezekanavyo.";

    } else {

        $reminderType = 'normal';

        $message = "Kumbusho: Ndugu {$loan->debtor->name}, "
            . "malipo yako ya mkopo yenye thamani ya TZS " . number_format($loan->requested_amount, 0) . " "
            . "yanatakiwa kulipwa tarehe " . $loan->due_date->format('d/m/Y') . ". "
            . "Salio lililobaki ni TZS " . number_format($outstanding, 0) . ". "
            . "Tafadhali lipa kwa wakati.";
    }

    // PHONE CHECK
    if (!$loan->debtor?->phone) {
        return response()->json([
            'success' => false,
            'message' => 'Debtor hana namba ya simu.'
        ], 422);
    }

    // SEND SMS (RAFIKI)
    $result = $this->smsService->send(
        $loan->debtor->phone,
        $message
    );

    // LOG
    if (class_exists(\App\Models\EnforcementLog::class)) {
        $this->logEnforcementAction(
            $loan,
            $reminderType,
            $message,
            $result
        );
    }

    // UPDATE LOAN
    $loan->last_reminder_sent_at = now();
    $loan->reminder_count = ($loan->reminder_count ?? 0) + 1;

    $loan->enforcement_status = match ($reminderType) {
        'warning' => 'warning',
        'final' => 'critical',
        'escalation' => 'escalated',
        default => $loan->enforcement_status
    };

    if ($reminderType === 'final') {
        $loan->final_notice_sent_at = now();
    }

    $loan->save();

    // NOTIFICATION
    Notification::create([
        'user_id' => $loan->debtor_id,
        'type' => 'sms',
        'title' => 'Kumbusho la Mkopo',
        'message' => $message,
        'sent_at' => now(),
        'is_read' => false,
        'related_entity_type' => 'loan_application',
        'related_entity_id' => $loan->id,
    ]);

    // RESPONSE
    if (is_array($result) && ($result['success'] ?? false)) {
        return response()->json([
            'success' => true,
            'message' => 'SMS imetumwa kikamilifu.'
        ]);
    }

    return response()->json([
        'success' => false,
        'message' => $result['message'] ?? 'Imeshindikana kutuma SMS.'
    ], 500);
}
    
    // Send bulk reminders to all overdue debtors
public function sendBulkReminders(Request $request)
{
    $type = $request->get('type', 'all');

    $loans = LoanApplication::where('status', 'disbursed')
        ->where('due_date', '<', now())
        ->with(['debtor', 'loan.creditor.assignedOfficer', 'repayments']);

    if ($type == 'warning') {
        $loans->whereRaw('DATEDIFF(NOW(), due_date) BETWEEN 14 AND 29');
    } elseif ($type == 'critical') {
        $loans->whereRaw('DATEDIFF(NOW(), due_date) BETWEEN 30 AND 59');
    } elseif ($type == 'escalated') {
        $loans->whereRaw('DATEDIFF(NOW(), due_date) >= 60');
    }

    $loans = $loans->get();

    $sent = 0;
    $failed = 0;

    foreach ($loans as $loan) {

        $outstanding = $loan->requested_amount - $loan->repayments->sum('amount_paid');
        $days = now()->diffInDays($loan->due_date);

        if ($days >= 60) {

            $message = "Taarifa Muhimu: Ndugu {$loan->debtor->name}, mkopo wako umechelewa kwa siku {$days}. "
                . "Kiasi: TZS " . number_format($outstanding, 0) . ". "
                . "Wasiliana na afisa wa mikopo kupitia "
                . ($loan->loan->creditor->assignedOfficer->phone ?? 'N/A') . ".";

            $typeMsg = 'escalation';

        } elseif ($days >= 30) {

            $message = "Taarifa ya Mwisho: Ndugu {$loan->debtor->name}, mkopo wako umechelewa kwa siku {$days}. "
                . "Kiasi: TZS " . number_format($outstanding, 0) . ". "
                . "Wasiliana na afisa wa mikopo kupitia "
                . ($loan->loan->creditor->assignedOfficer->phone ?? 'N/A') . ".";

            $typeMsg = 'final';

        } elseif ($days >= 14) {

            $message = "Onyo: Ndugu {$loan->debtor->name}, mkopo wako umechelewa kwa siku {$days}. "
                . "Kiasi: TZS " . number_format($outstanding, 0) . ".";

            $typeMsg = 'warning';

        } else {

            $message = "Kumbusho: Ndugu {$loan->debtor->name}, "
                . "malipo yako ya TZS " . number_format($loan->requested_amount, 0)
                . " yanatakiwa kulipwa tarehe " . $loan->due_date->format('d/m/Y') . ". "
                . "Salio: TZS " . number_format($outstanding, 0) . ".";

            $typeMsg = 'normal';
        }

        if (!$loan->debtor?->phone) {
            $failed++;
            continue;
        }

        $result = $this->smsService->send($loan->debtor->phone, $message);

        if (class_exists(\App\Models\EnforcementLog::class)) {
            $this->logEnforcementAction($loan, $typeMsg, $message, $result);
        }

        if (is_array($result) && ($result['success'] ?? false)) {
            $sent++;
        } else {
            $failed++;
        }
    }

    return response()->json([
        'success' => true,
        'message' => "Sent: {$sent}, Failed: {$failed}",
        'sent' => $sent,
        'failed' => $failed
    ]);
}
    
    // View enforcement history for a loan
    public function enforcementHistory($loanId)
    {
        $loan = LoanApplication::with(['debtor', 'loan.creditor'])->findOrFail($loanId);
        
        $logs = collect();
        if (class_exists('App\Models\EnforcementLog')) {
            $logs = EnforcementLog::where('loan_application_id', $loanId)
                ->with('officer')
                ->orderBy('created_at', 'desc')
                ->get();
        }
            
        return view('officer.enforcement.history', compact('loan', 'logs'));
    }
    
    // Generate enforcement report
    public function enforcementReport()
    {
        $totalReminders = 0;
        $avgReminders = 0;
        $successRate = 0;
        $recentReminders = collect();
        
        if (class_exists('App\Models\EnforcementLog')) {
            $totalReminders = EnforcementLog::count();
            $avgReminders = round(EnforcementLog::count() / max(LoanApplication::where('status', 'disbursed')->count(), 1), 2);
            $successRate = $this->calculateSuccessRate();
            $recentReminders = EnforcementLog::with(['loanApplication.debtor', 'officer'])
                ->orderBy('created_at', 'desc')
                ->limit(50)
                ->get();
        }
        
        $stats = [
            'total_overdue' => LoanApplication::where('status', 'disbursed')
                ->where('due_date', '<', now())
                ->count(),
            'total_reminders_sent' => $totalReminders,
            'avg_reminders_per_loan' => $avgReminders,
            'success_rate' => $successRate,
        ];
        
        $overdueStats = [
            '0_14_days' => LoanApplication::where('status', 'disbursed')
                ->whereRaw('DATEDIFF(NOW(), due_date) BETWEEN 0 AND 14')->count(),
            '15_29_days' => LoanApplication::where('status', 'disbursed')
                ->whereRaw('DATEDIFF(NOW(), due_date) BETWEEN 15 AND 29')->count(),
            '30_59_days' => LoanApplication::where('status', 'disbursed')
                ->whereRaw('DATEDIFF(NOW(), due_date) BETWEEN 30 AND 59')->count(),
            '60_plus_days' => LoanApplication::where('status', 'disbursed')
                ->whereRaw('DATEDIFF(NOW(), due_date) >= 60')->count(),
        ];
        
        return view('officer.enforcement.report', compact('stats', 'recentReminders', 'overdueStats'));
    }
    
    // Helper method to get enforcement status
    protected function getEnforcementStatus($days)
    {
        if ($days >= 60) return 'escalated';
        if ($days >= 30) return 'critical';
        if ($days >= 14) return 'warning';
        return 'normal';
    }
    
    // Helper methods for messages
protected function getReminderMessage($loan, $outstanding)
{
    return "Kumbusho: Ndugu {$loan->debtor->name}, "
        . "malipo yako ya mkopo yenye thamani ya TZS " . number_format($loan->requested_amount, 0) . " "
        . "yanatakiwa kulipwa tarehe " . $loan->due_date->format('d/m/Y') . ". "
        . "Salio lililobaki ni TZS " . number_format($outstanding, 0) . ". "
        . "Tafadhali lipa kwa wakati ili kuepuka adhabu.";
}
    
 protected function getWarningMessage($loan, $outstanding, $days)
{
    $template = config('sms.templates.warning_reminder');

    return str_replace(
        [
            '{name}',
            '{days}',
            '{outstanding}',
        ],
        [
            $loan->debtor->name,
            $days,
            number_format($outstanding, 0),
        ],
        $template
    );
}
    
 protected function getFinalNoticeMessage($loan, $outstanding, $days)
{
    $template = config('sms.templates.final_notice');

    $officerPhone = $loan->loan->creditor->assignedOfficer->phone ?? 'N/A';

    return str_replace(
        [
            '{name}',
            '{days}',
            '{outstanding}',
            '{officer_phone}',
        ],
        [
            $loan->debtor->name,
            $days,
            number_format($outstanding, 0),
            $officerPhone,
        ],
        $template
    );
}
    
protected function getEscalationMessage($loan, $outstanding, $days)
{
    $officerPhone = $loan->loan->creditor->assignedOfficer->phone ?? 'N/A';

    return "Taarifa Muhimu: Ndugu {$loan->debtor->name}, "
        . "mkopo wako umechelewa kwa siku {$days}. "
        . "Kiasi kinachodaiwa ni TZS " . number_format($outstanding, 0) . ". "
        . "Suala hili limefikia hatua ya juu ya ufuatiliaji. "
        . "Wasiliana na afisa wa mikopo kupitia {$officerPhone} mara moja.";
}
    
    protected function logEnforcementAction($loan, $reminderType, $message, $result)
    {
        if (!class_exists('App\Models\EnforcementLog')) {
            return;
        }
        
        EnforcementLog::create([
            'loan_application_id' => $loan->id,
            'debtor_id' => $loan->debtor_id,
            'officer_id' => auth()->id(),
            'reminder_type' => $reminderType,
            'status' => $result['success'] ? 'sent' : 'failed',
            'message_content' => $message,
            'response' => json_encode($result),
            'sent_at' => now(),
        ]);
    }
    
    protected function calculateSuccessRate()
    {
        if (!class_exists('App\Models\EnforcementLog')) {
            return 0;
        }
        
        $total = EnforcementLog::count();
        if ($total == 0) return 0;
        
        $successful = EnforcementLog::where('status', 'sent')->count();
        return round(($successful / $total) * 100, 2);
    }
}