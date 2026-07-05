<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Digital Debt Management System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        * { font-family: 'Inter', sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .sidebar-item:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: translateX(5px);
        }
    </style>
</head>
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<body class="bg-gray-100">
    <!-- Top Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="px-6 py-3 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 gradient-bg rounded-lg flex items-center justify-center">
                    <i class="fas fa-hand-holding-usd text-white"></i>
                </div>
                <span class="text-xl font-bold gradient-bg bg-clip-text text-transparent">
                    DebtManage
                </span>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-gray-600">
                    <i class="fas fa-user mr-2"></i>{{ Auth::user()->name }}
                    <span class="text-xs text-gray-400 ml-2">({{ ucfirst(Auth::user()->role) }})</span>
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-500 hover:text-red-700">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-lg min-h-screen">
            <div class="p-4">
                @php
                    $role = Auth::user()->role;
                @endphp

                @if($role == 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-lg mb-2 text-gray-700 hover:text-white transition">
                        <i class="fas fa-tachometer-alt w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.officers') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-lg mb-2 text-gray-700 hover:text-white transition">
                        <i class="fas fa-user-shield w-5"></i>
                        <span>Debt Officers</span>
                    </a>
                    <a href="{{ route('admin.creditors') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-lg mb-2 text-gray-700 hover:text-white transition">
                        <i class="fas fa-hand-holding-usd w-5"></i>
                        <span>Creditors</span>
                    </a>
                    <a href="{{ route('admin.debtors') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-lg mb-2 text-gray-700 hover:text-white transition">
                        <i class="fas fa-users w-5"></i>
                        <span>Debtors</span>
                    </a>
                    <a href="{{ route('admin.applications') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-lg mb-2 text-gray-700 hover:text-white transition">
                        <i class="fas fa-file-alt w-5"></i>
                        <span>Applications</span>
                    </a>
                    <a href="{{ route('admin.reports') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-lg mb-2 text-gray-700 hover:text-white transition">
                        <i class="fas fa-chart-line w-5"></i>
                        <span>Reports</span>
                    </a>
                    
                    <a href="{{ route('admin.creditors') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-lg mb-2 text-gray-700 hover:text-white transition">
        <i class="fas fa-hand-holding-usd w-5"></i>
        <span>All Creditors</span>
    </a>
    <a href="{{ route('admin.creditors.pending') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-lg mb-2 text-gray-700 hover:text-white transition">
        <i class="fas fa-clock w-5"></i>
        <span>Pending Verifications</span>
        @if($pendingCount ?? 0 > 0)
            <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1">{{ $pendingCount }}</span>
        @endif
    </a>
                @endif

                @if($role == 'creditor')
                    <a href="{{ route('creditor.dashboard') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-lg mb-2 text-gray-700 hover:text-white transition">
                        <i class="fas fa-tachometer-alt w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('creditor.loans') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-lg mb-2 text-gray-700 hover:text-white transition">
                        <i class="fas fa-hand-holding-usd w-5"></i>
                        <span>My Loans</span>
                    </a>
                    <a href="{{ route('creditor.loans.create') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-lg mb-2 text-gray-700 hover:text-white transition">
                        <i class="fas fa-plus-circle w-5"></i>
                        <span>Create Loan</span>
                    </a>
                    <a href="{{ route('creditor.applications') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-lg mb-2 text-gray-700 hover:text-white transition">
                        <i class="fas fa-file-alt w-5"></i>
                        <span>Applications</span>
                    </a>
                    <a href="{{ route('creditor.debtors.track') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-lg mb-2 text-gray-700 hover:text-white transition">
                        <i class="fas fa-search w-5"></i>
                        <span>Track Debtors</span>
                    </a>
                     <a href="{{ route('creditor.repayments.index') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-lg mb-2 text-gray-700 hover:text-white transition">
        <i class="fas fa-money-bill-wave w-5"></i>
        <span>Repayments</span>
    </a>
                @endif

                @if($role == 'debtor')
                    <a href="{{ route('debtor.dashboard') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-lg mb-2 text-gray-700 hover:text-white transition">
                        <i class="fas fa-tachometer-alt w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('debtor.loans.browse') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-lg mb-2 text-gray-700 hover:text-white transition">
                        <i class="fas fa-search w-5"></i>
                        <span>Browse Loans</span>
                    </a>
                    <a href="{{ route('debtor.applications') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-lg mb-2 text-gray-700 hover:text-white transition">
                        <i class="fas fa-file-alt w-5"></i>
                        <span>My Applications</span>
                    </a>
                   
                @endif

                @if($role == 'debt_officer')
                    <a href="{{ route('officer.dashboard') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-lg mb-2 text-gray-700 hover:text-white transition">
                        <i class="fas fa-tachometer-alt w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('officer.debtors.track') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-lg mb-2 text-gray-700 hover:text-white transition">
                        <i class="fas fa-search w-5"></i>
                        <span>Track Debtors</span>
                    </a>
    <a href="{{ route('officer.enforcement.index') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-lg mb-2 text-gray-700 hover:text-white transition">
        <i class="fas fa-gavel w-5"></i>
        <span>Enforcement</span>
    </a>
                @endif
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-6">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>
    <!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</body>
</html>