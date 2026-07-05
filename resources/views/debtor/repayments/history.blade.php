@extends('layouts.app')

@section('title', 'My Repayment History')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold">My Repayment History</h1>
                <p class="text-gray-600 mt-1">View all your payment transactions</p>
            </div>
            <a href="{{ route('debtor.dashboard') }}" class="text-purple-600 hover:text-purple-800">
                ← Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-green-50 rounded-lg shadow p-4 text-center border-l-4 border-green-500">
            <p class="text-green-600 text-sm">Total Paid</p>
            <p class="text-2xl font-bold text-green-700">TZS {{ number_format($totalPaid, 2) }}</p>
        </div>
        <div class="bg-red-50 rounded-lg shadow p-4 text-center border-l-4 border-red-500">
            <p class="text-red-600 text-sm">Remaining Balance</p>
            <p class="text-2xl font-bold text-red-700">TZS {{ number_format($currentBalance, 2) }}</p>
        </div>
        <div class="bg-blue-50 rounded-lg shadow p-4 text-center border-l-4 border-blue-500">
            <p class="text-blue-600 text-sm">Total Transactions</p>
            <p class="text-2xl font-bold text-blue-700">{{ $repayments->count() }}</p>
        </div>
    </div>

    <!-- Repayments Table -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h2 class="text-xl font-bold">Payment Transactions</h2>
            <p class="text-gray-500 text-sm mt-1">Loan #{{ $loan->id }} - {{ $loan->loan->creditor->name }}</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount Paid</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Remaining Balance</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reference</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Receipt</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($repayments as $repayment)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $repayment->payment_date->format('Y-m-d H:i') }}</td>
                        <td class="px-6 py-4 text-green-600 font-bold">TZS {{ number_format($repayment->amount_paid, 2) }}</td>
                        <td class="px-6 py-4">TZS {{ number_format($repayment->remaining_balance, 2) }}</td>
                        <td class="px-6 py-4">{{ $repayment->payment_reference ?? 'N/A' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full 
                                @if($repayment->status == 'completed') bg-green-100 text-green-800
                                @elseif($repayment->status == 'partial') bg-yellow-100 text-yellow-800
                                @else bg-blue-100 text-blue-800 @endif">
                                {{ ucfirst($repayment->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <!-- RECEIPT LINK - as requested -->
                            <a href="{{ route('debtor.repayments.receipt', $repayment) }}" 
                               class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-receipt mr-1"></i> Receipt
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-receipt text-4xl mb-2 block text-gray-400"></i>
                            No payment transactions found for this loan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Back Button -->
    <div class="flex justify-end">
        <a href="{{ route('debtor.dashboard') }}" class="px-6 py-2 border rounded-lg hover:bg-gray-50">
            Back to Dashboard
        </a>
    </div>
</div>
@endsection