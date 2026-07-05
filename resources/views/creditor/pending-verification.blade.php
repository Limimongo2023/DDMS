@extends('layouts.app')

@section('title', 'Pending Verification')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-2xl shadow-2xl p-8 text-center">
            <!-- Icon -->
            <div class="w-24 h-24 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6 animate-pulse">
                <i class="fas fa-clock text-yellow-600 text-4xl"></i>
            </div>
            
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Pending Verification</h2>
            
            <p class="text-gray-600 mb-6">
                Thank you for registering as a creditor. Your account is currently pending 
                verification by an administrator.
            </p>
            
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6 text-left">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-info-circle text-yellow-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-yellow-700">
                            You will receive a notification once your account is verified. 
                            This process usually takes 24-48 hours.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="space-y-4">
                <p class="text-sm text-gray-500">
                    <i class="fas fa-envelope mr-2"></i>
                    You will be notified at: <strong>{{ Auth::user()->email }}</strong>
                </p>
                
                <p class="text-sm text-gray-500">
                    <i class="fas fa-phone mr-2"></i>
                    Or via SMS at: <strong>{{ Auth::user()->phone }}</strong>
                </p>
            </div>
            
            <!-- Auto-check for verification status -->
            <div class="mt-6">
                <button onclick="checkVerificationStatus()" class="text-purple-600 hover:text-purple-800 text-sm">
                    <i class="fas fa-sync-alt mr-1"></i> Check Status
                </button>
            </div>
            
            <div class="mt-8 pt-6 border-t">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full gradient-bg text-white py-3 rounded-lg hover:opacity-90 transition">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </button>
                </form>
                
                <a href="{{ route('login') }}" class="block mt-4 text-purple-600 hover:text-purple-800">
                    Back to Login
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto-check verification status every 30 seconds
    let checkInterval = setInterval(checkVerificationStatus, 30000);
    
    function checkVerificationStatus() {
        fetch('/check-verification-status')
            .then(response => response.json())
            .then(data => {
                if (data.verified) {
                    clearInterval(checkInterval);
                    window.location.href = '/creditor/dashboard';
                }
            })
            .catch(error => console.log('Error checking status:', error));
    }
    
    // Stop checking when page is closed
    window.addEventListener('beforeunload', function() {
        clearInterval(checkInterval);
    });
</script>
@endsection