@extends('layouts.app')

@section('title', 'Loan Repayments')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold">Loan Repayments</h1>
        <p class="text-gray-600 mt-1">Record and track loan repayments</p>
    </div>
    
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-blue-50 rounded-lg shadow p-4 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-600 text-sm">Active Loans</p>
                    <p class="text-2xl font-bold text-blue-700">{{ $stats['total_active'] }}</p>
                </div>
                <i class="fas fa-hand-holding-usd text-3xl text-blue-500"></i>
            </div>
        </div>
        <div class="bg-yellow-50 rounded-lg shadow p-4 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-600 text-sm">Outstanding Balance</p>
                    <p class="text-xl font-bold text-yellow-700">TZS {{ number_format($stats['total_outstanding'], 0) }}</p>
                </div>
                <i class="fas fa-money-bill-wave text-3xl text-yellow-500"></i>
            </div>
        </div>
        <div class="bg-green-50 rounded-lg shadow p-4 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-600 text-sm">Total Received</p>
                    <p class="text-xl font-bold text-green-700">TZS {{ number_format($stats['total_received'], 0) }}</p>
                </div>
                <i class="fas fa-check-circle text-3xl text-green-500"></i>
            </div>
        </div>
        <div class="bg-purple-50 rounded-lg shadow p-4 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-600 text-sm">Completed Loans</p>
                    <p class="text-2xl font-bold text-purple-700">{{ $stats['completed_count'] }}</p>
                </div>
                <i class="fas fa-trophy text-3xl text-purple-500"></i>
            </div>
        </div>
    </div>
    
    <!-- Active Loans Section -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h2 class="text-xl font-bold">Active Loans (Not Fully Paid)</h2>
            <p class="text-gray-500 text-sm mt-1">Record payments for these loans</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Debtor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Loan Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Paid</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Current Balance</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Progress</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($activeLoans as $loan)
                    @php
                        $percentage = ($loan->total_paid / $loan->requested_amount) * 100;
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $loan->debtor->name }}</div>
                            <div class="text-xs text-gray-500">{{ $loan->debtor->email }}</div>
                        </td>
                        <td class="px-6 py-4">{{ $loan->debtor->phone }}</td>
                        <td class="px-6 py-4">TZS {{ number_format($loan->requested_amount, 0) }}</td>
                        <td class="px-6 py-4 text-green-600">TZS {{ number_format($loan->total_paid, 0) }}</td>
                        <td class="px-6 py-4 text-red-600 font-bold">TZS {{ number_format($loan->current_balance, 0) }}</td>
                        <td class="px-6 py-4">{{ $loan->due_date ? $loan->due_date->format('Y-m-d') : 'N/A' }}</td>
                        <td class="px-6 py-4">
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                            <span class="text-xs text-gray-500">{{ round($percentage) }}% paid</span>
                        </td>
                        <td class="px-6 py-4 space-x-2">
                            <a href="{{ route('creditor.repayments.create', $loan) }}" 
                               class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                                <i class="fas fa-money-bill-wave mr-1"></i>Record Payment
                            </a>
                            <a href="{{ route('creditor.repayments.history', $loan) }}" 
                               class="text-blue-600 hover:text-blue-800 text-sm">
                                History
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-check-circle text-4xl mb-2 block text-green-500"></i>
                            No active loans! All loans are fully paid.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Completed Loans Section (Fully Paid) -->
    @if($completedLoans->count() > 0)
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h2 class="text-xl font-bold">Completed Loans (Fully Paid)</h2>
            <p class="text-gray-500 text-sm mt-1">These loans have been fully repaid</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Debtor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Loan Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Paid</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Completed Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($completedLoans as $loan)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $loan->debtor->name }}</div>
                            <div class="text-xs text-gray-500">{{ $loan->debtor->email }}</div>
                        </td>
                        <td class="px-6 py-4">TZS {{ number_format($loan->requested_amount, 0) }}</td>
                        <td class="px-6 py-4 text-green-600 font-bold">TZS {{ number_format($loan->total_paid, 0) }}</td>
                        <td class="px-6 py-4">{{ $loan->updated_at->format('Y-m-d') }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('creditor.repayments.history', $loan) }}" 
                               class="text-blue-600 hover:text-blue-800 text-sm">
                                View History
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection