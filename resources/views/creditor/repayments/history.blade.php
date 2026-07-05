@extends('layouts.app')

@section('title', 'Repayment History')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold">Repayment History</h1>
                <p class="text-gray-600 mt-1">Debtor   {{ $loan->debtor->name }}</p>
            </div>
            <div class="space-x-2">
                <a href="{{ route('creditor.repayments.create', $loan) }}" 
                   class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                    <i class="fas fa-plus mr-2"></i>New Payment
                </a>
                <a href="{{ route('creditor.repayments.index') }}" 
                   class="border px-4 py-2 rounded-lg hover:bg-gray-50">
                    Back
                </a>
            </div>
        </div>
    </div>
    
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-green-50 rounded-lg shadow p-4 text-center">
            <p class="text-green-600 text-sm">Total Paid</p>
            <p class="text-2xl font-bold text-green-700">TZS {{ number_format($loan->total_paid, 2) }}</p>
        </div>
        <div class="bg-red-50 rounded-lg shadow p-4 text-center">
            <p class="text-red-600 text-sm">Remaining Balance</p>
            <p class="text-2xl font-bold text-red-700">TZS {{ number_format($currentBalance, 2) }}</p>
        </div>
        <div class="bg-blue-50 rounded-lg shadow p-4 text-center">
            <p class="text-blue-600 text-sm">Payments Made</p>
            <p class="text-2xl font-bold text-blue-700">{{ $repayments->count() }}</p>
        </div>
    </div>
    
    <!-- Payments Table -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h2 class="text-xl font-bold">Payment Transactions</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount Paid</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Remaining Balance</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reference</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Recorded By</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Notes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($repayments as $repayment)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $repayment->payment_date->format('Y-m-d H:i') }}</td>
                        <td class="px-6 py-4 text-green-600 font-bold">TZS {{ number_format($repayment->amount_paid, 2) }}</td>
                        <td class="px-6 py-4">TZS {{ number_format($repayment->remaining_balance, 2) }}</td>
                        <td class="px-6 py-4">{{ $repayment->payment_reference ?? 'N/A' }}</td>
                        <td class="px-6 py-4">{{ $repayment->recordedBy->name ?? 'System' }}</td>
                        <td class="px-6 py-4 max-w-md">{{ Str::limit($repayment->notes, 50) }}</td>
                    </tr>
                    @empty
                    <tr>
                        
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            No payments recorded yet
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection