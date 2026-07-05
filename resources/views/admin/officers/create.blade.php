@extends('layouts.app')

@section('title', 'Create Debt Officer')

@section('content')
<div class="bg-white rounded-lg shadow max-w-2xl mx-auto">
    <div class="p-6 border-b">
        <h1 class="text-2xl font-bold">Create New Debt Officer</h1>
        <p class="text-gray-600 mt-1">Add a new debt officer to the system</p>
    </div>
    
    @if($errors->any())
        <div class="mx-6 mt-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form method="POST" action="{{ route('admin.officers.store') }}" class="p-6">
        @csrf
        
        <div class="space-y-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2">Full Name *</label>
                <input type="text" name="name" required value="{{ old('name') }}"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-purple-500 @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-gray-700 font-bold mb-2">Email Address *</label>
                <input type="email" name="email" required value="{{ old('email') }}"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-purple-500 @error('email') border-red-500 @enderror">
                <p class="text-xs text-gray-500 mt-1">Default password will be: <strong>password123</strong></p>
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-gray-700 font-bold mb-2">Phone Number *</label>
                <input type="text" name="phone" required value="{{ old('phone') }}"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-purple-500 @error('phone') border-red-500 @enderror">
                @error('phone')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-gray-700 font-bold mb-2">Address (Optional)</label>
                <textarea name="address" rows="3" 
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-purple-500">{{ old('address') }}</textarea>
            </div>
        </div>
        
        <div class="flex justify-end space-x-2 mt-6 pt-4 border-t">
            <a href="{{ route('admin.officers') }}" class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition">
                Cancel
            </a>
            <button type="submit" class="px-4 py-2 gradient-bg text-white rounded-lg hover:opacity-90 transition">
                <i class="fas fa-save mr-2"></i>Create Officer
            </button>
        </div>
    </form>
</div>
@endsection