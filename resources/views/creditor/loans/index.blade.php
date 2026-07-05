@extends('layouts.app')

@section('title', 'My Loans')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b flex justify-between items-center">
        <h1 class="text-2xl font-bold">My Loans</h1>
        <a href="{{ route('creditor.loans.create') }}" class="gradient-bg text-white px-4 py-2 rounded-lg">
            <i class="fas fa-plus mr-2"></i>Create Loan
        </a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Details</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Interest</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Period</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Applications</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($loans as $loan)
                <tr>
                    <td class="px-6 py-4">
                        @if($loan->loan_type == 'money')
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">Money</span>
                        @else
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">Goods</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if($loan->loan_type == 'money')
                            TZS {{ number_format($loan->min_amount, 0) }} - {{ number_format($loan->max_amount, 0) }}
                        @else
                            <div>
                                <strong>{{ $loan->goods_name }}</strong>
                                <br>
                                <small>TZS {{ number_format($loan->goods_price, 0) }}</small>
                            </div>
                        @endif
                    </td>
                    <td class="px-6 py-4">{{ $loan->interest_rate }}%</td>
                    <td class="px-6 py-4">{{ $loan->repayment_period_days }} days</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">{{ ucfirst($loan->status) }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-bold">{{ $loan->applications->count() }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">No loans created yet</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection