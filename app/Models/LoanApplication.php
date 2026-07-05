<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'debtor_id',

        // LOAN CORE
        'requested_amount',
        'current_balance',
        'total_paid',
        'total_due',
        'interest_amount',

        // STATUS
        'status',
        'purpose',
        'disbursement_date',
        'due_date',
        'rejection_reason',

        // EMPLOYMENT
        'employment_status',
        'monthly_income',

        // GUARANTOR
        'guarantor_name',
        'guarantor_phone',
        'guarantor_email',
        'guarantor_address',

        // KYC (MISSING IN YOUR ORIGINAL BUT USED IN CONTROLLER)
        'nida_number',
        'passport_number',
        'region',
        'district',
        'address',

        // DOCUMENTS
        'doc_types',
        'nida_scan',
        'passport_scan',
        'license_scan',
        'certificate_scan',
    ];

    protected $casts = [
        'requested_amount'   => 'decimal:2',
        'current_balance'    => 'decimal:2',
        'total_paid'         => 'decimal:2',
        'total_due'          => 'decimal:2',
        'interest_amount'    => 'decimal:2',
        'disbursement_date'  => 'datetime',
        'due_date'           => 'datetime',
        'doc_types'          => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function debtor()
    {
        return $this->belongsTo(User::class, 'debtor_id');
    }

    public function repayments()
    {
        return $this->hasMany(Repayment::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    // Always correct total due dynamically (fallback if DB value missing)
    public function getCalculatedTotalDueAttribute()
    {
        if (!$this->loan) {
            return $this->requested_amount;
        }

        $rate = $this->loan->interest_rate ?? 0;
        $interest = ($this->requested_amount * $rate) / 100;

        return $this->requested_amount + $interest;
    }

    public function getOutstandingAttribute()
    {
        return max(0, $this->requested_amount - $this->total_paid);
    }

    public function getRemainingDueAttribute()
    {
        return max(0, $this->total_due - $this->total_paid);
    }

    public function getDaysOverdueAttribute()
    {
        if (!$this->due_date) {
            return 0;
        }

        return now()->greaterThan($this->due_date)
            ? now()->diffInDays($this->due_date)
            : 0;
    }

    public function getIsOverdueAttribute()
    {
        return $this->due_date && now()->greaterThan($this->due_date);
    }

    /*
    |--------------------------------------------------------------------------
    | BUSINESS LOGIC
    |--------------------------------------------------------------------------
    */

    public function updateBalance($amount)
    {
        $this->total_paid += $amount;
        $this->current_balance = max(0, $this->requested_amount - $this->total_paid);

        if ($this->current_balance <= 0) {
            $this->status = 'completed';
        } elseif ($this->status === 'disbursed') {
            $this->status = 'active';
        }

        $this->save();

        return $this;
    }

    public function isFullyPaid()
    {
        return $this->current_balance <= 0;
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    /*
    |--------------------------------------------------------------------------
    | KYC HELPERS (NEW - MATCHES YOUR FORM LOGIC)
    |--------------------------------------------------------------------------
    */

    public function hasValidKyc()
    {
        return !empty($this->nida_number) && !empty($this->address);
    }

    public function hasGuarantor()
    {
        return !empty($this->guarantor_name) && !empty($this->guarantor_phone);
    }

    public function documentCount()
    {
        return is_array($this->doc_types) ? count($this->doc_types) : 0;
    }
}