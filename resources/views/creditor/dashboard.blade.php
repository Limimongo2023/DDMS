@extends('layouts.app')

@section('title', 'Creditor Dashboard')

@section('content')
<div class="space-y-6">
    <h1 class="text-3xl font-bold text-gray-800">Creditor Dashboard</h1>
    <p class="text-gray-600">Welcome back, {{ Auth::user()->name }}!</p>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Loans</p>
                    <p class="text-2xl font-bold">{{ $stats['total_loans'] ?? 0 }}</p>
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

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Disbursed</p>
                    <p class="text-2xl font-bold">TZS {{ number_format($stats['total_disbursed'] ?? 0, 2) }}</p>
                </div>
                <i class="fas fa-money-bill-wave text-3xl text-purple-500"></i>
            </div>
        </div>
    </div>

    <!-- Recent Applications -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h2 class="text-xl font-bold">Recent Applications</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Debtor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($recentApplications ?? [] as $app)
                    <tr>
                        <td class="px-6 py-4">{{ $app->debtor->name }}</td>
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
                        <td class="px-6 py-4">
                            <a href="{{ route('creditor.applications') }}" class="text-blue-600 hover:text-blue-800">View</a>
                        </td>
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

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow p-6 text-white">
            <h3 class="text-xl font-bold mb-2">Create New Loan</h3>
            <p class="mb-4">Offer money or goods loans to debtors</p>
            <a href="{{ route('creditor.loans.create') }}" class="inline-block bg-white text-blue-600 px-4 py-2 rounded hover:bg-gray-100">
                Create Loan <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg shadow p-6 text-white">
            <h3 class="text-xl font-bold mb-2">Track Debtors</h3>
            <p class="mb-4">Monitor your debtors and their repayment status</p>
            <a href="{{ route('creditor.debtors.track') }}" class="inline-block bg-white text-purple-600 px-4 py-2 rounded hover:bg-gray-100">
                Track Now <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</div>
@endsection