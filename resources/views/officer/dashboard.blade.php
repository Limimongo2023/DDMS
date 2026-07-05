@extends('layouts.app')

@section('title', 'Officer Dashboard')

@section('content')
<div class="space-y-6">
    <h1 class="text-3xl font-bold text-gray-800">Debt Officer Dashboard</h1>
    <p class="text-gray-600">Welcome back, {{ Auth::user()->name }}!</p>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Assigned Creditors</p>
                    <p class="text-2xl font-bold">{{ $stats['assigned_creditors'] ?? 0 }}</p>
                </div>
                <i class="fas fa-hand-holding-usd text-3xl text-blue-500"></i>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Active Loans</p>
                    <p class="text-2xl font-bold">{{ $stats['active_loans'] ?? 0 }}</p>
                </div>
                <i class="fas fa-check-circle text-3xl text-green-500"></i>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Pending Applications</p>
                    <p class="text-2xl font-bold">{{ $stats['pending_applications'] ?? 0 }}</p>
                </div>
                <i class="fas fa-clock text-3xl text-yellow-500"></i>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Overdue Payments</p>
                    <p class="text-2xl font-bold text-red-600">{{ $stats['overdue_payments'] ?? 0 }}</p>
                </div>
                <i class="fas fa-exclamation-triangle text-3xl text-red-500"></i>
            </div>
        </div>
    </div>

    <!-- Pending Applications -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b flex justify-between items-center">
            <h2 class="text-xl font-bold">Pending Applications for Review</h2>
            <a href="#" class="text-blue-600 hover:text-blue-800 text-sm">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Debtor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Creditor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($pendingApplications ?? [] as $app)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $app->debtor->name }}</div>
                            <div class="text-xs text-gray-500">{{ $app->debtor->email }}</div>
                        </td>
                        <td class="px-6 py-4">{{ $app->loan->creditor->name }}</td>
                        <td class="px-6 py-4">TZS {{ number_format($app->requested_amount, 2) }}</td>
                        <td class="px-6 py-4">{{ $app->created_at->format('Y-m-d') }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('officer.applications.review', $app->id) }}" 
                               class="gradient-bg text-white px-3 py-1 rounded text-sm hover:opacity-90">
                                Review
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-check-circle text-4xl mb-2 block text-green-500"></i>
                            No pending applications
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <a href="{{ route('officer.debtors.track') }}" class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow p-6 text-white hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <i class="fas fa-search text-3xl mb-2"></i>
                    <h3 class="text-lg font-bold">Track Debtors</h3>
                    <p class="text-sm opacity-90">Monitor assigned debtors</p>
                </div>
                <i class="fas fa-arrow-right text-2xl"></i>
            </div>
        </a>
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg shadow p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <i class="fas fa-chart-line text-3xl mb-2"></i>
                    <h3 class="text-lg font-bold">Performance Overview</h3>
                    <p class="text-sm opacity-90">Review your performance metrics</p>
                </div>
                <i class="fas fa-chart-pie text-2xl"></i>
            </div>
        </div>
    </div>
</div>
@endsection