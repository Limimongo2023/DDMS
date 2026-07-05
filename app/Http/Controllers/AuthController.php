<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function adminAutoLogin()
    {
        $admin = User::where('email', 'admin@ddms.com')->first();
        
        if (!$admin) {
            $admin = User::create([
                'name' => 'System Administrator',
                'email' => 'admin@ddms.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '+255700000001',
                'address' => 'Dar es Salaam, Tanzania',
                'is_verified' => true,
                'verified_at' => now(),
            ]);
        }
        
        Auth::login($admin);
        
        return redirect()->route('admin.dashboard')->with('success', 'Welcome Admin!');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        
        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            // Check if creditor needs verification
            if ($user->role === 'creditor' && !$user->is_verified) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Your account is pending admin verification. Please wait for approval.',
                ])->onlyInput('email');
            }
            
            // Redirect based on role
            return match($user->role) {
                'admin' => redirect()->route('admin.dashboard'),
                'debt_officer' => redirect()->route('officer.dashboard'),
                'creditor' => redirect()->route('creditor.dashboard'),
                'debtor' => redirect()->route('debtor.dashboard'),
                default => redirect('/'),
            };
        }
        
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'role' => 'required|in:creditor,debtor'
        ]);
        
        // Creditors start as unverified, debtors are auto-verified
        $isVerified = ($validated['role'] === 'debtor') ? true : false;
        
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? null,
            'role' => $validated['role'],
            'is_verified' => $isVerified,
            'verified_at' => $isVerified ? now() : null,
        ]);
        
        // Auto-login only for debtors (creditors need verification)
        if ($validated['role'] === 'debtor') {
            Auth::login($user);
            return redirect()->route('login')
                ->with('success', 'Welcome to Digital Debt Management System!');
        }
        
        // For creditors, show pending message
        return redirect()->route('login')
            ->with('success', 'Registration successful! Your account is pending admin verification. You will be notified once approved.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Logged out successfully!');
    }
}