@extends('layouts.app')

@section('title', 'Debtor Report - ' . $debtor->name)

@section('content')
<div class="space-y-6">
    <!-- Header with Print Button -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-start flex-wrap gap-4">
            <div>
                <h1 class="text-2xl font-bold">Debtor Report</h1>
                <p class="text-gray-600 mt-1">Detailed financial report for {{ $debtor->name }}</p>
            </div>
            <div class="flex space-x-3">
                <button onclick="window.print()" class="gradient-bg text-white px-4 py-2 rounded-lg hover:opacity-90">
                    <i class="fas fa-print mr-2"></i> Print Report
                </button>
                <a href="{{ route('officer.dashboard') }}" class="border px-4 py-2 rounded-lg hover:bg-gray-50">
                    <i class="fas fa-arrow-left mr-2"></i> Back
                </a>
            </div>
        </div>
    </div>

    <!-- Debtor Information Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-bold mb-4 flex items-center">
            <i class="fas fa-user-circle text-blue-500 mr-2"></i>
            Debtor Information
        </h2>
        <div class="grid md:grid-cols-2 gap-4">
            <div class="space-y-2">
                <div class="flex">
                    <span class="w-32 text-gray-500 font-medium">Full Name:</span>
                    <span class="text-gray-800">{{ $report['debtor_name'] }}</span>
                </div>
                <div class="flex">
                    <span class="w-32 text-gray-500 font-medium">Email:</span>
                    <span class="text-gray-800">{{ $report['debtor_email'] }}</span>
                </div>
                <div class="flex">
                    <span class="w-32 text-gray-500 font-medium">Phone:</span>
                    <span class="text-gray-800">{{ $report['debtor_phone'] }}</span>
                </div>
            </div>
            <div class="space-y-2">
                <div class="flex">
                    <span class="w-32 text-gray-500 font-medium">Address:</span>
                    <span class="text-gray-800">{{ $report['debtor_address'] ?? 'N/A' }}</span>
                </div>
                <div class="flex">
                    <span class="w-32 text-gray-500 font-medium">Member Since:</span>
                    <span class="text-gray-800">{{ $debtor->created_at->format('F d, Y') }}</span>
                </div>
                <div class="flex">
                    <span class="w-32 text-gray-500 font-medium">Total Loans:</span>
                    <span class="text-gray-800 font-bold">{{ $report['total_loans'] }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Financial Summary Cards - FIXED CALCULATIONS -->
    @php
        // Calculate totals from applications
        $totalBorrowed = 0;
        $totalRepaid = 0;
        foreach($report['applications'] as $app) {
            if (in_array($app->status, ['disbursed', 'active', 'completed'])) {
                $totalBorrowed += $app->requested_amount;
                $totalRepaid += $app->repayments->sum('amount_paid');
            }
        }
        $remainingBalance = $totalBorrowed - $totalRepaid;
        $repaymentRate = $totalBorrowed > 0 ? round(($totalRepaid / $totalBorrowed) * 100, 1) : 0;
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Borrowed</p>
                    <p class="text-2xl font-bold text-blue-600">TZS {{ number_format($totalBorrowed, 2) }}</p>
                </div>
                <i class="fas fa-hand-holding-usd text-3xl text-blue-500"></i>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Repaid</p>
                    <p class="text-2xl font-bold text-green-600">TZS {{ number_format($totalRepaid, 2) }}</p>
                </div>
                <i class="fas fa-check-circle text-3xl text-green-500"></i>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Remaining Balance</p>
                    <p class="text-2xl font-bold text-red-600">TZS {{ number_format($remainingBalance, 2) }}</p>
                </div>
                <i class="fas fa-exclamation-triangle text-3xl text-red-500"></i>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Repayment Rate</p>
                    <p class="text-2xl font-bold text-purple-600">{{ $repaymentRate }}%</p>
                </div>
                <i class="fas fa-chart-line text-3xl text-purple-500"></i>
            </div>
        </div>
    </div>

    <!-- Loan History Table -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h2 class="text-lg font-bold flex items-center">
                <i class="fas fa-history text-gray-500 mr-2"></i>
                Loan History
            </h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Loan ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Creditor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Repaid</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Balance</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($report['applications'] as $app)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm">#{{ $app->id }}</td>
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $app->loan->creditor->name }}</div>
                            <div class="text-xs text-gray-500">{{ $app->loan->creditor->email }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full {{ $app->loan->loan_type == 'money' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                {{ ucfirst($app->loan->loan_type) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">TZS {{ number_format($app->requested_amount, 2) }}</td>
                        <td class="px-6 py-4 text-sm text-green-600">TZS {{ number_format($app->repayments->sum('amount_paid'), 2) }}</td>
                        <td class="px-6 py-4 text-sm text-red-600 font-bold">TZS {{ number_format($app->requested_amount - $app->repayments->sum('amount_paid'), 2) }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full 
                                @if($app->status == 'disbursed') bg-green-100 text-green-800
                                @elseif($app->status == 'completed') bg-blue-100 text-blue-800
                                @elseif($app->status == 'pending') bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst($app->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            @if($app->due_date)
                                <span class="{{ $app->due_date < now() ? 'text-red-600 font-bold' : 'text-gray-600' }}">
                                    {{ $app->due_date->format('Y-m-d') }}
                                    @if($app->due_date < now() && $app->status == 'disbursed')
                                        <span class="block text-xs text-red-500">Overdue</span>
                                    @endif
                                </span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2 block"></i>
                            No loan applications found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Repayment Schedule (if there are active loans) -->
    @php
        $activeLoans = $report['applications']->filter(function($app) {
            return in_array($app->status, ['disbursed', 'active']) && ($app->requested_amount - $app->repayments->sum('amount_paid')) > 0;
        });
    @endphp

    @if($activeLoans->count() > 0)
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h2 class="text-lg font-bold flex items-center">
                <i class="fas fa-calendar-alt text-orange-500 mr-2"></i>
                Active Loans - Repayment Schedule
            </h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Loan ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Creditor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Paid</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Remaining</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Days Left</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($activeLoans as $app)
                    @php
                        $remaining = $app->requested_amount - $app->repayments->sum('amount_paid');
                        $daysLeft = $app->due_date ? now()->diffInDays($app->due_date, false) : null;
                    @endphp
                    <tr>
                        <td class="px-6 py-4 text-sm">#{{ $app->id }}</td>
                        <td class="px-6 py-4">{{ $app->loan->creditor->name }}</td>
                        <td class="px-6 py-4">TZS {{ number_format($app->requested_amount, 2) }}</td>
                        <td class="px-6 py-4 text-green-600">TZS {{ number_format($app->repayments->sum('amount_paid'), 2) }}</td>
                        <td class="px-6 py-4 text-red-600 font-bold">TZS {{ number_format($remaining, 2) }}</td>
                        <td class="px-6 py-4">
                            <span class="{{ $daysLeft < 0 ? 'text-red-600 font-bold' : ($daysLeft < 7 ? 'text-orange-600' : 'text-gray-600') }}">
                                {{ $app->due_date ? $app->due_date->format('Y-m-d') : 'N/A' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($daysLeft !== null)
                                @if($daysLeft < 0)
                                    <span class="text-red-600 font-bold">{{ abs($daysLeft) }} days overdue</span>
                                @elseif($daysLeft == 0)
                                    <span class="text-orange-600 font-bold">Due today</span>
                                @else
                                    <span class="text-green-600">{{ $daysLeft }} days left</span>
                                @endif
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>

<style>
    @media print {
        nav, .sidebar, .print-hide, button, .gradient-bg {
            display: none !important;
        }
        body {
            background: white;
            padding: 0;
            margin: 0;
        }
        .container, .max-w-7xl {
            margin: 0;
            padding: 0;
            max-width: 100%;
        }
        .shadow {
            box-shadow: none;
        }
        .bg-white {
            background: white;
        }
        .border {
            border: 1px solid #ddd;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        th {
            background-color: #f3f4f6;
        }
        @page {
            size: landscape;
            margin: 2cm;
        }
    }
</style>
@endsection