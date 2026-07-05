<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Digital Debt Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        * { font-family: 'Inter', sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .step-active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: scale(1.1);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        .error-border {
            border-color: #ef4444 !important;
        }
        .success-border {
            border-color: #10b981 !important;
        }
        .error-text {
            color: #ef4444;
            font-size: 0.75rem;
            margin-top: 0.25rem;
        }
        .success-text {
            color: #10b981;
            font-size: 0.75rem;
            margin-top: 0.25rem;
        }
        input:focus {
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center py-12">
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-0 left-0 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
    </div>

    <div class="relative w-full max-w-2xl px-6">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <!-- Header -->
            <div class="gradient-bg px-8 py-6 text-center">
                <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-plus text-white text-3xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-white">Create Account</h2>
                <p class="text-white/80 mt-2">Join our community today</p>
            </div>

            <!-- Registration Steps -->
            <div class="px-8 pt-6">
                <div class="flex justify-between items-center mb-8">
                    <div class="flex-1 text-center">
                        <div class="step step-1 w-10 h-10 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center mx-auto font-bold">1</div>
                        <span class="text-xs text-gray-500 mt-1 block">Account Info</span>
                    </div>
                    <div class="flex-1 h-1 bg-gray-200 mx-2"></div>
                    <div class="flex-1 text-center">
                        <div class="step step-2 w-10 h-10 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center mx-auto font-bold">2</div>
                        <span class="text-xs text-gray-500 mt-1 block">Personal Details</span>
                    </div>
                    <div class="flex-1 h-1 bg-gray-200 mx-2"></div>
                    <div class="flex-1 text-center">
                        <div class="step step-3 w-10 h-10 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center mx-auto font-bold">3</div>
                        <span class="text-xs text-gray-500 mt-1 block">Role Selection</span>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div class="px-8 pb-8">
                @if($errors->any())
                    <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" id="registerForm">
                    @csrf
                    
                    <!-- Step 1 - Account Info -->
                    <div id="step1" class="step-content">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">
                                    <i class="fas fa-user mr-2 text-purple-600"></i>Full Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="name" id="name" required value="{{ old('name') }}"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none transition"
                                    >
                                <div id="nameError" class="error-text"></div>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">
                                    <i class="fas fa-envelope mr-2 text-purple-600"></i>Email Address <span class="text-red-500">*</span>
                                </label>
                                <input type="email" name="email" id="email" required value="{{ old('email') }}"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none transition"
                                    placeholder="--@examp.com>
                                <div id="emailError" class="error-text"></div>
                            </div>
                        </div>
                        <div class="grid md:grid-cols-2 gap-6 mt-4">
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">
                                    <i class="fas fa-phone mr-2 text-purple-600"></i>Phone Number <span class="text-red-500">*</span>
                                </label>
                                <input type="tel" name="phone" id="phone" required value="{{ old('phone') }}"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none transition"
                                    placeholder="0712345678/255712345678">
                                <div id="phoneError" class="error-text"></div>
                                <div class="text-xs text-gray-400 mt-1">Enter 10 digits (e.g., 0712345678)</div>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">
                                    <i class="fas fa-map-marker-alt mr-2 text-purple-600"></i>Address
                                </label>
                                <input type="text" name="address" id="address" value="{{ old('address') }}"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none transition"
                                    placeholder="Dar es Salaam, Tanzania">
                            </div>
                        </div>
                    </div>

                    <!-- Step 2 - Password -->
                    <div id="step2" class="step-content" style="display: none;">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">
                                    <i class="fas fa-lock mr-2 text-purple-600"></i>Password <span class="text-red-500">*</span>
                                </label>
                                <input type="password" name="password" required id="password"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none transition">
                                <div class="mt-2 space-y-1 text-xs">
                                    <div id="lengthCheck" class="text-gray-500"><i class="fas fa-circle mr-1 text-[8px]"></i> At least 8 characters</div>
                                    <div id="upperCheck" class="text-gray-500"><i class="fas fa-circle mr-1 text-[8px]"></i> At least 1 uppercase letter</div>
                                    <div id="lowerCheck" class="text-gray-500"><i class="fas fa-circle mr-1 text-[8px]"></i> At least 1 lowercase letter</div>
                                    <div id="numberCheck" class="text-gray-500"><i class="fas fa-circle mr-1 text-[8px]"></i> At least 1 number</div>
                                    <div id="specialCheck" class="text-gray-500"><i class="fas fa-circle mr-1 text-[8px]"></i> At least 1 special character (@$!%*?&)</div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">
                                    <i class="fas fa-check-circle mr-2 text-purple-600"></i>Confirm Password <span class="text-red-500">*</span>
                                </label>
                                <input type="password" name="password_confirmation" required id="password_confirmation"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none transition">
                                <div id="matchCheck" class="mt-2 text-xs text-gray-500">
                                    <i class="fas fa-circle mr-1 text-[8px]"></i> Passwords match
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                            <p class="text-xs text-blue-700"><i class="fas fa-shield-alt mr-1"></i> Password must contain:</p>
                            <ul class="text-xs text-blue-600 mt-1 list-disc list-inside">
                                <li>Minimum 8 characters</li>
                                <li>At least one uppercase letter (A-Z)</li>
                                <li>At least one lowercase letter (a-z)</li>
                                <li>At least one number (0-9)</li>
                                <li>At least one special character (@$!%*?&)</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Step 3 - Role Selection -->
                    <div id="step3" class="step-content" style="display: none;">
                        <div class="space-y-4">
                            <label class="block text-gray-700 text-sm font-bold mb-3">
                                <i class="fas fa-user-tag mr-2 text-purple-600"></i>Select Your Role <span class="text-red-500">*</span>
                            </label>
                            <div class="grid md:grid-cols-2 gap-4">
                                <label class="border-2 rounded-lg p-4 cursor-pointer hover:border-purple-500 transition role-card">
                                    <input type="radio" name="role" value="creditor" class="hidden role-radio">
                                    <div class="text-center">
                                        <i class="fas fa-hand-holding-usd text-4xl text-purple-600 mb-2"></i>
                                        <h3 class="font-bold text-lg">Creditor</h3>
                                        <p class="text-sm text-gray-500">I want to lend money</p>
                                    </div>
                                </label>
                                <label class="border-2 rounded-lg p-4 cursor-pointer hover:border-purple-500 transition role-card">
                                    <input type="radio" name="role" value="debtor" class="hidden role-radio">
                                    <div class="text-center">
                                        <i class="fas fa-hand-holding-heart text-4xl text-purple-600 mb-2"></i>
                                        <h3 class="font-bold text-lg">Debtor</h3>
                                        <p class="text-sm text-gray-500">I need a loan</p>
                                    </div>
                                </label>
                            </div>
                            <div id="roleError" class="error-text text-center"></div>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="flex justify-between mt-8">
                        <button type="button" id="prevBtn" onclick="changeStep(-1)" style="display: none;"
                            class="px-6 py-2 border-2 border-gray-300 rounded-lg hover:bg-gray-50 transition">
                            <i class="fas fa-arrow-left mr-2"></i>Back
                        </button>
                        <button type="button" id="nextBtn" onclick="validateAndNext()"
                            class="px-6 py-2 gradient-bg text-white rounded-lg hover:shadow-lg transition ml-auto">
                            Next <i class="fas fa-arrow-right ml-2"></i>
                        </button>
                        <button type="submit" id="submitBtn" style="display: none;"
                            class="px-6 py-2 gradient-bg text-white rounded-lg hover:shadow-lg transition ml-auto">
                            <i class="fas fa-check-circle mr-2"></i>Create Account
                        </button>
                    </div>

                    <!-- Terms -->
                    <div class="text-center mt-6 pt-4 border-t border-gray-200">
                        <p class="text-xs text-gray-500">
                            By creating an account, you agree to our 
                            <a href="#" class="text-purple-600">Terms of Service</a> and 
                            <a href="#" class="text-purple-600">Privacy Policy</a>
                        </p>
                    </div>
                </form>

                <!-- Login Link -->
                <div class="text-center mt-6">
                    <p class="text-gray-600">
                        Already have an account?
                        <a href="{{ route('login') }}" class="text-purple-600 font-bold hover:text-purple-800 transition">
                            Sign In
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentStep = 1;
        const totalSteps = 3;

        // Phone number validation (Tanzania format - 10 digits)
        function validatePhoneNumber(phone) {
            // Remove any non-digit characters
            const cleanPhone = phone.replace(/\D/g, '');
            // Check if exactly 10 digits and starts with 0 or 7
            return /^[0-9]{10}$/.test(cleanPhone);
        }

        // Email validation (comprehensive)
        function validateEmail(email) {
            const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
            return emailRegex.test(email);
        }

        // Name validation (only letters and spaces)
        function validateName(name) {
            return name.trim().length >= 2 && /^[a-zA-Z\s]+$/.test(name);
        }

        // Strong password validation
        function validatePassword(password) {
            return {
                length: password.length >= 8,
                uppercase: /[A-Z]/.test(password),
                lowercase: /[a-z]/.test(password),
                number: /[0-9]/.test(password),
                special: /[@$!%*?&]/.test(password)
            };
        }

        // Real-time phone validation
        document.getElementById('phone').addEventListener('input', function() {
            const phone = this.value;
            const phoneError = document.getElementById('phoneError');
            
            if (phone.length === 0) {
                phoneError.textContent = '';
                this.classList.remove('error-border', 'success-border');
            } else if (validatePhoneNumber(phone)) {
                phoneError.textContent = '✓ Valid phone number';
                phoneError.className = 'success-text';
                this.classList.remove('error-border');
                this.classList.add('success-border');
            } else {
                phoneError.textContent = '✗ Please enter a valid 10-digit phone number (e.g., 0712345678)';
                phoneError.className = 'error-text';
                this.classList.remove('success-border');
                this.classList.add('error-border');
            }
        });

        // Real-time email validation
        document.getElementById('email').addEventListener('input', function() {
            const email = this.value;
            const emailError = document.getElementById('emailError');
            
            if (email.length === 0) {
                emailError.textContent = '';
                this.classList.remove('error-border', 'success-border');
            } else if (validateEmail(email)) {
                emailError.textContent = '✓ Valid email address';
                emailError.className = 'success-text';
                this.classList.remove('error-border');
                this.classList.add('success-border');
            } else {
                emailError.textContent = '✗ Please enter a valid email address (e.g., name@example.com)';
                emailError.className = 'error-text';
                this.classList.remove('success-border');
                this.classList.add('error-border');
            }
        });

        // Real-time name validation
        document.getElementById('name').addEventListener('input', function() {
            const name = this.value;
            const nameError = document.getElementById('nameError');
            
            if (name.length === 0) {
                nameError.textContent = '';
                this.classList.remove('error-border', 'success-border');
            } else if (validateName(name)) {
                nameError.textContent = '✓ Valid name';
                nameError.className = 'success-text';
                this.classList.remove('error-border');
                this.classList.add('success-border');
            } else {
                nameError.textContent = '✗ Name should contain only letters and spaces (minimum 2 characters)';
                nameError.className = 'error-text';
                this.classList.remove('success-border');
                this.classList.add('error-border');
            }
        });

        function updateSteps() {
            for(let i = 1; i <= totalSteps; i++) {
                document.getElementById(`step${i}`).style.display = 'none';
            }
            document.getElementById(`step${currentStep}`).style.display = 'block';

            for(let i = 1; i <= totalSteps; i++) {
                const stepDiv = document.querySelector(`.step-${i}`);
                if(i <= currentStep) {
                    stepDiv.classList.add('step-active');
                    stepDiv.classList.remove('bg-gray-200', 'text-gray-500');
                    stepDiv.classList.add('gradient-bg', 'text-white');
                } else {
                    stepDiv.classList.remove('step-active', 'gradient-bg', 'text-white');
                    stepDiv.classList.add('bg-gray-200', 'text-gray-500');
                }
            }

            document.getElementById('prevBtn').style.display = currentStep === 1 ? 'none' : 'inline-block';
            if(currentStep === totalSteps) {
                document.getElementById('nextBtn').style.display = 'none';
                document.getElementById('submitBtn').style.display = 'inline-block';
            } else {
                document.getElementById('nextBtn').style.display = 'inline-block';
                document.getElementById('submitBtn').style.display = 'none';
            }
        }

        function validateStep1() {
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            
            if (!name || !validateName(name)) {
                alert('Please enter a valid name (letters only, minimum 2 characters)');
                document.getElementById('name').focus();
                return false;
            }
            if (!email || !validateEmail(email)) {
                alert('Please enter a valid email address');
                document.getElementById('email').focus();
                return false;
            }
            if (!phone || !validatePhoneNumber(phone)) {
                alert('Please enter a valid 10-digit phone number');
                document.getElementById('phone').focus();
                return false;
            }
            return true;
        }

        function validateStep2() {
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('password_confirmation').value;
            const passwordValid = validatePassword(password);
            
            if (!passwordValid.length) {
                alert('Password must be at least 8 characters long');
                document.getElementById('password').focus();
                return false;
            }
            if (!passwordValid.uppercase) {
                alert('Password must contain at least one uppercase letter');
                document.getElementById('password').focus();
                return false;
            }
            if (!passwordValid.lowercase) {
                alert('Password must contain at least one lowercase letter');
                document.getElementById('password').focus();
                return false;
            }
            if (!passwordValid.number) {
                alert('Password must contain at least one number');
                document.getElementById('password').focus();
                return false;
            }
            if (!passwordValid.special) {
                alert('Password must contain at least one special character (@$!%*?&)');
                document.getElementById('password').focus();
                return false;
            }
            if (password !== confirm) {
                alert('Passwords do not match');
                document.getElementById('password_confirmation').focus();
                return false;
            }
            return true;
        }

        function validateStep3() {
            const role = document.querySelector('input[name="role"]:checked');
            if (!role) {
                alert('Please select a role (Creditor or Debtor)');
                return false;
            }
            return true;
        }

        function validateAndNext() {
            let isValid = false;
            
            if (currentStep === 1) {
                isValid = validateStep1();
            } else if (currentStep === 2) {
                isValid = validateStep2();
            } else {
                isValid = true;
            }
            
            if (isValid) {
                changeStep(1);
            }
        }

        function changeStep(direction) {
            const newStep = currentStep + direction;
            if(newStep >= 1 && newStep <= totalSteps) {
                currentStep = newStep;
                updateSteps();
            }
        }

        // Password strength checker
        document.getElementById('password').addEventListener('input', function() {
            const val = this.value;
            const checks = validatePassword(val);
            
            document.getElementById('lengthCheck').className = checks.length ? 'text-green-600' : 'text-gray-500';
            document.getElementById('upperCheck').className = checks.uppercase ? 'text-green-600' : 'text-gray-500';
            document.getElementById('lowerCheck').className = checks.lowercase ? 'text-green-600' : 'text-gray-500';
            document.getElementById('numberCheck').className = checks.number ? 'text-green-600' : 'text-gray-500';
            document.getElementById('specialCheck').className = checks.special ? 'text-green-600' : 'text-gray-500';
            
            if(checks.length) document.getElementById('lengthCheck').innerHTML = '<i class="fas fa-check-circle mr-1"></i> At least 8 characters';
            else document.getElementById('lengthCheck').innerHTML = '<i class="fas fa-circle mr-1 text-[8px]"></i> At least 8 characters';
            
            if(checks.uppercase) document.getElementById('upperCheck').innerHTML = '<i class="fas fa-check-circle mr-1"></i> At least 1 uppercase letter';
            else document.getElementById('upperCheck').innerHTML = '<i class="fas fa-circle mr-1 text-[8px]"></i> At least 1 uppercase letter';
            
            if(checks.lowercase) document.getElementById('lowerCheck').innerHTML = '<i class="fas fa-check-circle mr-1"></i> At least 1 lowercase letter';
            else document.getElementById('lowerCheck').innerHTML = '<i class="fas fa-circle mr-1 text-[8px]"></i> At least 1 lowercase letter';
            
            if(checks.number) document.getElementById('numberCheck').innerHTML = '<i class="fas fa-check-circle mr-1"></i> At least 1 number';
            else document.getElementById('numberCheck').innerHTML = '<i class="fas fa-circle mr-1 text-[8px]"></i> At least 1 number';
            
            if(checks.special) document.getElementById('specialCheck').innerHTML = '<i class="fas fa-check-circle mr-1"></i> At least 1 special character (@$!%*?&)';
            else document.getElementById('specialCheck').innerHTML = '<i class="fas fa-circle mr-1 text-[8px]"></i> At least 1 special character (@$!%*?&)';
        });

        document.getElementById('password_confirmation').addEventListener('input', function() {
            const match = this.value === document.getElementById('password').value && this.value !== '';
            document.getElementById('matchCheck').innerHTML = match ? '<i class="fas fa-check-circle text-green-600 mr-1"></i> Passwords match' : '<i class="fas fa-times-circle text-red-500 mr-1"></i> Passwords do not match';
            document.getElementById('matchCheck').className = match ? 'mt-2 text-xs text-green-600' : 'mt-2 text-xs text-red-500';
        });

        // Role card selection
        document.querySelectorAll('.role-card').forEach(card => {
            card.addEventListener('click', function() {
                document.querySelectorAll('.role-card').forEach(c => c.classList.remove('border-purple-500', 'bg-purple-50'));
                this.classList.add('border-purple-500', 'bg-purple-50');
                this.querySelector('.role-radio').checked = true;
                document.getElementById('roleError').textContent = '';
            });
        });

        updateSteps();

        document.getElementById('registerForm').addEventListener('submit', function(e) {
            if(!validateStep3()) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>