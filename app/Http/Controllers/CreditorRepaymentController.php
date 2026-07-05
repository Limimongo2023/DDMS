<?php

namespace App\Http\Controllers;

use App\Models\LoanApplication;
use App\Models\Repayment;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreditorRepaymentController extends Controller
{
    public function index()
    {
        $creditorId = auth()->id();
        
        $activeLoans = LoanApplication::whereHas('loan', function($q) use ($creditorId) {
            $q->where('creditor_id', $creditorId);
        })->where('status', '!=', 'completed')
          ->with(['debtor', 'loan'])
          ->orderBy('due_date', 'asc')
          ->get();
        
        foreach ($activeLoans as $loan) {
            $totalPaid = $loan->repayments()->sum('amount_paid');
            $loan->total_paid = $totalPaid;
            $totalDue = $loan->total_due ?? $loan->requested_amount;
            $loan->current_balance = max($totalDue - $totalPaid, 0);
        }
        
        $completedLoans = LoanApplication::whereHas('loan', function($q) use ($creditorId) {
            $q->where('creditor_id', $creditorId);
        })->where('status', 'completed')
          ->with(['debtor', 'loan'])
          ->orderBy('updated_at', 'desc')
          ->limit(10)
          ->get();
        
        foreach ($completedLoans as $loan) {
            $totalPaid = $loan->repayments()->sum('amount_paid');
            $loan->total_paid = $totalPaid;
            $totalDue = $loan->total_due ?? $loan->requested_amount;
            $loan->current_balance = max($totalDue - $totalPaid, 0);
        }
        
        $stats = [
            'total_active' => $activeLoans->count(),
            'total_outstanding' => $activeLoans->sum('current_balance'),
            'total_received' => $activeLoans->sum('total_paid') + $completedLoans->sum('total_paid'),
            'completed_count' => $completedLoans->count(),
        ];
        
        return view('creditor.repayments.index', compact('activeLoans', 'completedLoans', 'stats'));
    }
    
    public function create(LoanApplication $loan)
    {
        if ($loan->loan->creditor_id != auth()->id()) {
            abort(403);
        }
        if ($loan->status == 'rejected') {
    return redirect()->route('creditor.repayments.index')
        ->with('error', 'You cannot make payment for a rejected debtor.');
}
        if ($loan->status == 'completed') {
            return redirect()->route('creditor.repayments.index')
                ->with('error', 'This loan has already been fully paid.');
        }
        
        $totalPaid = $loan->repayments()->sum('amount_paid');
        $totalDue = $loan->total_due ?? $loan->requested_amount;
        $currentBalance = max($totalDue - $totalPaid, 0);
        $interestAmount = $loan->interest_amount ?? 0;
        
        return view('creditor.repayments.create', compact('loan', 'currentBalance', 'totalPaid', 'totalDue', 'interestAmount'));
    }
    
    public function store(Request $request, LoanApplication $loan)
    {
        if ($loan->loan->creditor_id != auth()->id()) {
            abort(403);
        }
        if ($loan->status == 'rejected') {
    return redirect()->route('creditor.repayments.index')
        ->with('error', 'You cannot make payment for a rejected debtor.');
}
        if ($loan->status == 'completed') {
            return redirect()->route('creditor.repayments.index')
                ->with('error', 'This loan has already been fully paid.');
        }
        
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'notes' => 'nullable|string',
            'payment_reference' => 'nullable|string',
        ]);
        
        // Calculate using total_due (which includes interest)
        $totalPaidSoFar = $loan->repayments()->sum('amount_paid');
        $totalDue = $loan->total_due ?? $loan->requested_amount;
        $currentBalance = max($totalDue - $totalPaidSoFar, 0);
        
        if ($request->amount > $currentBalance) {
            return back()->with('error', 'Payment amount cannot exceed the current balance of TZS ' . number_format($currentBalance, 2));
        }
        
        DB::beginTransaction();
        
        try {
            $newBalance = $currentBalance - $request->amount;
            $newTotalPaid = $totalPaidSoFar + $request->amount;
            
            if ($newBalance <= 0) {
                $repaymentStatus = 'completed';
                $loanStatus = 'completed';
            } else {
                $repaymentStatus = 'partial';
                $loanStatus = 'disbursed';
            }
            
            $repayment = Repayment::create([
                'loan_application_id' => $loan->id,
                'amount_paid' => $request->amount,
                'remaining_balance' => max($newBalance, 0),
                'payment_date' => now(),
                'status' => $repaymentStatus,
                'notes' => $request->notes,
                'payment_reference' => $request->payment_reference,
                'recorded_by' => auth()->id(),
            ]);
            
            $loan->status = $loanStatus;
            $loan->save();
            
            // Try to update balance columns if they exist
            if (Schema::hasColumn('loan_applications', 'total_paid')) {
                $loan->total_paid = $newTotalPaid;
                $loan->save();
            }
            
            if (Schema::hasColumn('loan_applications', 'current_balance')) {
                $loan->current_balance = max($newBalance, 0);
                $loan->save();
            }
            
            DB::commit();
            
            $this->sendReceiptToDebtor($loan, $repayment);
            
            $message = $newBalance <= 0 
                ? 'Loan fully paid! Receipt sent to debtor.' 
                : 'Payment recorded successfully. Receipt sent to debtor.';
            
            return redirect()->route('creditor.repayments.index')->with('success', $message);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to record payment: ' . $e->getMessage());
        }
    }
    
    public function history(LoanApplication $loan)
    {
        if ($loan->loan->creditor_id != auth()->id()) {
            abort(403);
        }
        
        $repayments = $loan->repayments()->orderBy('payment_date', 'desc')->get();
        $totalPaid = $repayments->sum('amount_paid');
        $totalDue = $loan->total_due ?? $loan->requested_amount;
        $currentBalance = max($totalDue - $totalPaid, 0);
        
        return view('creditor.repayments.history', compact('loan', 'repayments', 'currentBalance', 'totalDue'));
    }
    
    public function receipt(Repayment $repayment)
    {
        $loan = $repayment->loanApplication;
        
        if ($loan->loan->creditor_id != auth()->id()) {
            abort(403);
        }
        
        return view('creditor.repayments.receipt', compact('repayment', 'loan'));
    }
    
    protected function sendReceiptToDebtor($loan, $repayment)
    {
        $receiptNumber = $this->generateReceiptNumber($repayment);
        
        $totalDue = $loan->total_due ?? $loan->requested_amount;
        $remainingBalance = max($totalDue - ($loan->repayments()->sum('amount_paid') + $repayment->amount_paid), 0);
        
        $receiptMessage = "✅ Payment Receipt\n";
        $receiptMessage .= "Receipt #: {$receiptNumber}\n";
        $receiptMessage .= "Date: " . $repayment->payment_date->format('Y-m-d H:i:s') . "\n";
        $receiptMessage .= "Amount Paid: TZS " . number_format($repayment->amount_paid, 2) . "\n";
        $receiptMessage .= "Payment Reference: " . ($repayment->payment_reference ?? 'N/A') . "\n";
        $receiptMessage .= "Remaining Balance: TZS " . number_format($remainingBalance, 2) . "\n";
        $receiptMessage .= "Total Due (incl. interest): TZS " . number_format($totalDue, 2) . "\n";
        if ($repayment->notes) {
            $receiptMessage .= "Notes: " . $repayment->notes . "\n";
        }
        $receiptMessage .= "Received by: " . auth()->user()->name . "\n";
        $receiptMessage .= "Thank you for your payment!";
        
        Notification::create([
            'user_id' => $loan->debtor_id,
            'type' => 'system',
            'title' => 'Payment Receipt',
            'message' => $receiptMessage,
            'sent_at' => now(),
            'is_read' => false,
            'related_entity_type' => 'repayment',
            'related_entity_id' => $repayment->id,
        ]);
    }
    
    protected function generateReceiptNumber($repayment)
    {
        return 'RCP-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6)) . '-' . $repayment->id;
    }
}