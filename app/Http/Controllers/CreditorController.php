<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CreditorController extends Controller
{
    public function dashboard()
    {
        $creditor = auth()->user();
        
        $stats = [
            'total_loans' => $creditor->loans()->count(),
            'active_loans' => $creditor->loans()->where('status', 'active')->count(),
            'total_applications' => LoanApplication::whereHas('loan', function($q) use ($creditor) {
                $q->where('creditor_id', $creditor->id);
            })->count(),
            'pending_applications' => LoanApplication::whereHas('loan', function($q) use ($creditor) {
                $q->where('creditor_id', $creditor->id);
            })->where('status', 'pending')->count(),
            'total_disbursed' => LoanApplication::whereHas('loan', function($q) use ($creditor) {
                $q->where('creditor_id', $creditor->id);
            })->where('status', 'disbursed')->sum('requested_amount'),
        ];
        
        $recentApplications = LoanApplication::whereHas('loan', function($q) use ($creditor) {
            $q->where('creditor_id', $creditor->id);
        })->with('debtor')->latest()->limit(5)->get();
        
        return view('creditor.dashboard', compact('stats', 'recentApplications'));
    }
    
    public function createLoan()
    {
        return view('creditor.loans.create');
    }
    
    public function storeLoan(Request $request)
    {
        $validated = $request->validate([
            'loan_type' => 'required|in:money,goods',
            'interest_rate' => 'required|numeric|min:0',
            'repayment_period_days' => 'required|integer|min:1',
        ]);
        
        $loanData = [
            'creditor_id' => auth()->id(),
            'loan_type' => $request->loan_type,
            'interest_rate' => $request->interest_rate,
            'repayment_period_days' => $request->repayment_period_days,
            'status' => 'active'
        ];
        
        if ($request->loan_type == 'money') {
            $validated = $request->validate([
                'min_amount' => 'required|numeric|min:0',
                'max_amount' => 'required|numeric|gt:min_amount',
            ]);
            $loanData['min_amount'] = $request->min_amount;
            $loanData['max_amount'] = $request->max_amount;
        } else {
            $validated = $request->validate([
                'goods_name' => 'required|string|max:255',
                'goods_description' => 'nullable|string',
                'goods_price' => 'required|numeric|min:0',
                'goods_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);
            
            $loanData['goods_name'] = $request->goods_name;
            $loanData['goods_description'] = $request->goods_description;
            $loanData['goods_price'] = $request->goods_price;
            
            if ($request->hasFile('goods_image')) {
                $path = $request->file('goods_image')->store('goods', 'public');
                $loanData['goods_image'] = $path;
            }
        }
        
        Loan::create($loanData);
        
        return redirect()->route('creditor.loans')->with('success', 'Loan created successfully');
    }
    
    public function myLoans()
    {
        $loans = auth()->user()->loans()->with('applications.debtor')->get();
        return view('creditor.loans.index', compact('loans'));
    }
    
    public function applications()
    {
        $applications = LoanApplication::whereHas('loan', function($q) {
            $q->where('creditor_id', auth()->id());
        })->with(['loan', 'debtor'])->latest()->get();
        
        return view('creditor.applications.index', compact('applications'));
    }
    
    public function updateApplication(Request $request, $id)
    {
        $application = LoanApplication::findOrFail($id);
        
        if ($application->loan->creditor_id != auth()->id()) {
            abort(403);
        }
        
        $application->status = $request->status;
        
        if ($request->status == 'approved') {
            $application->disbursement_date = now();
            $application->due_date = now()->addDays($application->loan->repayment_period_days);
        }
        
        $application->save();
        
        $this->sendNotification($application->debtor_id, 'Loan Application Update', 
            'Your loan application has been ' . $request->status);
        
        return back()->with('success', 'Application updated');
    }
    
    public function trackDebtors()
    {
        $creditor = auth()->user();
        $assignedOfficerId = $creditor->assigned_officer_id;
        
        $debtors = User::whereHas('loanApplications', function($q) use ($creditor) {
            $q->whereHas('loan', function($q2) use ($creditor) {
                $q2->where('creditor_id', $creditor->id);
            });
        })->with(['loanApplications' => function($q) use ($creditor) {
            $q->whereHas('loan', function($q2) use ($creditor) {
                $q2->where('creditor_id', $creditor->id);
            });
        }])->get();
        
        return view('creditor.debtors.track', compact('debtors', 'assignedOfficerId'));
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