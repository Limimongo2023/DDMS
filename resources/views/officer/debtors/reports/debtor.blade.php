@extends('layouts.app')

@section('title', 'Debtor Report - ' . $debtor->name)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold">Debtor Report</h1>
                <p class="text-gray-600 mt-1">Detailed report for {{ $debtor->name }}</p>
            </div>
            <button onclick="window.print()" class="gradient-bg text-white px-4 py-2 rounded-lg">
                <i class="fas fa-print mr-2"></i> Print Report
            </button>
        </div>
    </div>

    <!-- Debtor Information -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-bold mb-4">Debtor Information</h2>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <p><strong>Full Name:</strong> {{ $report['debtor_name'] }}</p>
                <p><strong>Email:</strong> {{ $report['debtor_email'] }}</p>
                <p><strong>Phone:</strong> {{ $report['debtor_phone'] }}</p>
            </div>
            <div>
                <p><strong>Address:</strong> {{ $report['debtor_address'] ?? 'N/A' }}</p>
                <p><strong>Member Since:</strong> {{ $debtor->created_at->format('Y-m-d') }}</p>
                <p><strong>Total Loans:</strong> {{ $report['total_loans'] }}</p>
            </div>
        </div>
    </div>

    <!-- Financial Summary -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <p class="text-gray-500 text-sm">Total Borrowed</p>
            <p class="text-2xl font-bold text-blue-600">TZS {{ number_format($report['total_borrowed'], 2) }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <p class="text-gray-500 text-sm">Total Repaid</p>
            <p class="text-2xl font-bold text-green-600">TZS {{ number_format($report['total_repaid'], 2) }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <p class="text-gray-500 text-sm">Outstanding</p>
            <p class="text-2xl font-bold text-red-600">TZS {{ number_format($report['outstanding'], 2) }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <p class="text-gray-500 text-sm">Repayment Rate</p>
            <p class="text-2xl font-bold text-purple-600">
                {{ $report['total_borrowed'] > 0 ? round(($report['total_repaid'] / $report['total_borrowed']) * 100, 2) : 0 }}%
            </p>
        </div>
    </div>

    <!-- Loan History -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h2 class="text-lg font-bold">Loan History</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Loan ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Creditor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Repaid</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($report['applications'] as $app)
                    <tr>
                        <td class="px-6 py-4">#{{ $app->id }}</td>
                        <td class="px-6 py-4">{{ $app->loan->creditor->name }}</td>
                        <td class="px-6 py-4">TZS {{ number_format($app->requested_amount, 2) }}</td>
                        <td class="px-6 py-4 text-green-600">TZS {{ number_format($app->repayments->sum('amount_paid'), 2) }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full 
                                @if($app->status == 'disbursed') bg-green-100 text-green-800
                                @elseif($app->status == 'completed') bg-blue-100 text-blue-800
                                @elseif($app->status == 'pending') bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst($app->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            {{ $app->due_date ? $app->due_date->format('Y-m-d') : 'N/A' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    @media print {
        .sidebar, nav, button, .print-hide {
            display: none !important;
        }
        body {
            background: white;
        }
        .container {
            margin: 0;
            padding: 0;
        }
    }
</style>
@endsection