@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="space-y-6">
    <h1 class="text-3xl font-bold text-gray-800">Admin Dashboard</h1>
    <p class="text-gray-600">Welcome back, {{ Auth::user()->name }}!</p>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Creditors</p>
                    <p class="text-2xl font-bold">{{ $stats['total_creditors'] ?? 0 }}</p>
                </div>
                <i class="fas fa-hand-holding-usd text-2xl text-blue-500"></i>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Debtors</p>
                    <p class="text-2xl font-bold">{{ $stats['total_debtors'] ?? 0 }}</p>
                </div>
                <i class="fas fa-users text-2xl text-green-500"></i>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Officers</p>
                    <p class="text-2xl font-bold">{{ $stats['total_officers'] ?? 0 }}</p>
                </div>
                <i class="fas fa-user-shield text-2xl text-purple-500"></i>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Active Loans</p>
                    <p class="text-2xl font-bold">{{ $stats['active_loans'] ?? 0 }}</p>
                </div>
                <i class="fas fa-check-circle text-2xl text-yellow-500"></i>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Pending Apps</p>
                    <p class="text-2xl font-bold">{{ $stats['pending_applications'] ?? 0 }}</p>
                </div>
                <i class="fas fa-clock text-2xl text-orange-500"></i>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Disbursed</p>
                    <p class="text-xl font-bold">TZS {{ number_format(($stats['total_disbursed'] ?? 0), 0) }}</p>
                </div>
                <i class="fas fa-money-bill-wave text-2xl text-red-500"></i>
            </div>
        </div>
    </div>

    <!-- Recent Applications -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b flex justify-between items-center">
            <h2 class="text-xl font-bold">Recent Applications</h2>
            <a href="{{ route('admin.applications') }}" class="text-blue-600 hover:text-blue-800">View All →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Debtor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Creditor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($recentApplications ?? [] as $app)
                    <tr>
                        <td class="px-6 py-4">{{ $app->debtor->name }}</td>
                        <td class="px-6 py-4">{{ $app->loan->creditor->name }}</td>
                        <td class="px-6 py-4">TZS {{ number_format($app->requested_amount, 2) }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full 
                                @if($app->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($app->status == 'approved') bg-blue-100 text-blue-800
                                @elseif($app->status == 'disbursed') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst($app->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">{{ $app->created_at->format('Y-m-d') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No applications yet</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="{{ route('admin.officers') }}" class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow p-6 text-white hover:shadow-lg transition">
            <i class="fas fa-user-shield text-3xl mb-2"></i>
            <h3 class="text-lg font-bold">Manage Officers</h3>
            <p class="text-sm opacity-90">Create and manage debt officers</p>
        </a>
        <a href="{{ route('admin.creditors') }}" class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg shadow p-6 text-white hover:shadow-lg transition">
            <i class="fas fa-hand-holding-usd text-3xl mb-2"></i>
            <h3 class="text-lg font-bold">Manage Creditors</h3>
            <p class="text-sm opacity-90">Assign officers to creditors</p>
        </a>
        <a href="{{ route('admin.reports') }}" class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg shadow p-6 text-white hover:shadow-lg transition">
            <i class="fas fa-chart-line text-3xl mb-2"></i>
            <h3 class="text-lg font-bold">View Reports</h3>
            <p class="text-sm opacity-90">Generate system reports</p>
        </a>
    </div>
</div>
@endsection