<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\Repayment;
use App\Models\Notification;
use Illuminate\Http\Request;

class DebtorController extends Controller
{
    /**
     * Debtor dashboard
     */
   public function dashboard()
{
    $debtor = auth()->user();

    $activeLoans = $debtor->loanApplications()
        ->with(['loan.creditor', 'repayments'])
        ->where('status', 'disbursed')
        ->get();

    // Calculate loan values
    foreach ($activeLoans as $loan) {

        // Total repaid
        $loan->total_paid = $loan->repayments->sum('amount_paid');

        $loan->total_paid = $loan->repayments->sum('amount_paid');

    $loan->interest_amount =
        ($loan->total_due ?? $loan->requested_amount)
        - $loan->requested_amount;

    $loan->remaining = max(
        ($loan->total_due ?? $loan->requested_amount)
        - $loan->total_paid,
        0
    );
        // Total due (principal + interest)
        $loan->total_due = $loan->total_due ??
            ($loan->requested_amount + $loan->interest_amount);

        // Remaining balance
        $loan->remaining = max(
            $loan->total_due - $loan->total_paid,
            0
        );
    }

    $stats = [
        'total_applications' => $debtor->loanApplications()->count(),

        'active_loans' => $activeLoans->count(),

        'total_borrowed' => $activeLoans->sum('requested_amount'),

        'total_repaid' => Repayment::whereHas('loanApplication', function ($q) use ($debtor) {
            $q->where('debtor_id', $debtor->id);
        })->sum('amount_paid'),

        'outstanding_balance' => $activeLoans->sum('remaining'),
    ];

    return view('debtor.dashboard', compact('stats', 'activeLoans'));
}
    /**
     * Browse available loans
     */
    public function browseLoans()
    {
        $moneyLoans = Loan::where('loan_type', 'money')
            ->where('status', 'active')
            ->with('creditor')
            ->get();

        $goodsLoans = Loan::where('loan_type', 'goods')
            ->where('status', 'active')
            ->with('creditor')
            ->get();

        return view('debtor.loans.browse', compact('moneyLoans', 'goodsLoans'));
    }

    /**
     * Show application form for a specific loan
     */
    public function applyForm(Loan $loan)
    {
        if ($loan->status !== 'active') {
            return redirect()->route('debtor.loans.browse')
                ->with('error', 'This loan is no longer available.');
        }

        return view('debtor.loans.apply', compact('loan'));
    }

    /**
     * Submit loan application
     */
public function submitApplication(Request $request, Loan $loan)
{
    // =========================
    // 1. LOAN VALIDATION
    // =========================
    if ($loan->status !== 'active') {
        return redirect()->route('debtor.loans.browse')
            ->with('error', 'This loan is not available.');
    }

    // =========================
    // 2. ACTIVE LOAN CHECK
    // =========================
    if (auth()->user()->hasActiveLoan()) {
        return redirect()->route('debtor.loans.browse')
            ->with('error', 'You already have an active loan.');
    }

    // =========================
    // 3. VALIDATION RULES (MATCHED TO YOUR FORM)
    // =========================
    $rules = [
        // PURPOSE
        'purpose' => 'nullable|string|max:500',

        // EMPLOYMENT
        'employment_status' => 'required|string|in:employed,self_employed,unemployed',
        'monthly_income' => 'nullable|numeric|min:0',

        // GUARANTOR
        'guarantor_name' => 'nullable|string|max:255',
        'guarantor_phone' => 'nullable|string|max:20',
        'guarantor_email' => 'nullable|email|max:255',
        'guarantor_address' => 'nullable|string|max:255',

        // KYC
        'nida_number' => 'required|string|min:20|max:20',
        'passport_number' => 'nullable|string|max:50',
        'region' => 'nullable|string|max:100',
        'district' => 'nullable|string|max:100',
        'address' => 'required|string|max:255',

        // DOCUMENT TYPES (FROM CHECKBOX)
        'doc_types' => 'required|array|min:2',
        'doc_types.*' => 'in:nida,passport,license,certificate',

        // FILES (ALL OPTIONAL BUT VALIDATED)
        'nida_scan' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'passport_scan' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'license_scan' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'certificate_scan' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ];

    // MONEY LOAN VALIDATION
    if ($loan->loan_type === 'money') {
        $rules['requested_amount'] =
            'required|numeric|min:' . $loan->min_amount . '|max:' . $loan->max_amount;
    }

    $validated = $request->validate($rules);

    // =========================
    // 4. LOAN CALCULATION
    // =========================
    $principal = $loan->loan_type === 'money'
        ? $validated['requested_amount']
        : $loan->goods_price;

    $interestAmount = ($principal * $loan->interest_rate) / 100;
    $totalDue = $principal + $interestAmount;

    // =========================
    // 5. DUPLICATE CHECK
    // =========================
    $existing = LoanApplication::where('loan_id', $loan->id)
        ->where('debtor_id', auth()->id())
        ->whereIn('status', ['pending', 'approved', 'disbursed'])
        ->first();

    if ($existing) {
        return back()->with('error', 'You already applied for this loan.');
    }

    // =========================
    // 6. FILE UPLOAD HANDLER
    // =========================
    $upload = function ($file) {
        return $file ? $file->store('kyc_documents', 'public') : null;
    };

    // =========================
    // 7. CREATE APPLICATION
    // =========================
    $application = LoanApplication::create([
        'loan_id' => $loan->id,
        'debtor_id' => auth()->id(),

        // LOAN DATA
        'requested_amount' => $principal,
        'purpose' => $validated['purpose'] ?? null,

        // EMPLOYMENT
        'employment_status' => $validated['employment_status'],
        'monthly_income' => $validated['monthly_income'] ?? null,

        // GUARANTOR
        'guarantor_name' => $validated['guarantor_name'] ?? null,
        'guarantor_phone' => $validated['guarantor_phone'] ?? null,
        'guarantor_email' => $validated['guarantor_email'] ?? null,
        'guarantor_address' => $validated['guarantor_address'] ?? null,

        // KYC
        'nida_number' => $validated['nida_number'],
        'passport_number' => $validated['passport_number'] ?? null,
        'region' => $validated['region'] ?? null,
        'district' => $validated['district'] ?? null,
        'address' => $validated['address'],

        // DOCUMENT TYPES
        'doc_types' => json_encode($validated['doc_types']),

        // FILES
        'nida_scan' => $upload($request->file('nida_scan')),
        'passport_scan' => $upload($request->file('passport_scan')),
        'license_scan' => $upload($request->file('license_scan')),
        'certificate_scan' => $upload($request->file('certificate_scan')),

        'status' => 'pending',

        // SAFE TOTAL
        'total_due' => $totalDue,
    ]);

    // =========================
    // 8. NOTIFICATIONS
    // =========================
    $creditor = $loan->creditor;

    if ($creditor) {

        $this->sendNotification(
            $creditor->id,
            'New Loan Application',
            "New application from " . auth()->user()->name .
            " for TZS " . number_format($principal)
        );

        if ($creditor->assigned_officer_id) {
            $this->sendNotification(
                $creditor->assigned_officer_id,
                'Loan Review Required',
                "Application from " . auth()->user()->name . " needs review."
            );
        }
    }

    // =========================
    // 9. RESPONSE
    // =========================
    return redirect()->route('debtor.applications')
        ->with('success', 'Application submitted successfully. Total due: TZS ' . number_format($totalDue));
}

    /**
     * List my applications
     */
    public function myApplications()
    {
        $applications = auth()->user()->loanApplications()
            ->with('loan.creditor')
            ->latest()
            ->get();

        return view('debtor.applications.index', compact('applications'));
    }

    /**
     * Show repayment form
     */
    public function makeRepayment(LoanApplication $application)
    {
        if ($application->debtor_id != auth()->id()) {
            abort(403);
        }

        $totalPaid = $application->repayments->sum('amount_paid');
        $remainingBalance = $application->requested_amount - $totalPaid;

        return view('debtor.repayments.create', compact('application', 'remainingBalance', 'totalPaid'));
    }

    /**
     * Submit repayment
     */
    public function submitRepayment(Request $request, LoanApplication $application)
    {
        if ($application->debtor_id != auth()->id()) {
            abort(403);
        }

        $totalPaidSoFar = $application->repayments->sum('amount_paid');
        $currentBalance = $application->requested_amount - $totalPaidSoFar;

        $validated = $request->validate([
            'amount'         => 'required|numeric|min:1|max:' . $currentBalance,
            'notes'          => 'nullable|string',
            'payment_method' => 'nullable|string'
        ]);

        $newBalance = $currentBalance - $request->amount;
        $newTotalPaid = $totalPaidSoFar + $request->amount;

        // Determine status
        if ($newBalance <= 0) {
            $repaymentStatus = 'completed';
            $loanStatus = 'completed';
        } else {
            $repaymentStatus = 'partial';
            $loanStatus = 'disbursed';
        }

        $repayment = Repayment::create([
            'loan_application_id' => $application->id,
            'amount_paid'         => $request->amount,
            'remaining_balance'   => max($newBalance, 0),
            'payment_date'        => now(),
            'status'              => $repaymentStatus,
            'notes'               => $request->notes,
            'payment_method'      => $request->payment_method ?? 'cash',
            'recorded_by'         => auth()->id(),
        ]);

        // Update loan application status
        $application->status = $loanStatus;
        $application->save();

        // Send notification to creditor
        $this->sendNotification(
            $application->loan->creditor_id,
            'Repayment Received',
            'A repayment of TZS ' . number_format($request->amount, 2) . ' has been made by ' . auth()->user()->name
        );

        $message = $newBalance <= 0 
            ? 'Loan fully paid! Thank you.' 
            : 'Payment recorded successfully. Remaining balance: TZS ' . number_format($newBalance, 2);

        return redirect()->route('debtor.dashboard')->with('success', $message);
    }

    /**
     * Show receipt
     */
    public function showReceipt(Repayment $repayment)
    {
        if ($repayment->loanApplication->debtor_id != auth()->id()) {
            abort(403);
        }

        $loan = $repayment->loanApplication;
        $receipt = [
            'receipt_number'    => 'RCP-' . $repayment->created_at->format('Ymd') . '-' . $repayment->id,
            'payment_date'      => $repayment->payment_date->format('Y-m-d H:i:s'),
            'amount_paid'       => $repayment->amount_paid,
            'remaining_balance' => $repayment->remaining_balance,
            'payment_reference' => $repayment->payment_reference,
            'notes'             => $repayment->notes,
            'creditor_name'     => $loan->loan->creditor->name,
            'debtor_name'       => auth()->user()->name,
            'loan_id'           => $loan->id,
            'status'            => $repayment->status,
        ];

        return view('debtor.repayments.receipt', compact('receipt', 'loan'));
    }

    /**
     * Repayment history for a specific loan application
     */
    public function repaymentHistory(LoanApplication $loan)
    {
        if ($loan->debtor_id != auth()->id()) {
            abort(403);
        }

        $repayments = $loan->repayments()->orderBy('payment_date', 'desc')->get();
        $totalPaid = $repayments->sum('amount_paid');
        $currentBalance = $loan->requested_amount - $totalPaid;

        return view('debtor.repayments.history', compact('loan', 'repayments', 'totalPaid', 'currentBalance'));
    }

    // ------------------- PRIVATE HELPERS -------------------

    private function sendNotification(int $userId, string $title, string $message)
    {
        Notification::create([
            'user_id'  => $userId,
            'type'     => 'system',
            'title'    => $title,
            'message'  => $message,
            'is_read'  => false,
            'sent_at'  => now()
        ]);
    }
}