@extends('layouts.app')

@section('title', 'Debt Officers')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">Debt Officers</h1>
            <p class="text-gray-600 mt-1">Manage all debt officers in the system</p>
        </div>
        <a href="{{ route('admin.officers.create') }}" class="gradient-bg text-white px-4 py-2 rounded-lg hover:opacity-90 transition">
            <i class="fas fa-plus mr-2"></i>Add Officer
        </a>
    </div>
    
    @if(session('success'))
        <div class="mx-6 mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="mx-6 mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
            {{ session('error') }}
        </div>
    @endif
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assigned Creditors</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created At</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($officers as $officer)
                <tr>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $officer->id }}</td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900">{{ $officer->name }}</div>
             
                    </td>
                    <td class="px-6 py-4 text-sm">{{ $officer->email }}</td>
                    <td class="px-6 py-4 text-sm">{{ $officer->phone }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">
                            {{ $officer->assignedCreditors->count() }} creditors
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm">{{ $officer->created_at->format('Y-m-d') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-user-shield text-4xl mb-2 block"></i>
                        No debt officers found
                        <div class="mt-2">
                            <a href="{{ route('admin.officers.create') }}" class="text-blue-600 hover:text-blue-800">
                                Click here to create your first officer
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