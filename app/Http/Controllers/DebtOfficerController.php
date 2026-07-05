<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LoanApplication;
use App\Models\Repayment;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Services\SmsService;
use App\Services\RafikiSmsService;

class DebtOfficerController extends Controller
{

protected $smsService;

public function __construct(SmsService $smsService)
{
    $this->smsService = $smsService;
}
    public function dashboard()
    {
        $officer = auth()->user();
        
        $assignedCreditors = User::where('assigned_officer_id', $officer->id)
            ->where('role', 'creditor')
            ->get();
            
        $creditorIds = $assignedCreditors->pluck('id');
        
        $stats = [
            'assigned_creditors' => $assignedCreditors->count(),
            'active_loans' => LoanApplication::whereHas('loan', function($q) use ($creditorIds) {
                $q->whereIn('creditor_id', $creditorIds);
            })->where('status', 'disbursed')->count(),
            'pending_applications' => LoanApplication::whereHas('loan', function($q) use ($creditorIds) {
                $q->whereIn('creditor_id', $creditorIds);
            })->where('status', 'pending')->count(),
            'overdue_payments' => $this->getOverdueCount($creditorIds)
        ];
        
        $pendingApplications = LoanApplication::whereHas('loan', function($q) use ($creditorIds) {
            $q->whereIn('creditor_id', $creditorIds);
        })->where('status', 'pending')
          ->with(['loan.creditor', 'debtor'])
          ->get();
          
        $debtorsToTrack = $this->getDebtorsToTrack($creditorIds);
        
        return view('officer.dashboard', compact('stats', 'pendingApplications', 'debtorsToTrack'));
    }
    
    public function trackDebtors()
    {
        $officer = auth()->user();
        $creditorIds = User::where('assigned_officer_id', $officer->id)
            ->where('role', 'creditor')
            ->pluck('id');
            
        $debtors = User::whereHas('loanApplications', function($q) use ($creditorIds) {
            $q->whereHas('loan', function($q2) use ($creditorIds) {
                $q2->whereIn('creditor_id', $creditorIds);
            });
        })->with(['loanApplications' => function($q) use ($creditorIds) {
            $q->whereHas('loan', function($q2) use ($creditorIds) {
                $q2->whereIn('creditor_id', $creditorIds);
            })->with('repayments');
        }])->get();
        
        return view('officer.debtors.track', compact('debtors'));
    }
    
    public function reviewApplication($id)
    {
        $application = LoanApplication::with(['loan.creditor', 'debtor'])->findOrFail($id);
        
        $creditorId = $application->loan->creditor_id;
        $creditor = User::find($creditorId);
        
        if ($creditor->assigned_officer_id != auth()->id()) {
            abort(403);
        }
        
        return view('officer.applications.review', compact('application'));
    }
    
  public function updateApplicationStatus(Request $request, $id)
{


    $application = LoanApplication::with('debtor', 'loan')->findOrFail($id);

    $creditor = User::find($application->loan->creditor_id);

    if ($creditor->assigned_officer_id != auth()->id()) {
        abort(403);
    }

    $application->status = $request->status;

    // =========================
    // APPROVED
    // =========================
    if ($request->status == 'approved') {

  

        $application->disbursement_date = now();
        $application->due_date = now()->addDays($application->loan->repayment_period_days);

        // SMS - APPROVAL
        $template = config('sms.templates.loan_approved');

        $message = str_replace(
            ['{name}', '{amount}', '{due_date}'],
            [
                $application->debtor->name,
                number_format($application->requested_amount, 0),
                $application->due_date->format('d/m/Y')
            ],
            $template
        );

        $this->smsService->send($application->debtor->phone, $message);
    }

    // =========================
    // REJECTED
    // =========================
    if ($request->status == 'rejected' && $request->rejection_reason) {

        $application->rejection_reason = $request->rejection_reason;

        // SMS - REJECTION
        $template = config('sms.templates.loan_rejected');

        $message = str_replace(
            ['{name}', '{reason}'],
            [
                $application->debtor->name,
                $request->rejection_reason
            ],
            $template
        );

        $this->smsService->send($application->debtor->phone, $message);
    }

    $application->save();

    // Notifications (keep as backup system)
    $this->sendNotification(
        $application->debtor_id,
        'Loan Application Update',
        'Your loan application has been ' . $request->status
    );

    $this->sendNotification(
        $application->loan->creditor_id,
        'Application Update',
        'Application has been ' . $request->status
    );

    return redirect()->route('officer.dashboard')->with('success', 'Application updated');
}
    public function generateDebtorReport($debtorId)
    {
        $debtor = User::findOrFail($debtorId);
        
        $applications = $debtor->loanApplications()
            ->with('loan.creditor', 'repayments')
            ->get();
            
        $totalBorrowed = $applications->where('status', 'disbursed')->sum('requested_amount');
        $totalRepaid = $applications->sum(function($app) {
            return $app->repayments->sum('amount_paid');
        });
        
        $report = [
            'debtor_name' => $debtor->name,
            'debtor_email' => $debtor->email,
            'debtor_phone' => $debtor->phone,
            'debtor_address' => $debtor->address,
            'total_loans' => $applications->count(),
            'active_loans' => $applications->where('status', 'disbursed')->count(),
            'completed_loans' => $applications->where('status', 'completed')->count(),
            'total_borrowed' => $totalBorrowed,
            'total_repaid' => $totalRepaid,
            'outstanding' => $totalBorrowed - $totalRepaid,
            'applications' => $applications
        ];
        
        return view('officer.reports.debtor', compact('report', 'debtor'));
    }
    
    private function getOverdueCount($creditorIds)
    {
        return LoanApplication::whereHas('loan', function($q) use ($creditorIds) {
            $q->whereIn('creditor_id', $creditorIds);
        })->where('status', 'disbursed')
          ->where('due_date', '<', now())
          ->count();
    }
    
    private function getDebtorsToTrack($creditorIds)
    {
        return User::whereHas('loanApplications', function($q) use ($creditorIds) {
            $q->whereHas('loan', function($q2) use ($creditorIds) {
                $q2->whereIn('creditor_id', $creditorIds);
            })->where('status', 'disbursed');
        })->with(['loanApplications' => function($q) use ($creditorIds) {
            $q->whereHas('loan', function($q2) use ($creditorIds) {
                $q2->whereIn('creditor_id', $creditorIds);
            })->where('status', 'disbursed')->with('repayments');
        }])->get();
    }
    
    private function sendNotification($userId, $title, $message)
    {
        Notification::create([
            'user_id' => $userId,
            'type' => 'system',
            'title' => $title,
            'message' => $message,
            'is_read' => false,
            'sent_at' => now()
        ]);
    }
}