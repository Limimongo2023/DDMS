@extends('layouts.app')

@section('title', 'Record Repayment')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h1 class="text-2xl font-bold">Record Loan Repayment</h1>
            <p class="text-gray-600 mt-1">Enter payment details for {{ $loan->debtor->name }}</p>
        </div>
        
        <div class="p-6">
            <!-- Loan Summary Card -->
            <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-lg p-4 mb-6">
                <h3 class="font-bold text-lg mb-3">Loan Summary</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-600 text-sm">Debtor Name:</p>
                        <p class="font-medium">{{ $loan->debtor->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Phone:</p>
                        <p class="font-medium">{{ $loan->debtor->phone }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Loan Amount:</p>
                        <p class="font-bold text-green-600">TZS {{ number_format($loan->requested_amount, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Total Paid:</p>
                        <p class="font-bold text-blue-600">TZS {{ number_format($totalPaid, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Current Balance:</p>
                        <p class="font-bold text-red-600 text-lg">TZS {{ number_format($currentBalance, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Due Date:</p>
                        <p class="font-medium">{{ $loan->due_date ? $loan->due_date->format('Y-m-d') : 'N/A' }}</p>
                    </div>
                </div>
                
                <!-- Progress Bar -->
                @php
                    $percentage = ($totalPaid / $loan->requested_amount) * 100;
                @endphp
                <div class="mt-3">
                    <div class="flex justify-between text-xs text-gray-600 mb-1">
                        <span>Payment Progress</span>
                        <span>{{ round($percentage) }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                    </div>
                </div>
            </div>
            
            <!-- Repayment Form -->
            <form method="POST" action="{{ route('creditor.repayments.store', $loan) }}">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Payment Amount (TZS) *</label>
                    <input type="number" name="amount" step="0.01" required
                           min="1" max="{{ $currentBalance }}"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-purple-500"
                           placeholder="Enter amount up to {{ number_format($currentBalance, 2) }}">
                    <p class="text-xs text-gray-500 mt-1">Maximum: TZS {{ number_format($currentBalance, 2) }}</p>
                    @error('amount')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Payment Reference (Optional)</label>
                    <input type="text" name="payment_reference" 
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-purple-500"
                           placeholder="Cash, Bank Transfer Ref, Check #, etc.">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Notes (Optional)</label>
                    <textarea name="notes" rows="3" 
                              class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-purple-500"
                              placeholder="Additional payment details..."></textarea>
                </div>
                
                <div class="flex justify-end space-x-3 pt-4 border-t">
                    <a href="{{ route('creditor.repayments.index') }}" class="px-6 py-2 border rounded-lg hover:bg-gray-50">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2 gradient-bg text-white rounded-lg hover:opacity-90">
                        <i class="fas fa-save mr-2"></i>Record Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection