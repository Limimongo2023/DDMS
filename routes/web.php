<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CreditorController;
use App\Http\Controllers\DebtorController;
use App\Http\Controllers\DebtOfficerController;
use App\Http\Controllers\EnforcementController;
use App\Http\Controllers\CreditorRepaymentController; // ADD THIS IMPORT
use App\Http\Controllers\ForgotPasswordController;


#######################   Password reset routes    #####################################
Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');

//==================== Public routes=======================
Route::get('/', function () {
    return view('welcome');
})->name('home');

//==============about route===========================
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/admin-auto-login', [AuthController::class, 'adminAutoLogin'])->name('admin.auto.login');

// Pending verification route and check status route
Route::middleware(['auth'])->group(function () {
    Route::get('/creditor/pending-verification', function () {
        return view('creditor.pending-verification');
    })->name('creditor.pending.verification');
    
    // Check verification status (for auto-redirect)
    Route::get('/check-verification-status', function () {
        return response()->json([
            'verified' => auth()->user()->is_verified ?? false
        ]);
    })->name('check.verification');
});

// Protected routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Admin routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/officers', [AdminController::class, 'debtOfficers'])->name('officers');
        Route::get('/officers/create', [AdminController::class, 'createOfficer'])->name('officers.create');
        Route::post('/officers', [AdminController::class, 'storeOfficer'])->name('officers.store');
        Route::get('/creditors', [AdminController::class, 'creditors'])->name('creditors');
        
        // Creditor verification routes
        Route::get('/creditors/pending', [AdminController::class, 'pendingCreditors'])->name('creditors.pending');
        Route::post('/creditors/{id}/verify', [AdminController::class, 'verifyCreditor'])->name('creditors.verify');
        Route::post('/creditors/{id}/reject', [AdminController::class, 'rejectCreditor'])->name('creditors.reject');
        
        // Assign officer route
        Route::post('/creditors/{creditorId}/assign/{officerId}', [AdminController::class, 'assignOfficerToCreditor'])
            ->name('creditors.assign');
        
        Route::get('/debtors', [AdminController::class, 'debtors'])->name('debtors');
        Route::get('/applications', [AdminController::class, 'loanApplications'])->name('applications');
        Route::post('/applications/{id}/status', [AdminController::class, 'updateApplicationStatus'])->name('applications.status');
        Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    });
    
    // Creditor routes with verification middleware
    Route::prefix('creditor')->name('creditor.')->middleware(['auth', 'creditor.verified'])->group(function () {
        Route::get('/dashboard', [CreditorController::class, 'dashboard'])->name('dashboard');
        Route::get('/loans', [CreditorController::class, 'myLoans'])->name('loans');
        Route::get('/loans/create', [CreditorController::class, 'createLoan'])->name('loans.create');
        Route::post('/loans', [CreditorController::class, 'storeLoan'])->name('loans.store');
        Route::get('/applications', [CreditorController::class, 'applications'])->name('applications');
        Route::post('/applications/{id}/update', [CreditorController::class, 'updateApplication'])->name('applications.update');
        Route::get('/debtors/track', [CreditorController::class, 'trackDebtors'])->name('debtors.track');
        
        // ============ ADD REPAYMENT ROUTES HERE ============
        Route::prefix('repayments')->name('repayments.')->group(function () {
            Route::get('/', [CreditorRepaymentController::class, 'index'])->name('index');
            Route::get('/{loan}/create', [CreditorRepaymentController::class, 'create'])->name('create');
            Route::post('/{loan}', [CreditorRepaymentController::class, 'store'])->name('store');
            Route::get('/{loan}/history', [CreditorRepaymentController::class, 'history'])->name('history');
            Route::get('/receipt/{repayment}', [CreditorRepaymentController::class, 'receipt'])->name('receipt');
        });
    });
    
    // Debtor routes
Route::prefix('debtor')->name('debtor.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DebtorController::class, 'dashboard'])->name('dashboard');
    Route::get('/loans/browse', [DebtorController::class, 'browseLoans'])->name('loans.browse');
    Route::get('/loans/{loan}/apply', [DebtorController::class, 'applyForm'])->name('loans.apply.form');
    Route::post('/loans/{loan}/apply', [DebtorController::class, 'submitApplication'])->name('loans.apply');
    Route::get('/applications', [DebtorController::class, 'myApplications'])->name('applications');
    
    // Repayment routes
    Route::get('/repayments/{application}/create', [DebtorController::class, 'makeRepayment'])->name('repayments.create');
    Route::post('/repayments/{application}', [DebtorController::class, 'submitRepayment'])->name('repayments.store');
    
    // ADD THIS LINE ↓↓↓
    Route::get('/repayments/{loan}/history', [DebtorController::class, 'repaymentHistory'])->name('repayments.history');
    
    // Receipt route
    Route::get('/repayments/{repayment}/receipt', [DebtorController::class, 'showReceipt'])->name('repayments.receipt');
});


    // ======================Debt Officer routes=========
    Route::prefix('officer')->name('officer.')->group(function () {
        Route::get('/dashboard', [DebtOfficerController::class, 'dashboard'])->name('dashboard');
        Route::get('/debtors/track', [DebtOfficerController::class, 'trackDebtors'])->name('debtors.track');
        Route::get('/applications/{id}/review', [DebtOfficerController::class, 'reviewApplication'])->name('applications.review');
        Route::post('/applications/{id}/status', [DebtOfficerController::class, 'updateApplicationStatus'])->name('applications.status');
        Route::get('/reports/debtor/{id}', [DebtOfficerController::class, 'generateDebtorReport'])->name('reports.debtor');
        
        // Enforcement routes
        Route::prefix('enforcement')->name('enforcement.')->group(function () {
            Route::get('/', [EnforcementController::class, 'index'])->name('index');
            Route::get('/overdue', [EnforcementController::class, 'overdueLoans'])->name('overdue');
            Route::get('/history/{loanId}', [EnforcementController::class, 'enforcementHistory'])->name('history');
            Route::get('/report', [EnforcementController::class, 'enforcementReport'])->name('report');
            
            // API endpoints
            Route::get('/stats', [EnforcementController::class, 'getStats'])->name('stats');
            Route::get('/recent', [EnforcementController::class, 'getRecentLoans'])->name('recent');
            Route::get('/preview-message', [EnforcementController::class, 'previewMessage'])->name('preview.message');
            Route::post('/send-reminder/{id}', [EnforcementController::class, 'sendReminder'])->name('send.reminder');
            Route::post('/send-bulk', [EnforcementController::class, 'sendBulkReminders'])->name('send.bulk');
        });
    });
});


Route::post('/admin/creditors/{creditor}/assign/{officer}', 
    [AdminController::class, 'assignOfficerToCreditor']
);