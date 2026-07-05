<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\Report;
use App\Models\Notification;
use App\Models\Repayment;
use Illuminate\Http\Request;
use App\Services\RafikiSmsService;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_creditors' => User::where('role', 'creditor')->count(),
            'total_debtors' => User::where('role', 'debtor')->count(),
            'total_officers' => User::where('role', 'debt_officer')->count(),
            'active_loans' => Loan::where('status', 'active')->count(),
            'pending_applications' => LoanApplication::where('status', 'pending')->count(),
            'total_disbursed' => LoanApplication::where('status', 'disbursed')->sum('requested_amount'),
        ];
  
        $recentApplications = LoanApplication::with(['loan.creditor', 'debtor'])
            ->latest()
            ->take(5)
            ->get();
            
        return view('admin.dashboard', compact('stats', 'recentApplications'));
    }
    
    public function debtOfficers()
    {
        $officers = User::where('role', 'debt_officer')->get();
        return view('admin.officers.index', compact('officers'));
    }
    
    public function createOfficer()
    {
        return view('admin.officers.create');
    }
    
    public function storeOfficer(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required|string',
            'address' => 'nullable|string'
        ]);
        
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make('password123'),
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'role' => 'debt_officer'
        ]);
        
        return redirect()->route('admin.officers')->with('success', 'Debt officer created successfully');
    }
    
public function assignOfficerToCreditor($creditorId, $officerId, RafikiSmsService $sms)
{
   
    try {

        $creditor = User::findOrFail($creditorId);

        // ================= REMOVE OFFICER =================
        if ($officerId == 0 || $officerId == '0') {

            $oldOfficer = User::find($creditor->assigned_officer_id);

            $creditor->assigned_officer_id = null;
            $creditor->save();

            // SMS TO CREDITOR
            $creditorMessage =
                "LOAN MANAGEMENT SYSTEM\n\n" .
                "Hello {$creditor->name},\n\n" .
                "Your assigned Debt Officer has been removed from your account.\n\n" .
                "For further assistance, please contact the Loan Management Office.";

            $sms->sendSingleSms(
                $creditor->phone,
                $creditorMessage
            );

            // SMS TO PREVIOUS OFFICER
            if ($oldOfficer) {

                $officerMessage =
                    "LOAN MANAGEMENT SYSTEM\n\n" .
                    "Hello {$oldOfficer->name},\n\n" .
                    "You have been unassigned from managing creditor:\n" .
                    "{$creditor->name}.\n\n" .
                    "This creditor is no longer under your responsibility.";

                $sms->sendSingleSms(
                    $oldOfficer->phone,
                    $officerMessage
                );
            }

            return back()->with('success', 'Officer removed from creditor successfully');
        }

        // ================= ASSIGN OFFICER =================
        $officer = User::findOrFail($officerId);

        if ($officer->role !== 'debt_officer') {
            return back()->with('error', 'Selected user is not a debt officer');
        }

        $creditor->assigned_officer_id = $officer->id;
        $creditor->save();

        // ================= SMS TO CREDITOR =================
        $creditorMessage =
            "LOAN MANAGEMENT SYSTEM\n\n" .
            "Hello {$creditor->name},\n\n" .
            "A Debt Officer has been assigned to manage your loan account.\n\n" .
            "Debt Officer: {$officer->name}\n" .
            "Contact: {$officer->phone}\n\n" .
            "Please communicate with your assigned Debt Officer regarding your loan.";

        $sms->sendSingleSms(
            $creditor->phone,
            $creditorMessage
        );

        // ================= SMS TO DEBT OFFICER =================
        $officerMessage =
            "LOAN MANAGEMENT SYSTEM\n\n" .
            "Hello {$officer->name},\n\n" .
            "You have been assigned to manage loan services for the :\n\n" .
            "Creditor: {$creditor->name}\n" .
            "Contact: {$creditor->phone}\n\n" .
            "So now you will be responsible for their loans enforcements!.";

        $sms->sendSingleSms(
            $officer->phone,
            $officerMessage
        );



        return back()->with(
            'success',
            "Officer {$officer->name} assigned to {$creditor->name} successfully."
        );

    } catch (\Exception $e) {

        return back()->with('error', 'Assignment failed: ' . $e->getMessage());

    }
}
    
    public function creditors()
    {
        $creditors = User::where('role', 'creditor')
            ->with('assignedOfficer')
            ->get();
        $officers = User::where('role', 'debt_officer')->get();
            
        return view('admin.creditors.index', compact('creditors', 'officers'));
    }
    
    public function debtors()
    {
        $debtors = User::where('role', 'debtor')->get();
        return view('admin.debtors.index', compact('debtors'));
    }
    
    public function loanApplications()
    {
        $applications = LoanApplication::with(['loan.creditor', 'debtor'])
            ->latest()
            ->paginate(20);
            
        return view('admin.applications.index', compact('applications'));
    }
    
    public function updateApplicationStatus(Request $request, $id)
    {

    dd('mamama');
        $application = LoanApplication::findOrFail($id);
        $application->status = $request->status;
        
        if ($request->status == 'approved') {
            $application->due_date = now()->addDays($application->loan->repayment_period_days);
        }
        
        $application->save();
        
        $this->sendNotification($application->debtor_id, 'Loan Application ' . $request->status, 
            'Your loan application has been ' . $request->status);
        
        return back()->with('success', 'Application status updated');
    }
    
    // Add these methods to AdminController

public function pendingCreditors()
{
    $pendingCreditors = User::where('role', 'creditor')
        ->where('is_verified', false)
        ->orderBy('created_at', 'asc')
        ->get();
    
    $verifiedCreditors = User::where('role', 'creditor')
        ->where('is_verified', true)
        ->orderBy('verified_at', 'desc')
        ->get();
    
    return view('admin.creditors.pending', compact('pendingCreditors', 'verifiedCreditors'));
}

public function verifyCreditor($id)
{
    $creditor = User::findOrFail($id);
    
    if ($creditor->role !== 'creditor') {
        return back()->with('error', 'User is not a creditor');
    }
    
    $creditor->verify(auth()->id(), request('verification_notes'));
    
    // Send notification to creditor
    $this->sendNotification($creditor->id, 'Account Verified', 
        'Your creditor account has been verified. You can now access your dashboard and create loans.');
    
    return back()->with('success', 'Creditor verified successfully');
}


public function rejectCreditor($id)
{
    $creditor = User::findOrFail($id);
    
    if ($creditor->role !== 'creditor') {
        return back()->with('error', 'User is not a creditor');
    }
    
    $notes = request('rejection_reason');
    $creditor->rejectVerification(auth()->id(), $notes);
    
    // Send notification to creditor
    $this->sendNotification($creditor->id, 'Account Verification Failed', 
        'Your creditor account verification was rejected. Reason: ' . $notes);
    
    return back()->with('success', 'Creditor rejected successfully');
}
    public function reports()
    {
        $totalLoans = LoanApplication::where('status', 'disbursed')->count();
        $totalAmount = LoanApplication::where('status', 'disbursed')->sum('requested_amount');
        $totalRepaid = Repayment::sum('amount_paid');
        $defaultRate = $totalLoans > 0 ? (($totalAmount - $totalRepaid) / $totalAmount) * 100 : 0;
        
        $reportData = [
            'total_creditors' => User::where('role', 'creditor')->count(),
            'total_debtors' => User::where('role', 'debtor')->count(),
            'total_officers' => User::where('role', 'debt_officer')->count(),
            'total_loans_disbursed' => $totalLoans,
            'total_amount_disbursed' => $totalAmount,
            'total_repaid' => $totalRepaid,
            'outstanding_balance' => $totalAmount - $totalRepaid,
            'default_rate' => round($defaultRate, 2),
            'loans_by_status' => LoanApplication::selectRaw('status, count(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status'),
            'repayment_performance' => Repayment::selectRaw('status, count(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status'),
        ];
        
        Report::create([
            'report_type' => 'monthly_summary',
            'format' => 'json',
            'data' => json_encode($reportData),
            'report_date' => now(),
            'generated_by' => auth()->id()
        ]);
        
        return view('admin.reports.index', compact('reportData'));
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