@extends('layouts.app')

@section('title', 'My Applications')

@section('content')
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h1 class="text-2xl font-bold">My Loan Applications</h1>
            <p class="text-gray-600 mt-1">Track the status of your loan applications</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Creditor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Loan Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Applied On</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($applications as $app)
                        <tr>
                            <td class="px-6 py-4 text-sm">#{{ $app->id }}</td>
                            <td class="px-6 py-4">{{ $app->loan->creditor->name }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2 py-1 text-xs rounded-full {{ $app->loan->loan_type == 'money' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                    {{ ucfirst($app->loan->loan_type) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">TZS {{ number_format($app->requested_amount, 2) }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs rounded-full 
                                            @if($app->status == 'pending') bg-yellow-100 text-yellow-800
                                            @elseif($app->status == 'approved') bg-blue-100 text-blue-800
                                            @elseif($app->status == 'disbursed') bg-green-100 text-green-800
                                            @elseif($app->status == 'completed') bg-purple-100 text-purple-800
                                            @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($app->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">{{ $app->created_at->format('Y-m-d') }}</td>
                            <td class="px-6 py-4">
                                @if($app->due_date)
                                    <span class="{{ $app->due_date < now() ? 'text-red-600' : 'text-gray-600' }}">
                                        {{ $app->due_date->format('Y-m-d') }}
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <!-- Link to repayment history for this application -->
                                @if(in_array($app->status, ['disbursed', 'completed']))
                                    <a href="{{ route('debtor.repayments.history', $app) }}"
                                        class="text-blue-600 hover:text-blue-800 text-sm">
                                        View Repayments
                                    </a>
                                @else
                                    <span class="text-gray-400 text-sm">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                <i class="fas fa-file-alt text-4xl mb-2 block"></i>
                                No applications found
                                <div class="mt-2">
                                    <a href="{{ route('debtor.loans.browse') }}" class="text-blue-600 hover:text-blue-800">
                                        Browse loans to apply →
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection