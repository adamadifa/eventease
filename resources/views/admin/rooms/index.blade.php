@extends('layouts.admin')

@section('content')
<div class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 min-h-screen py-12 pl-72">
    <!-- Toast Notifications Container -->
    <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-center mb-8">
            <h1 class="text-3xl font-bold mb-4 md:mb-0 text-white drop-shadow">Venue Management</h1>
            <button type="button" onclick="toggleRoomForm()" class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl shadow-lg font-semibold transition duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add New Venue
            </button>
        </div>
        
        <!-- Success/Error Messages from Session -->
        @if(session('success'))
            <div id="session-success" class="mb-6 bg-green-500/90 border border-green-400 text-white px-4 py-3 rounded-lg shadow-lg animate-fadeIn">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            </div>
        @endif
        
        @if(session('error'))
            <div id="session-error" class="mb-6 bg-red-500/90 border border-red-400 text-white px-4 py-3 rounded-lg shadow-lg animate-fadeIn">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            </div>
        @endif
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 xl:grid-cols-2 gap-8">
            @foreach ($rooms as $room)
            <div class="bg-gray-800 rounded-2xl overflow-hidden shadow-2xl hover:shadow-blue-700/30 transition duration-200 flex flex-col">
                <div class="relative h-64 cursor-pointer group" onclick="showImageModal('{{ $room->images->first() ? asset('storage/' . $room->images->first()->image_path) : '' }}')">
                    @if ($room->images->first())
                        <img src="{{ asset('storage/' . $room->images->first()->image_path) }}" alt="{{ $room->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <div class="w-full h-full bg-gray-700 flex items-center justify-center">
                            <svg class="w-16 h-16 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a4 4 0 004 4h10a4 4 0 004-4V7a4 4 0 00-4-4H7a4 4 0 00-4 4z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.5 14.5l2.5-3 3.5 4.5" />
                            </svg>
                        </div>
                    @endif
                    <div class="absolute top-3 right-3">
                        <span class="bg-blue-600 text-white text-xs px-3 py-1 rounded-full shadow">Capacity: {{ $room->capacity }}</span>
                    </div>
                </div>
                <div class="p-6 flex-1 flex flex-col">
                    <h2 class="font-bold text-2xl mb-2 text-white">{{ $room->name }}</h2>
                    <p class="text-gray-300 text-base mb-3 line-clamp-3">{{ $room->description }}</p>
                    <div class="flex items-center gap-3 mb-4">
                        @if($room->is_available)
                            <span class="bg-green-500/90 text-xs px-3 py-1 rounded-full font-bold shadow">Available</span>
                        @else
                            <span class="bg-red-600/90 text-xs px-3 py-1 rounded-full font-bold shadow">Unavailable</span>
                        @endif
                    </div>
                    <div class="flex justify-end mt-auto gap-2">
                        <button type="button"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow transition flex items-center gap-1 edit-venue-btn"
                            data-id="{{ $room->id }}"
                            data-name="{{ $room->name }}"
                            data-capacity="{{ $room->capacity }}"
                            data-description="{{ $room->description }}"
                            data-image="{{ $room->image }}"
                            data-is_available="{{ $room->is_available }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit
                        </button>
                        <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST" class="delete-venue-form" data-venue-name="{{ $room->name }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow transition flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <!-- Image Preview Modal -->
        <div id="imagePreviewModal" class="fixed inset-0 bg-black/80 flex items-center justify-center z-50 hidden transition-all duration-300">
            <div class="relative animate-fadeIn">
                <img id="modalImage" src="#" alt="Preview" class="max-w-[90vw] max-h-[80vh] rounded-2xl shadow-2xl border-4 border-white/30">
                <button onclick="closeImageModal()" class="absolute -top-5 -right-5 bg-gray-900 bg-opacity-80 hover:bg-opacity-100 text-white rounded-full p-2 shadow-lg border-2 border-white/20">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
        <!-- Modal Add Room -->
        <div id="roomFormModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden z-50">
            <div class="bg-gray-800 rounded-lg p-6 w-full max-w-lg relative">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold">Add New Venue</h2>
                    <button type="button" onclick="toggleRoomForm()" class="text-gray-400 hover:text-white absolute right-4 top-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form id="addVenueForm" action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label for="room_name" class="block text-sm font-medium mb-1">Venue Name</label>
                        <input id="room_name" type="text" name="name" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                    </div>
                    <div>
                        <label for="room_capacity" class="block text-sm font-medium mb-1">Capacity</label>
                        <input id="room_capacity" type="number" name="capacity" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                    </div>
                    <div>
                        <label for="room_description" class="block text-sm font-medium mb-1">Description</label>
                        <textarea id="room_description" name="description" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" rows="6"></textarea>
                    </div>
                    <div>
                        <label for="room_images" class="block text-sm font-medium mb-1">Images</label>
                        <input id="room_images" type="file" name="images[]" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" accept="image/*" multiple>
                    </div>
                    <div class="flex items-center mb-4">
                        <input id="is_available" type="checkbox" name="is_available" value="1" class="mr-2" checked>
                        <label for="is_available" class="text-sm">Available</label>
                    </div>
                    <div class="flex justify-end space-x-2 mt-4">
                        <button type="button" onclick="toggleRoomForm()" class="px-4 py-2 bg-gray-600 rounded">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 rounded text-white">Save</button>
                    </div>
                </form>
            </div>
        </div>
        <!-- Modal Edit Venue -->
        <div id="editVenueModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden z-50" onclick="if(event.target === this) toggleEditVenueModal()">
            <div class="bg-gray-800 rounded-lg p-6 w-full max-w-lg relative" onclick="event.stopPropagation()">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold">Edit Venue</h2>
                    <button type="button" onclick="toggleEditVenueModal()" class="text-gray-400 hover:text-white absolute right-4 top-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form id="editVenueForm" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_method" value="PUT">
                    <div>
                        <label for="edit_venue_name" class="block text-sm font-medium mb-1">Venue Name</label>
                        <input id="edit_venue_name" type="text" name="name" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                    </div>
                    <div>
                        <label for="edit_venue_capacity" class="block text-sm font-medium mb-1">Capacity</label>
                        <input id="edit_venue_capacity" type="number" name="capacity" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                    </div>
                    <div>
                        <label for="edit_venue_description" class="block text-sm font-medium mb-1">Description</label>
                        <textarea id="edit_venue_description" name="description" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" rows="6"></textarea>
                    </div>
                    <div>
                        <label for="edit_venue_images" class="block text-sm font-medium mb-1">Images</label>
                        <input id="edit_venue_images" type="file" name="images[]" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" accept="image/*" multiple>
                        <div id="edit_venue_current_images" class="mt-2 flex flex-wrap gap-2"></div>
                        <input type="hidden" name="delete_images" id="delete_images_input" value="">
                    </div>
                    <div class="flex items-center mb-4">
                        <input id="edit_venue_is_available" type="checkbox" name="is_available" value="1" class="mr-2">
                        <label for="edit_venue_is_available" class="text-sm">Available</label>
                    </div>
                    <div class="flex justify-end space-x-2 mt-4">
                        <button type="button" onclick="toggleEditVenueModal()" class="px-4 py-2 bg-gray-600 rounded">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 rounded text-white">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('room_description', { removeButtons: 'PasteFromWord' });
    CKEDITOR.replace('edit_venue_description', { removeButtons: 'PasteFromWord' });
    
    // Toast Notification System
    function showToast(message, type = 'success', duration = 5000) {
        const toastContainer = document.getElementById('toast-container');
        const toast = document.createElement('div');
        
        const bgColor = type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : type === 'warning' ? 'bg-yellow-500' : 'bg-blue-500';
        const icon = type === 'success' ? 
            '<svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>' :
            type === 'error' ? 
            '<svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>' :
            '<svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>';
        
        toast.className = `${bgColor} text-white px-6 py-4 rounded-lg shadow-lg border-l-4 border-white/30 transform translate-x-full transition-all duration-300 ease-out`;
        toast.innerHTML = `
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    ${icon}
                    <span class="font-medium">${message}</span>
                </div>
                <button onclick="this.parentElement.parentElement.parentElement.remove()" class="ml-4 text-white/70 hover:text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        `;
        
        toastContainer.appendChild(toast);
        
        // Animate in
        setTimeout(() => {
            toast.classList.remove('translate-x-full');
        }, 100);
        
        // Auto remove
        setTimeout(() => {
            toast.classList.add('translate-x-full');
            setTimeout(() => {
                if (toast.parentElement) {
                    toast.remove();
                }
            }, 300);
        }, duration);
    }
    
    // Auto-hide session messages
    document.addEventListener('DOMContentLoaded', function() {
        const sessionSuccess = document.getElementById('session-success');
        const sessionError = document.getElementById('session-error');
        
        // Show toast for session messages
        if (sessionSuccess) {
            showToast(sessionSuccess.querySelector('span').textContent, 'success');
            setTimeout(() => {
                sessionSuccess.style.opacity = '0';
                setTimeout(() => sessionSuccess.remove(), 300);
            }, 3000);
        }
        
        if (sessionError) {
            showToast(sessionError.querySelector('span').textContent, 'error');
            setTimeout(() => {
                sessionError.style.opacity = '0';
                setTimeout(() => sessionError.remove(), 300);
            }, 5000);
        }
        
        // Show validation errors as toasts
        const errorElements = document.querySelectorAll('.text-red-500, .text-red-600');
        errorElements.forEach(function(error) {
            if (error.textContent.trim()) {
                showToast(error.textContent.trim(), 'error');
            }
        });
    });
    
    function toggleRoomForm() {
        const modal = document.getElementById('roomFormModal');
        modal.classList.toggle('hidden');
        if (!modal.classList.contains('hidden')) {
            modal.querySelector('form').reset();
        }
    }
    
    // Image preview modal logic
    function showImageModal(src) {
        const modal = document.getElementById('imagePreviewModal');
        const img = document.getElementById('modalImage');
        img.src = src;
        modal.classList.remove('hidden');
        setTimeout(() => { modal.classList.add('opacity-100'); }, 10);
    }
    
    function closeImageModal() {
        const modal = document.getElementById('imagePreviewModal');
        modal.classList.add('hidden');
        modal.classList.remove('opacity-100');
        document.getElementById('modalImage').src = '#';
    }
    
    // Close modal if click outside image
    document.addEventListener('mousedown', function(e) {
        const modal = document.getElementById('imagePreviewModal');
        const img = document.getElementById('modalImage');
        if (!modal.classList.contains('hidden') && !img.contains(e.target) && !e.target.closest('button[onclick="closeImageModal()"]')) {
            closeImageModal();
        }
    });
    
    function toggleEditVenueModal() {
        const modal = document.getElementById('editVenueModal');
        modal.classList.toggle('hidden');
        if (!modal.classList.contains('hidden')) {
            document.getElementById('editVenueForm').reset();
            document.getElementById('edit_venue_current_images').innerHTML = '';
            document.getElementById('delete_images_input').value = '';
        }
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        // Add venue form handling
        document.getElementById('addVenueForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate form
            const name = document.getElementById('room_name').value.trim();
            const capacity = document.getElementById('room_capacity').value;
            
            if (!name) {
                showToast('Please enter a venue name', 'error');
                return;
            }
            
            if (!capacity || capacity <= 0) {
                showToast('Please enter a valid capacity', 'error');
                return;
            }
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Creating...';
            submitBtn.disabled = true;
            
            // Submit form
            this.submit();
        });
        
        // Show success message when form is successfully submitted
        if (window.location.search.includes('success')) {
            const urlParams = new URLSearchParams(window.location.search);
            const successMessage = urlParams.get('success');
            if (successMessage) {
                showToast(decodeURIComponent(successMessage), 'success');
            }
        }
        
        // Show error message when form has errors
        if (window.location.search.includes('error')) {
            const urlParams = new URLSearchParams(window.location.search);
            const errorMessage = urlParams.get('error');
            if (errorMessage) {
                showToast(decodeURIComponent(errorMessage), 'error');
            }
        }
        
        // Edit venue form handling
        document.querySelectorAll('.edit-venue-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var id = btn.getAttribute('data-id');
                toggleEditVenueModal();
                
                // Set form action terlebih dahulu
                var form = document.getElementById('editVenueForm');
                form.action = '/admin/rooms/' + id;
                console.log('Form action set to:', form.action);
                
                // Ambil data venue terbaru via AJAX
                fetch('/admin/rooms/' + id + '/json')
                    .then(res => res.json())
                    .then(data => {
                        document.getElementById('edit_venue_name').value = data.name;
                        document.getElementById('edit_venue_capacity').value = data.capacity;
                        console.log('Set name:', data.name);
                        console.log('Set capacity:', data.capacity);
                        
                        // Set CKEditor data dengan delay untuk memastikan instance sudah siap
                        setTimeout(function() {
                            if (window.CKEDITOR && CKEDITOR.instances['edit_venue_description']) {
                                CKEDITOR.instances['edit_venue_description'].setData(data.description || '');
                                console.log('CKEditor data set:', data.description);
                            } else {
                                document.getElementById('edit_venue_description').value = data.description || '';
                                console.log('Textarea data set:', data.description);
                            }
                        }, 300);
                        
                        document.getElementById('edit_venue_is_available').checked = !!data.is_available;
                    });
                
                // Ambil gambar lama via AJAX
                fetch('/admin/rooms/' + id + '/images')
                    .then(res => res.json())
                    .then(data => {
                        var imageDiv = document.getElementById('edit_venue_current_images');
                        imageDiv.innerHTML = '';
                        if (Array.isArray(data.images)) {
                            data.images.forEach(function(img) {
                                var wrapper = document.createElement('div');
                                wrapper.className = 'relative group';
                                wrapper.innerHTML = `
                                    <img src="/storage/${img.image_path}" class="h-20 w-20 object-cover rounded border" />
                                    <button type="button" class="absolute top-0 right-0 bg-red-600 text-white rounded-full p-1 text-xs group-hover:scale-110 transition" data-img-id="${img.id}">&times;</button>
                                `;
                                imageDiv.appendChild(wrapper);
                            });
                        }
                        
                        // Reset delete_images
                        document.getElementById('delete_images_input').value = '';
                        
                        // Add event listener to all X buttons
                        imageDiv.querySelectorAll('button[data-img-id]').forEach(function(btn) {
                            btn.addEventListener('click', function() {
                                var imgId = btn.getAttribute('data-img-id');
                                // Tambahkan ke input hidden
                                var input = document.getElementById('delete_images_input');
                                var ids = input.value ? input.value.split(',') : [];
                                if (!ids.includes(imgId)) ids.push(imgId);
                                input.value = ids.join(',');
                                // Hapus dari preview
                                btn.parentElement.remove();
                            });
                        });
                    });
            });
        });
        
        // Handle edit form submission
        document.getElementById('editVenueForm').addEventListener('submit', function(e) {
            console.log('Form submit event triggered');
            
            // Validate form
            const name = document.getElementById('edit_venue_name').value.trim();
            const capacity = document.getElementById('edit_venue_capacity').value;
            
            if (!name) {
                showToast('Please enter a venue name', 'error');
                return;
            }
            
            if (!capacity || capacity <= 0) {
                showToast('Please enter a valid capacity', 'error');
                return;
            }
            
            // Pastikan CKEditor data terkirim
            if (window.CKEDITOR && CKEDITOR.instances['edit_venue_description']) {
                var editorData = CKEDITOR.instances['edit_venue_description'].getData();
                console.log('CKEditor data length:', editorData.length);
                // Update textarea dengan data dari CKEditor
                document.getElementById('edit_venue_description').value = editorData;
            }
            
            // Log form data untuk debugging
            console.log('Form submitting to:', this.action);
            console.log('Form method:', this.method);
            console.log('Form name value:', document.getElementById('edit_venue_name').value);
            console.log('Form capacity value:', document.getElementById('edit_venue_capacity').value);
            console.log('Form description value length:', document.getElementById('edit_venue_description').value.length);
            console.log('Form is_available checked:', document.getElementById('edit_venue_is_available').checked);
            
            // Log all form data
            var formData = new FormData(this);
            for (var pair of formData.entries()) {
                console.log(pair[0] + ': ' + pair[1]);
            }
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Updating...';
            submitBtn.disabled = true;
            
            // Submit form secara normal
            return true;
        });
        
        // Show success message when edit form is successfully submitted
        if (window.location.search.includes('updated')) {
            showToast('Venue updated successfully! ✨', 'success');
        }
        
        // Show success message when delete is successful
        if (window.location.search.includes('deleted')) {
            showToast('Venue deleted successfully! 🗑️', 'success');
        }
        
        // Show success message when add is successful
        if (window.location.search.includes('created')) {
            showToast('Venue created successfully! 🎉', 'success');
        }
        
        // Show success message when toggle availability is successful
        if (window.location.search.includes('toggled')) {
            showToast('Venue availability updated successfully! ✅', 'success');
        }
        
        // Handle delete form submissions
        document.querySelectorAll('.delete-venue-form').forEach(function(form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const venueName = this.getAttribute('data-venue-name');
                
                // Create custom confirmation modal
                const confirmModal = document.createElement('div');
                confirmModal.className = 'fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50';
                confirmModal.innerHTML = `
                    <div class="bg-gray-800 rounded-lg p-6 w-full max-w-md mx-4">
                        <div class="flex items-center mb-4">
                            <div class="bg-red-500 rounded-full p-2 mr-3">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-white">Delete Venue</h3>
                        </div>
                        <p class="text-gray-300 mb-6">Are you sure you want to delete "<strong>${venueName}</strong>"? This action cannot be undone.</p>
                        <div class="flex justify-end space-x-3">
                            <button type="button" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 transition" onclick="this.closest('.fixed').remove()">
                                Cancel
                            </button>
                            <button type="button" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition" onclick="confirmDelete(this)">
                                Delete Venue
                            </button>
                        </div>
                    </div>
                `;
                
                document.body.appendChild(confirmModal);
                
                // Close modal when clicking outside
                confirmModal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        this.remove();
                    }
                });
            });
        });
        
        // Function to handle delete confirmation
        window.confirmDelete = function(button) {
            const modal = button.closest('.fixed');
            const venueName = modal.querySelector('strong').textContent;
            const form = document.querySelector(`.delete-venue-form[data-venue-name="${venueName}"]`);
            
            if (form) {
                // Show loading state
                const submitBtn = form.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Deleting...';
                submitBtn.disabled = true;
                
                // Remove modal and submit form
                modal.remove();
                form.submit();
            } else {
                showToast('Error: Could not find venue form', 'error');
                modal.remove();
            }
        };
    });
</script>
<style>
@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}
.animate-fadeIn {
    animation: fadeIn 0.3s cubic-bezier(0.4,0,0.2,1);
}
</style>
@endsection
