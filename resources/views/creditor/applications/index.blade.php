@extends('layouts.app')

@section('title', 'Loan Applications')

@section('content')
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h1 class="text-2xl font-bold">Loan Applications</h1>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Debtor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Loan Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Purpose</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($applications as $app)
                        <tr>
                            <td class="px-6 py-4">{{ $app->debtor->name }}</td>
                            <td class="px-6 py-4">{{ ucfirst($app->loan->loan_type) }}</td>
                            <td class="px-6 py-4">TZS {{ number_format($app->requested_amount, 2) }}</td>
                            <td class="px-6 py-4">{{ Str::limit($app->purpose, 50) }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs rounded-full 
                                            @if($app->status == 'pending') bg-yellow-100 text-yellow-800
                                            @elseif($app->status == 'approved') bg-blue-100 text-blue-800
                                            @elseif($app->status == 'disbursed') bg-green-100 text-green-800
                                            @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($app->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($app->status == 'pending')
                                    <form method="POST" action="{{ route('creditor.applications.update', $app->id) }}"
                                        class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" class="text-green-600 hover:text-green-800 mr-2">Approve</button>
                                    </form>
                                    <form method="POST" action="{{ route('creditor.applications.update', $app->id) }}"
                                        class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="text-red-600 hover:text-red-800">Reject</button>
                                    </form>
                                @else
                                    <span class="text-gray-400">No actions</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">No applications received</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection