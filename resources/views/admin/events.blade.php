@extends('layouts.admin')

@section('content')
<div class="bg-gray-900 text-white min-h-screen pl-72">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-8">
            <h1 class="text-3xl font-bold mb-4 md:mb-0">Event Management</h1>
            <button type="button" onclick="toggleEventForm()" class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add New Event
            </button>
</div>

        <!-- Search and Sort Section -->
        <div class="bg-gray-800 rounded-lg p-4 mb-6">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <form method="GET" action="{{ route('admin.events') }}" class="w-full md:w-auto">
                    <div class="relative">
                        <input type="text" name="search" placeholder="Search events..." value="{{ request('search') }}"
                            class="bg-gray-700 text-white p-2 pl-10 rounded-lg w-full md:w-64 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </form>

                <form method="GET" action="{{ route('admin.events') }}" class="w-full md:w-auto">
                    <select name="sort" onchange="this.form.submit()" class="bg-gray-700 text-white p-2 rounded-lg w-full md:w-auto focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">Sort by</option>
                        <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>Name A-Z</option>
                        <option value="name_desc" {{ request('sort') === 'name_desc' ? 'selected' : '' }}>Name Z-A</option>
                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- Modal Add Event -->
        <div id="eventFormModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden z-50">
            <div class="bg-gray-800 rounded-lg p-6 w-full max-w-lg relative">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold">Add New Event</h2>
                    <button type="button" onclick="toggleEventForm()" class="text-gray-400 hover:text-white absolute right-4 top-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="event_name" class="block text-sm font-medium mb-1">Event Name</label>
                            <input id="event_name" type="text" name="name" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                        </div>
                        <div>
                            <label for="event_price" class="block text-sm font-medium mb-1">Price</label>
                            <div class="relative">
                                <span class="absolute left-3 top-2 text-gray-400">Rp</span>
                                <input id="event_price" type="number" name="price" class="w-full bg-gray-700 text-white rounded-lg p-2 pl-10 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                            </div>
                        </div>
                        <div>
                            <label for="event_duration" class="block text-sm font-medium mb-1">Duration</label>
                            <input id="event_duration" type="text" name="duration" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="e.g., 4 hours">
                        </div>
                        <div>
                            <label for="event_inclusions" class="block text-sm font-medium mb-1">Inclusions <span class='text-xs'>(one per line)</span></label>
                            <textarea id="event_inclusions" name="inclusions" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" rows="2"></textarea>
                        </div>
                    </div>
                    <div>
                        <label for="event_addons" class="block text-sm font-medium mb-1">Add-ons <span class='text-xs'>(one per line)</span></label>
                        <textarea id="event_addons" name="addons" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" rows="2"></textarea>
                    </div>
                    <div>
                        <label for="event_description" class="block text-sm font-medium mb-1">Description</label>
                        <textarea id="event_description" name="description" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" rows="3"></textarea>
                    </div>
                    <div>
                        <label for="event_terms" class="block text-sm font-medium mb-1">Terms and Conditions</label>
                        <textarea id="event_terms" name="terms" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" rows="3"></textarea>
                    </div>
                    <div>
                        <label for="event_image" class="block text-sm font-medium mb-1">Image</label>
                        <input id="event_image" type="file" name="image" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" accept="image/*">
                    </div>
                    <div class="flex justify-end space-x-2 mt-4">
                        <button type="button" onclick="toggleEventForm()" class="px-4 py-2 bg-gray-600 rounded">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 rounded text-white">Save</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Event Modal -->
        <div id="editEventModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden z-50">
            <div class="bg-gray-800 rounded-lg p-6 w-full max-w-lg relative">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold">Edit Event</h2>
                    <button type="button" onclick="toggleEditEventModal()" class="text-gray-400 hover:text-white absolute right-4 top-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form id="editEventForm" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_method" value="PUT">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="edit_event_name" class="block text-sm font-medium mb-1">Event Name</label>
                            <input id="edit_event_name" type="text" name="name" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                        </div>
                        <div>
                            <label for="edit_event_price" class="block text-sm font-medium mb-1">Price</label>
                            <div class="relative">
                                <span class="absolute left-3 top-2 text-gray-400">Rp</span>
                                <input id="edit_event_price" type="number" name="price" class="w-full bg-gray-700 text-white rounded-lg p-2 pl-10 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                            </div>
                        </div>
                         <div>
                            <label for="edit_event_duration" class="block text-sm font-medium mb-1">Duration</label>
                            <input id="edit_event_duration" type="text" name="duration" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="e.g., 4 hours">
                        </div>
                        <div>
                            <label for="edit_event_inclusions" class="block text-sm font-medium mb-1">Inclusions <span class='text-xs'>(one per line)</span></label>
                            <textarea id="edit_event_inclusions" name="inclusions" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" rows="2"></textarea>
                        </div>
                    </div>
                    <div>
                        <label for="edit_event_addons" class="block text-sm font-medium mb-1">Add-ons <span class='text-xs'>(one per line)</span></label>
                        <textarea id="edit_event_addons" name="addons" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" rows="2"></textarea>
                    </div>
                    <div>
                        <label for="edit_event_description" class="block text-sm font-medium mb-1">Description</label>
                        <textarea id="edit_event_description" name="description" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" rows="3"></textarea>
                    </div>
                    <div>
                        <label for="edit_event_terms" class="block text-sm font-medium mb-1">Terms and Conditions</label>
                        <textarea id="edit_event_terms" name="terms" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" rows="3"></textarea>
                    </div>
                    <div>
                        <label for="edit_event_image" class="block text-sm font-medium mb-1">Image</label>
                        <input id="edit_event_image" type="file" name="image" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" accept="image/*">
                        <div id="edit_event_current_image" class="mt-2"></div>
        </div>
                    <div class="flex justify-end space-x-2 mt-4">
                        <button type="button" onclick="toggleEditEventModal()" class="px-4 py-2 bg-gray-600 rounded">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 rounded text-white">Update</button>
        </div>
    </form>
            </div>
</div>

        <!-- Events Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse ($events as $event)
                <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition-transform duration-300 transform hover:-translate-y-1">
                    <div class="relative aspect-[4/3] bg-gray-900">
                    @if ($event->image)
                            <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->name }}"
                                class="object-contain w-full h-auto bg-white">
                    @else
                            <div class="w-full h-full bg-gray-700 flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                    @endif
                        <div class="absolute top-2 right-2">
                            <span class="bg-blue-600 text-white text-xs px-2 py-1 rounded-full">
                                {{ $event->reservations_count }} reservations
                            </span>
                        </div>
                </div>
                <div class="p-4">
                        <h2 class="font-bold text-lg mb-2">{{ $event->name }}</h2>
                        <p class="text-blue-400 font-semibold mb-2">Rp {{ number_format($event->price, 0, ',', '.') }}</p>
                        <p class="text-gray-400 text-sm mb-4 line-clamp-2">{{ $event->description }}</p>
                        <div class="flex justify-between items-center">
                            <button type="button"
                                class="text-blue-400 hover:text-blue-300 transition duration-200 edit-event-btn"
                                data-id="{{ $event->id }}"
                                data-name="{{ $event->name }}"
                                data-price="{{ $event->price }}"
                                data-description="{{ $event->description }}"
                                data-image="{{ $event->image }}"
                                data-inclusions="{{ $event->inclusions }}"
                                data-addons="{{ $event->addons }}"
                                data-terms="{{ $event->terms }}"
                                data-duration="{{ $event->duration }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this event?')">
                            @csrf
                            @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-300 transition duration-200">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                        </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <svg class="w-16 h-16 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-400">No events found</h3>
                    <p class="text-gray-500 mt-2">Get started by adding your first event!</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($events->hasPages())
            <div class="mt-8">
                {{ $events->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    function toggleEventForm() {
        const modal = document.getElementById('eventFormModal');
        modal.classList.toggle('hidden');
        if (!modal.classList.contains('hidden')) {
            modal.querySelector('form').reset();
        }
    }

    function toggleEditEventModal() {
        const modal = document.getElementById('editEventModal');
        modal.classList.toggle('hidden');
        if (!modal.classList.contains('hidden')) {
            document.getElementById('editEventForm').reset();
            document.getElementById('edit_event_current_image').innerHTML = '';
        }
    }

    // Attach event listeners to all edit buttons
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.edit-event-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var id = btn.getAttribute('data-id');
                var name = btn.getAttribute('data-name');
                var price = btn.getAttribute('data-price');
                var description = btn.getAttribute('data-description');
                var image = btn.getAttribute('data-image');
                var capacity = btn.getAttribute('data-capacity') || '';
                var inclusions = btn.getAttribute('data-inclusions') || '';
                var addons = btn.getAttribute('data-addons') || '';
                var terms = btn.getAttribute('data-terms') || '';
                var duration = btn.getAttribute('data-duration') || '';
                openEditEventModal(id, name, price, description, image, capacity, inclusions, addons, terms, duration);
            });
        });
    });

    function openEditEventModal(id, name, price, description, image, capacity = '', inclusions = '', addons = '', terms = '', duration = '') {
        toggleEditEventModal();
        document.getElementById('edit_event_name').value = name;
        document.getElementById('edit_event_price').value = price;
        document.getElementById('edit_event_description').value = description;
        document.getElementById('edit_event_inclusions').value = inclusions;
        document.getElementById('edit_event_addons').value = addons;
        document.getElementById('edit_event_terms').value = terms;
        document.getElementById('edit_event_duration').value = duration;
        document.getElementById('editEventForm').action = '/admin/events/' + id;
        var imageDiv = document.getElementById('edit_event_current_image');
        if (image) {
            imageDiv.innerHTML = '<img src="/storage/' + image + '" alt="Current Image" class="h-24 rounded"><p class="text-xs text-gray-400 mt-1">Current image</p>';
        } else {
            imageDiv.innerHTML = '';
        }
    }

    // Add loading state to forms
    document.querySelectorAll('#eventFormModal form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            var submitButton = form.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Processing...';
            }
        });
    });
</script>
@endsection
