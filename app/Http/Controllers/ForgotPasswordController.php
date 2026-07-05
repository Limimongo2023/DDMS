<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Notification;
use App\Services\SMSService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    protected $smsService;
    
    public function __construct(SMSService $smsService)
    {
        $this->smsService = $smsService;
    }
    
    // Show forgot password form
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }
    
    // Send reset link via email
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);
        
        $user = User::where('email', $request->email)->first();
        
        // Generate token
        $token = Str::random(64);
        
        // Store token in database
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            ['token' => $token, 'created_at' => now()]
        );
        
        // Also store in users table for expiration
        $user->reset_token = $token;
        $user->reset_token_expires_at = now()->addHours(24);
        $user->save();
        
        // Send email with reset link
        $resetLink = route('password.reset', ['token' => $token, 'email' => $request->email]);
        
        // Send email (you can use Mail facade)
        $this->sendResetEmail($user->email, $user->name, $resetLink);
        
        // Also send SMS with reset link (optional)
        $this->sendResetSMS($user->phone, $user->name, $resetLink);
        
        return back()->with('success', 'We have emailed your password reset link!');
    }
    
    // Show reset password form
    public function showResetForm($token)
    {
        $resetRecord = DB::table('password_reset_tokens')->where('token', $token)->first();
        
        if (!$resetRecord) {
            return redirect()->route('password.request')->with('error', 'Invalid or expired reset token.');
        }
        
        // Check if token is expired (24 hours)
        if (now()->diffInHours($resetRecord->created_at) > 24) {
            DB::table('password_reset_tokens')->where('token', $token)->delete();
            return redirect()->route('password.request')->with('error', 'Reset token has expired. Please request a new one.');
        }
        
        return view('auth.reset-password', ['token' => $token, 'email' => $resetRecord->email]);
    }
    
    // Reset password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:6|confirmed',
            'token' => 'required',
        ]);
        
        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();
        
        if (!$resetRecord) {
            return back()->with('error', 'Invalid reset token!');
        }
        
        // Check if token is expired
        if (now()->diffInHours($resetRecord->created_at) > 24) {
            DB::table('password_reset_tokens')->where('token', $request->token)->delete();
            return back()->with('error', 'Reset token has expired. Please request a new one.');
        }
        
        // Update password
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->reset_token = null;
        $user->reset_token_expires_at = null;
        $user->save();
        
        // Delete reset token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();
        
        // Send confirmation notification
        $this->sendPasswordChangedNotification($user);
        
        return redirect()->route('login')->with('success', 'Password changed successfully! Please login with your new password.');
    }
    
    // Send reset email (using log for demo, implement actual mail)
    protected function sendResetEmail($email, $name, $resetLink)
    {
        // For demo, log the email
        \Log::info('Password Reset Email', [
            'to' => $email,
            'name' => $name,
            'reset_link' => $resetLink
        ]);
        
        // In production, use Mail facade:
        /*
        Mail::send('emails.password-reset', ['name' => $name, 'resetLink' => $resetLink], function ($message) use ($email) {
            $message->to($email)
                    ->subject('Password Reset Request')
                    ->from('noreply@ddms.com', 'Digital Debt Management System');
        });
        */
    }
    
    // Send reset SMS
    protected function sendResetSMS($phone, $name, $resetLink)
    {
        $message = "Dear {$name}, click this link to reset your password: {$resetLink} This link expires in 24 hours.";
        
        $this->smsService->send($phone, $message);
    }
    
    // Send password changed notification
    protected function sendPasswordChangedNotification($user)
    {
        Notification::create([
            'user_id' => $user->id,
            'type' => 'system',
            'title' => 'Password Changed',
            'message' => 'Your password has been successfully changed. If you did not perform this action, please contact support immediately.',
            'sent_at' => now(),
            'is_read' => false,
        ]);
    }
}