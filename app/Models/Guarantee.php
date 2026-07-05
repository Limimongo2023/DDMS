<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guarantee extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_application_id', 'guarantee_type', 'title', 'description',
        'estimated_value', 'document_path', 'location', 'status',
        'verified_by', 'verified_at'
    ];

    protected $casts = [
        'estimated_value' => 'decimal:2',
        'verified_at' => 'datetime',
    ];

    public function loanApplication() { return $this->belongsTo(LoanApplication::class); }
    public function verifiedBy() { return $this->belongsTo(User::class, 'verified_by'); }
}