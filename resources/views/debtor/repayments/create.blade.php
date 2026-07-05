@extends('layouts.app')

@section('title', 'Make Repayment')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h1 class="text-2xl font-bold">Make Repayment</h1>
            <p class="text-gray-600 mt-1">Make a payment towards your loan</p>
        </div>
        
        <div class="p-6">
            <!-- Loan Summary -->
            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                <h3 class="font-bold mb-2">Loan Summary</h3>
                <div class="grid grid-cols-2 gap-2 text-sm">
                    <p><strong>Creditor:</strong> {{ $application->loan->creditor->name }}</p>
                    <p><strong>Loan Amount:</strong> TZS {{ number_format($application->requested_amount, 2) }}</p>
                    <p><strong>Total Paid:</strong> TZS {{ number_format($application->repayments->sum('amount_paid'), 2) }}</p>
                    <p class="text-red-600"><strong>Remaining:</strong> TZS {{ number_format($remainingBalance, 2) }}</p>
                    @if($application->due_date)
                        <p><strong>Due Date:</strong> {{ $application->due_date->format('Y-m-d') }}</p>
                        <p class="{{ $application->due_date < now() ? 'text-red-600' : 'text-green-600' }}">
                            <strong>Status:</strong> {{ $application->due_date < now() ? 'Overdue' : 'On Time' }}
                        </p>
                    @endif
                </div>
            </div>
            
            <form method="POST" action="{{ route('debtor.repayments.store', $application) }}">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Payment Amount (TZS) *</label>
                    <input type="number" name="amount" step="0.01" required
                           min="1" max="{{ $remainingBalance }}"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-purple-500"
                           placeholder="Enter amount up to {{ number_format($remainingBalance, 2) }}">
                    <p class="text-xs text-gray-500 mt-1">Maximum: TZS {{ number_format($remainingBalance, 2) }}</p>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Payment Method</label>
                    <select name="payment_method" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-purple-500">
                        <option value="cash">Cash</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="mobile_money">Mobile Money</option>
                        <option value="cheque">Cheque</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Notes (Optional)</label>
                    <textarea name="notes" rows="3" 
                              class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-purple-500"
                              placeholder="Any additional information..."></textarea>
                </div>
                
                <div class="flex justify-end space-x-3 pt-4 border-t">
                    <a href="{{ route('debtor.dashboard') }}" class="px-6 py-2 border rounded-lg hover:bg-gray-50 transition">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2 gradient-bg text-white rounded-lg hover:opacity-90 transition">
                        <i class="fas fa-check-circle mr-2"></i>Submit Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection