<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Digital Debt Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        * { font-family: 'Inter', sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center">
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-20 left-10 w-72 h-72 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
    </div>

    <div class="relative w-full max-w-md px-6">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="gradient-bg px-8 py-6 text-center">
                <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-lock text-white text-3xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-white">Reset Password</h2>
                <p class="text-white/80 mt-2">Create your new password</p>
            </div>

            <div class="px-8 py-8">
                @if(session('error'))
                    <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    
                    <input type="hidden" name="token" value="{{ $token }}">
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            <i class="fas fa-envelope mr-2 text-purple-600"></i>Email Address
                        </label>
                        <input type="email" name="email" value="{{ $email ?? old('email') }}" required readonly
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg bg-gray-100 cursor-not-allowed">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            <i class="fas fa-lock mr-2 text-purple-600"></i>New Password
                        </label>
                        <div class="relative">
                            <input type="password" name="password" required id="password"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none transition"
                                placeholder="Enter new password">
                            <button type="button" onclick="togglePassword('password', 'eyeIcon1')" class="absolute right-3 top-1/2 transform -translate-y-1/2">
                                <i id="eyeIcon1" class="fas fa-eye text-gray-500"></i>
                            </button>
                        </div>
                        <div class="mt-2 space-y-1 text-xs">
                            <div id="lengthCheck" class="text-gray-500"><i class="fas fa-circle mr-1 text-[8px]"></i> At least 6 characters</div>
                            <div id="upperCheck" class="text-gray-500"><i class="fas fa-circle mr-1 text-[8px]"></i> At least 1 uppercase</div>
                            <div id="numberCheck" class="text-gray-500"><i class="fas fa-circle mr-1 text-[8px]"></i> At least 1 number</div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            <i class="fas fa-check-circle mr-2 text-purple-600"></i>Confirm Password
                        </label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" required id="password_confirmation"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none transition"
                                placeholder="Confirm new password">
                            <button type="button" onclick="togglePassword('password_confirmation', 'eyeIcon2')" class="absolute right-3 top-1/2 transform -translate-y-1/2">
                                <i id="eyeIcon2" class="fas fa-eye text-gray-500"></i>
                            </button>
                        </div>
                        <div id="matchCheck" class="mt-2 text-xs text-gray-500">
                            <i class="fas fa-circle mr-1 text-[8px]"></i> Passwords match
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full gradient-bg text-white font-bold py-3 px-4 rounded-lg hover:shadow-lg transition">
                        <i class="fas fa-save mr-2"></i>Reset Password
                    </button>
                </form>

                <div class="text-center mt-6">
                    <a href="{{ route('login') }}" class="text-purple-600 hover:text-purple-800 text-sm">
                        <i class="fas fa-arrow-left mr-1"></i>Back to Login
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(fieldId, iconId) {
            const password = document.getElementById(fieldId);
            const eyeIcon = document.getElementById(iconId);
            if (password.type === 'password') {
                password.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }

        // Password strength checker
        document.getElementById('password').addEventListener('input', function() {
            const val = this.value;
            document.getElementById('lengthCheck').className = val.length >= 6 ? 'text-green-600' : 'text-gray-500';
            document.getElementById('upperCheck').className = /[A-Z]/.test(val) ? 'text-green-600' : 'text-gray-500';
            document.getElementById('numberCheck').className = /[0-9]/.test(val) ? 'text-green-600' : 'text-gray-500';
            
            if(val.length >= 6 && /[A-Z]/.test(val) && /[0-9]/.test(val)) {
                document.getElementById('lengthCheck').innerHTML = '<i class="fas fa-check-circle mr-1"></i> At least 6 characters';
                document.getElementById('upperCheck').innerHTML = '<i class="fas fa-check-circle mr-1"></i> At least 1 uppercase';
                document.getElementById('numberCheck').innerHTML = '<i class="fas fa-check-circle mr-1"></i> At least 1 number';
            } else {
                document.getElementById('lengthCheck').innerHTML = '<i class="fas fa-circle mr-1 text-[8px]"></i> At least 6 characters';
                document.getElementById('upperCheck').innerHTML = '<i class="fas fa-circle mr-1 text-[8px]"></i> At least 1 uppercase';
                document.getElementById('numberCheck').innerHTML = '<i class="fas fa-circle mr-1 text-[8px]"></i> At least 1 number';
            }
        });

        document.getElementById('password_confirmation').addEventListener('input', function() {
            const match = this.value === document.getElementById('password').value && this.value !== '';
            document.getElementById('matchCheck').innerHTML = match ? '<i class="fas fa-check-circle text-green-600 mr-1"></i> Passwords match' : '<i class="fas fa-times-circle text-red-500 mr-1"></i> Passwords do not match';
            document.getElementById('matchCheck').className = match ? 'mt-2 text-xs text-green-600' : 'mt-2 text-xs text-red-500';
        });
    </script>
</body>
</html>