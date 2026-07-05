@extends('layouts.app')

@section('title', 'Payment Receipt')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Receipt Header -->
        <div class="gradient-bg px-6 py-4 text-white">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold">PAYMENT RECEIPT</h1>
                    <p class="text-white/80">Digital Debt Management System</p>
                </div>
                <div class="text-right">
                    <p class="text-sm">Receipt #: {{ $receipt['receipt_number'] }}</p>
                    <p class="text-sm">Date: {{ $receipt['payment_date'] }}</p>
                </div>
            </div>
        </div>

        <!-- Receipt Body -->
        <div class="p-6">
            <!-- Debtor & Creditor Info -->
            <div class="grid grid-cols-2 gap-4 mb-6 pb-4 border-b">
                <div>
                    <h3 class="font-bold text-gray-700">Received From:</h3>
                    <p class="text-gray-800">{{ $receipt['debtor_name'] }}</p>
                </div>
                <div>
                    <h3 class="font-bold text-gray-700">Received By:</h3>
                    <p class="text-gray-800">{{ $receipt['creditor_name'] }}</p>
                </div>
            </div>

            <!-- Payment Details -->
            <div class="mb-6">
                <h3 class="font-bold text-gray-700 mb-3">Payment Details</h3>
                <table class="w-full">
                    <tr class="border-b">
                        <td class="py-2 text-gray-600">Loan ID:</td>
                        <td class="py-2 font-medium">#{{ $receipt['loan_id'] }}</td>
                    </tr>
                    <tr class="border-b">
                        <td class="py-2 text-gray-600">Amount Paid:</td>
                        <td class="py-2 font-bold text-green-600">TZS {{ number_format($receipt['amount_paid'], 2) }}</td>
                    </tr>
                    <tr class="border-b">
                        <td class="py-2 text-gray-600">Payment Reference:</td>
                        <td class="py-2">{{ $receipt['payment_reference'] ?? 'N/A' }}</td>
                    </tr>
                    <tr class="border-b">
                        <td class="py-2 text-gray-600">Remaining Balance:</td>
                        <td class="py-2 text-red-600">TZS {{ number_format($receipt['remaining_balance'], 2) }}</td>
                    </tr>
                    <tr class="border-b">
                        <td class="py-2 text-gray-600">Status:</td>
                        <td class="py-2">
                            <span class="px-2 py-1 rounded-full text-xs {{ $receipt['status'] == 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $receipt['status'] == 'completed' ? 'FULLY PAID' : 'PARTIAL PAYMENT' }}
                            </span>
                        </td>
                    </tr>
                    @if($receipt['notes'])
                    <tr class="border-b">
                        <td class="py-2 text-gray-600">Notes:</td>
                        <td class="py-2">{{ $receipt['notes'] }}</td>
                    </tr>
                    @endif
                </table>
            </div>

            <!-- Footer -->
            <div class="text-center pt-4 border-t">
                <p class="text-sm text-gray-500">Thank you for your payment!</p>
                <p class="text-xs text-gray-400 mt-2">This is a computer-generated receipt. No signature required.</p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="bg-gray-50 px-6 py-4 flex justify-between">
            <a href="{{ route('debtor.repayments.history', $loan) }}" class="text-purple-600 hover:text-purple-800">
                ← Back to History
            </a>
            <button onclick="window.print()" class="gradient-bg text-white px-4 py-2 rounded-lg hover:opacity-90">
                <i class="fas fa-print mr-2"></i>Print Receipt
            </button>
        </div>
    </div>
</div>

<style>
@media print {
    nav, .sidebar, button, .gradient-bg {
        display: none !important;
    }
    body {
        background: white;
    }
    .max-w-3xl {
        max-width: 100%;
        margin: 0;
        padding: 0;
    }
    .shadow-lg {
        box-shadow: none;
    }
}
</style>
@endsection