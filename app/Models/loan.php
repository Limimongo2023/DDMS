<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'creditor_id', 'loan_type', 'min_amount', 'max_amount',
        'goods_name', 'goods_description', 'goods_image', 'goods_price',
        'interest_rate', 'repayment_period_days', 'status'
    ];

    protected $casts = [
        'min_amount' => 'decimal:2',
        'max_amount' => 'decimal:2',
        'goods_price' => 'decimal:2',
        'interest_rate' => 'decimal:2',
    ];

    public function creditor() { return $this->belongsTo(User::class, 'creditor_id'); }
    public function applications() { return $this->hasMany(LoanApplication::class); }
}