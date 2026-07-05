<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 
        'email', 
        'password',
         'role', 
         'phone', 
         'address', 
        'assigned_officer_id',
         'is_verified', 
         'verified_at', 
         'verification_notes', 
         'verified_by'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
    ];

    // Role check methods
    public function isAdmin() { return $this->role === 'admin'; }
    public function isDebtOfficer() { return $this->role === 'debt_officer'; }
    public function isCreditor() { return $this->role === 'creditor'; }
    public function isDebtor() { return $this->role === 'debtor'; }
    
    // Verification methods
    public function isVerified()
    {
        return $this->is_verified;
    }
    
    public function isPendingVerification()
    {
        return $this->role === 'creditor' && !$this->is_verified;
    }
    
    public function verify($adminId, $notes = null)
    {
        $this->is_verified = true;
        $this->verified_at = now();
        $this->verified_by = $adminId;
        $this->verification_notes = $notes;
        return $this->save();
    }
    
    public function rejectVerification($adminId, $notes)
    {
        $this->verification_notes = $notes;
        $this->verified_by = $adminId;
        return $this->save();
    }
/**
 * Check if debtor has any active loan (not fully repaid)
 */
public function hasActiveLoan()
{
    return $this->loanApplications()
        ->whereIn('status', ['approved', 'disbursed', 'active'])  // statuses meaning ongoing
        ->where('status', '!=', 'completed')
        ->exists();
}

/**
 * Get the active loan (if any)
 */
public function getActiveLoan()
{
    return $this->loanApplications()
        ->whereIn('status', ['approved', 'disbursed', 'active'])
        ->where('status', '!=', 'completed')
        ->first();
}
    // Relationships
    public function loans() { return $this->hasMany(Loan::class, 'creditor_id'); }
    public function loanApplications() { return $this->hasMany(LoanApplication::class, 'debtor_id'); }
    public function assignedOfficer() { return $this->belongsTo(User::class, 'assigned_officer_id'); }
    public function assignedCreditors() { return $this->hasMany(User::class, 'assigned_officer_id'); }
    public function notifications() { return $this->hasMany(Notification::class); }
    public function verifier() { return $this->belongsTo(User::class, 'verified_by'); }
}