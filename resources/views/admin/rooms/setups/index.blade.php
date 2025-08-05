@extends('layouts.admin')

@section('content')
<div class="bg-gray-900 text-white min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col md:flex-row justify-between items-center mb-8">
            <h1 class="text-2xl font-bold mb-4 md:mb-0">Setup for Room: {{ $room->name }}</h1>
            <button type="button" onclick="toggleSetupForm()" class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Setup
            </button>
        </div>
        <div class="bg-gray-800 rounded-lg p-4 mb-6">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-gray-700 text-gray-200">
                    <tr>
                        <th class="px-4 py-3">Setup Type</th>
                        <th class="px-4 py-3">Capacity</th>
                        <th class="px-4 py-3">Notes</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700 text-gray-100">
                    @foreach ($setups as $setup)
                    <tr class="hover:bg-gray-700/30">
                        <td class="px-4 py-2 font-semibold">{{ $setup->setup_type }}</td>
                        <td class="px-4 py-2">{{ $setup->capacity }}</td>
                        <td class="px-4 py-2">{{ $setup->notes }}</td>
                        <td class="px-4 py-2 flex gap-2">
                            <form action="{{ route('rooms.setups.destroy', [$room->id, $setup->id]) }}" method="POST" onsubmit="return confirm('Delete this setup?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 px-3 py-1 rounded text-xs">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <!-- Modal Add Setup -->
        <div id="setupFormModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden z-50">
            <div class="bg-gray-800 rounded-lg p-6 w-full max-w-md relative">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold">Add Setup</h2>
                    <button type="button" onclick="toggleSetupForm()" class="text-gray-400 hover:text-white absolute right-4 top-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form action="{{ route('rooms.setups.store', $room->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="setup_type" class="block text-sm font-medium mb-1">Setup Type</label>
                        <input id="setup_type" type="text" name="setup_type" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" required placeholder="e.g. Classroom, Theater, U-Shape">
                    </div>
                    <div>
                        <label for="capacity" class="block text-sm font-medium mb-1">Capacity</label>
                        <input id="capacity" type="number" name="capacity" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label for="notes" class="block text-sm font-medium mb-1">Notes</label>
                        <textarea id="notes" name="notes" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" rows="2"></textarea>
                    </div>
                    <div class="flex justify-end space-x-2 mt-4">
                        <button type="button" onclick="toggleSetupForm()" class="px-4 py-2 bg-gray-600 rounded">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 rounded text-white">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function toggleSetupForm() {
        const modal = document.getElementById('setupFormModal');
        modal.classList.toggle('hidden');
        if (!modal.classList.contains('hidden')) {
            modal.querySelector('form').reset();
        }
    }
</script>
@endsection
