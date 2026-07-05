@extends('layouts.app')

@section('title', 'Manage Creditors')

@section('content')

    <div class="bg-white rounded-lg shadow">

        <div class="p-6 border-b">
            <h1 class="text-2xl font-bold">Manage Creditors</h1>
            <p class="text-gray-600 mt-1">Assign debt officers to creditors</p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase">Phone</th>
                        <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase">Assigned Officer</th>
                        <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">

                    @forelse($creditors as $creditor)
                        <tr>

                            <td class="px-6 py-4">{{ $creditor->id }}</td>
                            <td class="px-6 py-4 font-medium">{{ $creditor->name }}</td>
                            <td class="px-6 py-4">{{ $creditor->email }}</td>
                            <td class="px-6 py-4">{{ $creditor->phone }}</td>

                            <td class="px-6 py-4">
                                @if($creditor->assignedOfficer)
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">
                                        {{ $creditor->assignedOfficer->name }}
                                    </span>
                                @else
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs">
                                        Not assigned
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <button onclick="openModal({{ $creditor->id }})" class="text-blue-600 hover:text-blue-800">
                                    Assign Officer
                                </button>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                No creditors found
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

    <!-- BACKDROP (FIXED CENTER SYSTEM) -->
    <div id="assignModal" class="hidden fixed inset-0 z-50">

        <!-- DARK BACKDROP -->
        <div class="absolute inset-0 bg-black bg-opacity-50"></div>

        <!-- CENTER WRAPPER -->
        <div class="relative w-full h-full flex items-center justify-center">

            <!-- CARD -->
            <div class="bg-white w-96 rounded-lg shadow-lg p-5 z-10">

                <h2 class="text-lg font-bold mb-4">Assign Officer</h2>

                <form method="POST" id="assignForm">
                    @csrf

                    <select name="officer_id" class="w-full border p-2 rounded" required>
                        <option value="">-- Select officer --</option>
                        @foreach($officers as $officer)
                            <option value="{{ $officer->id }}">
                                {{ $officer->name }}
                            </option>
                        @endforeach
                    </select>

                    <div class="flex justify-end gap-2 mt-4">

                        <button type="button" onclick="closeModal()" class="px-3 py-1 bg-gray-300 rounded">
                            Cancel
                        </button>

                        <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded">
                            Assign
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>

    <script>

        let currentId = null;

        function openModal(id) {
            currentId = id;
            document.getElementById('assignModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('assignModal').classList.add('hidden');
            currentId = null;
        }

        document.getElementById('assignForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const officerId = this.querySelector('select[name="officer_id"]').value;

            if (!officerId || !currentId) return;

            this.action = `/admin/creditors/${currentId}/assign/${officerId}`;
            this.submit();
        });

    </script>

@endsection