<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Repayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_application_id', 'amount_paid', 'remaining_balance',
        'payment_date', 'status', 'notes', 'payment_method', 'transaction_reference', 'recorded_by',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount_paid' => 'decimal:2',
        'remaining_balance' => 'decimal:2',
    ];

    public function loanApplication() { return $this->belongsTo(LoanApplication::class); }
    public function recordedBy()
{
    return $this->belongsTo(User::class, 'recorded_by');
}
}
