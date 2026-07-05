@extends('layouts.app')

@section('title', 'System Reports')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold mb-4">System Reports & Analytics</h1>
        <p class="text-gray-600">Comprehensive overview of the debt management system</p>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-gray-500 text-sm">Total Creditors</h3>
                <i class="fas fa-hand-holding-usd text-2xl text-blue-500"></i>
            </div>
            <p class="text-3xl font-bold">{{ $reportData['total_creditors'] ?? 0 }}</p>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-gray-500 text-sm">Total Debtors</h3>
                <i class="fas fa-users text-2xl text-green-500"></i>
            </div>
            <p class="text-3xl font-bold">{{ $reportData['total_debtors'] ?? 0 }}</p>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-gray-500 text-sm">Total Disbursed</h3>
                <i class="fas fa-money-bill-wave text-2xl text-purple-500"></i>
            </div>
            <p class="text-3xl font-bold">TZS {{ number_format($reportData['total_amount_disbursed'] ?? 0, 0) }}</p>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-gray-500 text-sm">Recovery Rate</h3>
                <i class="fas fa-chart-line text-2xl text-yellow-500"></i>
            </div>
            <p class="text-3xl font-bold">{{ 100 - ($reportData['default_rate'] ?? 0) }}%</p>
        </div>
    </div>

    <!-- Loan Status Breakdown -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold mb-4">Loan Applications by Status</h3>
            <div class="space-y-3">
                @foreach($reportData['loans_by_status'] ?? [] as $status => $count)
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span>{{ ucfirst($status) }}</span>
                        <span>{{ $count }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="h-2 rounded-full bg-gradient-to-r from-purple-500 to-pink-500" 
                             style="width: {{ ($count / max(array_sum($reportData['loans_by_status']->toArray()), 1)) * 100 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold mb-4">Repayment Performance</h3>
            <div class="space-y-3">
                @foreach($reportData['repayment_performance'] ?? [] as $status => $count)
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span>{{ ucfirst($status) }}</span>
                        <span>{{ $count }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="h-2 rounded-full bg-gradient-to-r from-green-500 to-teal-500" 
                             style="width: {{ ($count / max(array_sum($reportData['repayment_performance']->toArray()), 1)) * 100 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Financial Summary -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-bold mb-4">Financial Summary</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
            <div>
                <p class="text-gray-500 text-sm">Total Loans Disbursed</p>
                <p class="text-2xl font-bold">{{ $reportData['total_loans_disbursed'] ?? 0 }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Total Amount Disbursed</p>
                <p class="text-2xl font-bold text-green-600">TZS {{ number_format($reportData['total_amount_disbursed'] ?? 0, 0) }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Total Repaid</p>
                <p class="text-2xl font-bold text-blue-600">TZS {{ number_format($reportData['total_repaid'] ?? 0, 0) }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Outstanding Balance</p>
                <p class="text-2xl font-bold text-red-600">TZS {{ number_format($reportData['outstanding_balance'] ?? 0, 0) }}</p>
            </div>
        </div>
    </div>
</div>
@endsection