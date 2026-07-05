@extends('layouts.app')

@section('title', 'Debt Officers')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">Debt Officers</h1>
            <p class="text-gray-600 mt-1">Manage all debt officers in the system</p>
        </div>
        <a href="{{ route('admin.officers.create') }}" class="gradient-bg text-white px-4 py-2 rounded-lg hover:opacity-90">
            <i class="fas fa-plus mr-2"></i>Add Officer
        </a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Assigned Creditors</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($officers as $officer)
                <tr>
                    <td class="px-6 py-4 font-medium">{{ $officer->name }}</td>
                    <td class="px-6 py-4">{{ $officer->email }}</td>
                    <td class="px-6 py-4">{{ $officer->phone }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">
                            {{ $officer->assignedCreditors->count() }} creditors
                        </span>
                    </td>
                    <td class="px-6 py-4">{{ $officer->created_at->format('Y-m-d') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-user-shield text-4xl mb-2 block"></i>
                        No debt officers found
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection