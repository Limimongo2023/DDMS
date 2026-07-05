<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Digital Debt Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        * { font-family: 'Inter', sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .hover-scale {
            transition: transform 0.3s ease;
        }
        .hover-scale:hover {
            transform: scale(1.05);
        }
        .counter {
            font-size: 2.5rem;
            font-weight: bold;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg fixed w-full z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 gradient-bg rounded-lg flex items-center justify-center">
                        <i class="fas fa-hand-holding-usd text-white text-xl"></i>
                    </div>
                    <span class="text-2xl font-bold gradient-text">
                        DebtManage
                    </span>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="{{ url('/') }}" class="text-gray-700 hover:text-purple-600 transition">Home</a>
                    <a href="{{ route('about') }}" class="text-purple-600 font-semibold">About Us</a>
                    <a href="{{ url('/#features') }}" class="text-gray-700 hover:text-purple-600 transition">Features</a>
                    <a href="{{ url('/#contact') }}" class="text-gray-700 hover:text-purple-600 transition">Contact</a>
                </div>
                <div class="space-x-4">
                    @auth
                        @if(auth()->user()->role == 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="px-6 py-2 gradient-bg text-white rounded-lg hover:shadow-lg transition">
                                Dashboard
                            </a>
                        @elseif(auth()->user()->role == 'creditor')
                            <a href="{{ route('creditor.dashboard') }}" class="px-6 py-2 gradient-bg text-white rounded-lg hover:shadow-lg transition">
                                Dashboard
                            </a>
                        @elseif(auth()->user()->role == 'debtor')
                            <a href="{{ route('debtor.dashboard') }}" class="px-6 py-2 gradient-bg text-white rounded-lg hover:shadow-lg transition">
                                Dashboard
                            </a>
                        @elseif(auth()->user()->role == 'debt_officer')
                            <a href="{{ route('officer.dashboard') }}" class="px-6 py-2 gradient-bg text-white rounded-lg hover:shadow-lg transition">
                                Dashboard
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="px-6 py-2 border-2 border-purple-600 text-purple-600 rounded-lg hover:bg-purple-600 hover:text-white transition">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="px-6 py-2 gradient-bg text-white rounded-lg hover:shadow-lg transition">
                            Get Started
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-32 pb-20 gradient-bg relative overflow-hidden">
        <div class="absolute inset-0 bg-black/20"></div>
        <div class="absolute top-20 left-10 w-72 h-72 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center">
                <h1 class="text-5xl md:text-6xl font-bold text-white mb-6 animate-fade-in">
                    About <span class="text-yellow-300">DebtManage</span>
                </h1>
                <p class="text-xl text-white/90 max-w-3xl mx-auto">
                    Empowering financial freedom through smart debt management solutions
                </p>
            </div>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="py-20">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-4xl font-bold text-gray-800 mb-4">Our Story</h2>
                    <div class="w-20 h-1 gradient-bg rounded mb-6"></div>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Founded in 2026, DebtManage was born from a simple observation: 
                        millions of people and small businesses struggle to manage their debts 
                        effectively due to lack of proper digital tools.
                    </p>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Traditional methods relying on manual records and informal agreements 
                        often lead to poor tracking, delayed repayments, and financial inefficiencies. 
                        We set out to change that.
                    </p>
                    <p class="text-gray-600 leading-relaxed">
                        Today, DebtManage is Tanzania's leading digital debt management platform, 
                        connecting creditors with debtors and providing powerful tools for 
                        tracking, monitoring, and managing financial obligations.
                    </p>
                </div>
                <div class="relative">
                    <div class="absolute -top-4 -left-4 w-72 h-72 bg-purple-100 rounded-full opacity-50"></div>
                    <img src="https://cdn-icons-png.flaticon.com/512/1055/1055687.png" 
                         alt="Our Story" 
                         class="relative z-10 w-full max-w-md mx-auto">
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="py-20 bg-gray-100">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-white rounded-2xl shadow-lg p-8 hover-scale">
                    <div class="w-16 h-16 gradient-bg rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-bullseye text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Our Mission</h3>
                    <p class="text-gray-600 leading-relaxed">
                        To democratize debt management by providing an accessible, secure, 
                        and efficient digital platform that empowers individuals and businesses 
                        to take control of their financial future.
                    </p>
                </div>
                <div class="bg-white rounded-2xl shadow-lg p-8 hover-scale">
                    <div class="w-16 h-16 gradient-bg rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-eye text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Our Vision</h3>
                    <p class="text-gray-600 leading-relaxed">
                        To become Africa's most trusted digital debt management ecosystem, 
                        fostering financial inclusion and responsible lending across the continent.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values -->
    <section class="py-20">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Our Core Values</h2>
                <p class="text-gray-600 text-lg">The principles that guide everything we do</p>
                <div class="w-20 h-1 gradient-bg rounded mx-auto mt-4"></div>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center group">
                    <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-purple-200 transition">
                        <i class="fas fa-shield-alt text-3xl text-purple-600"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">Trust & Security</h4>
                    <p class="text-gray-500 text-sm">Your data is protected with enterprise-grade security</p>
                </div>
                <div class="text-center group">
                    <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-purple-200 transition">
                        <i class="fas fa-lightbulb text-3xl text-purple-600"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">Innovation</h4>
                    <p class="text-gray-500 text-sm">Continuously improving our platform with cutting-edge tech</p>
                </div>
                <div class="text-center group">
                    <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-purple-200 transition">
                        <i class="fas fa-handshake text-3xl text-purple-600"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">Integrity</h4>
                    <p class="text-gray-500 text-sm">Transparent operations and fair practices always</p>
                </div>
                <div class="text-center group">
                    <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-purple-200 transition">
                        <i class="fas fa-users text-3xl text-purple-600"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">Customer First</h4>
                    <p class="text-gray-500 text-sm">Your success is our top priority</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Counter Section -->
    <section class="py-20 gradient-bg relative overflow-hidden">
        <div class="absolute inset-0 bg-black/20"></div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="grid md:grid-cols-4 gap-8 text-center text-white">
                <div>
                    <div class="counter text-5xl font-bold mb-2" data-target="5000">0</div>
                    <p class="text-white/90">Active Users</p>
                </div>
                <div>
                    <div class="counter text-5xl font-bold mb-2" data-target="10000">0</div>
                    <p class="text-white/90">Loans Processed</p>
                </div>
                <div>
                    <div class="counter text-5xl font-bold mb-2" data-target="50">0</div>
                    <p class="text-white/90">Partner Creditors</p>
                </div>
                <div>
                    <div class="counter text-5xl font-bold mb-2" data-target="98">0</div>
                    <p class="text-white/90">Satisfaction Rate</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-20">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Meet Our Leadership</h2>
                <p class="text-gray-600 text-lg">The passionate team behind DebtManage</p>
                <div class="w-20 h-1 gradient-bg rounded mx-auto mt-4"></div>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="text-center group">
                    <div class="w-40 h-40 rounded-full overflow-hidden mx-auto mb-4 border-4 border-purple-200 group-hover:border-purple-400 transition">
                        <img src="https://randomuser.me/api/portraits/men/1.jpg" alt="CEO" class="w-full h-full object-cover">
                    </div>
                    <h4 class="text-xl font-bold text-gray-800">John Mbeki</h4>
                    <p class="text-purple-600 mb-2">CEO & Founder</p>
                    <p class="text-gray-500 text-sm">20+ years in fintech and digital innovation</p>
                </div>
                <div class="text-center group">
                    <div class="w-40 h-40 rounded-full overflow-hidden mx-auto mb-4 border-4 border-purple-200 group-hover:border-purple-400 transition">
                        <img src="https://randomuser.me/api/portraits/women/2.jpg" alt="CTO" class="w-full h-full object-cover">
                    </div>
                    <h4 class="text-xl font-bold text-gray-800">Sarah Mushi</h4>
                    <p class="text-purple-600 mb-2">Chief Technology Officer</p>
                    <p class="text-gray-500 text-sm">Expert in scalable web applications</p>
                </div>
                <div class="text-center group">
                    <div class="w-40 h-40 rounded-full overflow-hidden mx-auto mb-4 border-4 border-purple-200 group-hover:border-purple-400 transition">
                        <img src="https://randomuser.me/api/portraits/men/3.jpg" alt="COO" class="w-full h-full object-cover">
                    </div>
                    <h4 class="text-xl font-bold text-gray-800">James Omondi</h4>
                    <p class="text-purple-600 mb-2">Chief Operations Officer</p>
                    <p class="text-gray-500 text-sm">Operations and customer experience specialist</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-20 bg-gray-100">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Why Choose Us</h2>
                <p class="text-gray-600 text-lg">What makes DebtManage the preferred choice</p>
                <div class="w-20 h-1 gradient-bg rounded mx-auto mt-4"></div>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="flex items-start space-x-4">
                    <i class="fas fa-clock text-purple-600 text-2xl mt-1"></i>
                    <div>
                        <h4 class="text-lg font-bold text-gray-800 mb-2">Fast & Efficient</h4>
                        <p class="text-gray-500 text-sm">Quick loan processing and real-time tracking</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <i class="fas fa-lock text-purple-600 text-2xl mt-1"></i>
                    <div>
                        <h4 class="text-lg font-bold text-gray-800 mb-2">Secure Platform</h4>
                        <p class="text-gray-500 text-sm">Bank-grade security for your sensitive data</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <i class="fas fa-mobile-alt text-purple-600 text-2xl mt-1"></i>
                    <div>
                        <h4 class="text-lg font-bold text-gray-800 mb-2">Mobile Friendly</h4>
                        <p class="text-gray-500 text-sm">Access your account anytime, anywhere</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <i class="fas fa-headset text-purple-600 text-2xl mt-1"></i>
                    <div>
                        <h4 class="text-lg font-bold text-gray-800 mb-2">24/7 Support</h4>
                        <p class="text-gray-500 text-sm">Dedicated support team always ready to help</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <i class="fas fa-chart-line text-purple-600 text-2xl mt-1"></i>
                    <div>
                        <h4 class="text-lg font-bold text-gray-800 mb-2">Smart Analytics</h4>
                        <p class="text-gray-500 text-sm">Data-driven insights for better decisions</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <i class="fas fa-bell text-purple-600 text-2xl mt-1"></i>
                    <div>
                        <h4 class="text-lg font-bold text-gray-800 mb-2">Automated Reminders</h4>
                        <p class="text-gray-500 text-sm">Never miss a payment with smart notifications</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-20">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">What Our Users Say</h2>
                <p class="text-gray-600 text-lg">Trusted by thousands of satisfied users</p>
                <div class="w-20 h-1 gradient-bg rounded mx-auto mt-4"></div>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white rounded-2xl shadow-lg p-6 hover-scale">
                    <div class="flex text-yellow-400 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 mb-4">
                        "DebtManage has transformed how I manage my business loans. The platform is intuitive and the support team is exceptional!"
                    </p>
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center mr-3">
                            <i class="fas fa-user text-purple-600"></i>
                        </div>
                        <div>
                            <h5 class="font-bold text-gray-800">Grace Mwangi</h5>
                            <p class="text-xs text-gray-500">Small Business Owner</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-2xl shadow-lg p-6 hover-scale">
                    <div class="flex text-yellow-400 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 mb-4">
                        "As a creditor, tracking loan repayments used to be a headache. Now everything is automated and transparent."
                    </p>
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center mr-3">
                            <i class="fas fa-user text-purple-600"></i>
                        </div>
                        <div>
                            <h5 class="font-bold text-gray-800">David Kimathi</h5>
                            <p class="text-xs text-gray-500">Creditor</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-2xl shadow-lg p-6 hover-scale">
                    <div class="flex text-yellow-400 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 mb-4">
                        "The SMS reminders have been a game-changer. Our loan recovery rate has improved significantly."
                    </p>
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center mr-3">
                            <i class="fas fa-user text-purple-600"></i>
                        </div>
                        <div>
                            <h5 class="font-bold text-gray-800">Michael Otieno</h5>
                            <p class="text-xs text-gray-500">Debt Officer</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 gradient-bg relative overflow-hidden">
        <div class="absolute inset-0 bg-black/20"></div>
        <div class="container mx-auto px-6 text-center relative z-10">
            <h2 class="text-4xl font-bold text-white mb-4">Ready to Get Started?</h2>
            <p class="text-xl text-white/90 mb-8">Join thousands of users managing their debts smarter</p>
            <a href="{{ route('register') }}" class="inline-block px-8 py-3 bg-white text-purple-600 rounded-lg font-semibold hover:shadow-xl transform hover:scale-105 transition-all duration-300">
                Create Free Account
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <i class="fas fa-hand-holding-usd text-2xl"></i>
                        <span class="text-xl font-bold">DebtManage</span>
                    </div>
                    <p class="text-gray-400">Smart debt management for a better financial future.</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="{{ url('/') }}" class="hover:text-white">Home</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white">About Us</a></li>
                        <li><a href="{{ url('/#features') }}" class="hover:text-white">Features</a></li>
                        <li><a href="{{ url('/#contact') }}" class="hover:text-white">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Legal</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-white">Terms of Service</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Contact Us</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><i class="fas fa-envelope mr-2"></i> info@debtmanage.com</li>
                        <li><i class="fas fa-phone mr-2"></i> +255 700 000 000</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i> Dar es Salaam, Tanzania</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 Digital Debt Management System. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.8s ease-out;
        }
    </style>

    <script>
        // Counter animation
        const counters = document.querySelectorAll('.counter');
        const speed = 200;

        const animateCounter = (counter) => {
            const target = parseInt(counter.getAttribute('data-target'));
            let count = 0;
            const increment = target / speed;

            const updateCount = () => {
                count += increment;
                if (count < target) {
                    counter.innerText = Math.ceil(count);
                    setTimeout(updateCount, 20);
                } else {
                    counter.innerText = target;
                }
            };
            updateCount();
        };

        // Intersection Observer for counters
        const observerOptions = {
            threshold: 0.5,
            rootMargin: "0px"
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    animateCounter(counter);
                    observer.unobserve(counter);
                }
            });
        }, observerOptions);

        counters.forEach(counter => {
            observer.observe(counter);
        });
    </script>
</body>
</html>