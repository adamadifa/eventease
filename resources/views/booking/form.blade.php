@extends('layouts.app')
@section('content')
<div class="max-w-xl mx-auto py-12 px-4">
    <h1 class="text-3xl font-bold mb-8 text-center">Book Your Event</h1>
    <div id="booking-steps">
        <!-- Step 1: Form -->
        <form id="bookingForm" class="bg-white rounded-xl shadow p-8 flex flex-col gap-4" autocomplete="off">
            @csrf
            <div>
                <label class="block mb-1 font-semibold">Name</label>
                <input type="text" name="guest_name" id="guest_name" class="w-full p-3 rounded border border-gray-300 focus:ring-2 focus:ring-cyan-500" required
                    value="{{ Auth::check() ? Auth::user()->name : old('guest_name') }}">
            </div>
            <div>
                <label class="block mb-1 font-semibold">Phone</label>
                <input type="text" name="guest_phone" id="guest_phone" class="w-full p-3 rounded border border-gray-300 focus:ring-2 focus:ring-cyan-500" required
                    value="{{ Auth::check() && Auth::user()->guest_phone ? Auth::user()->guest_phone : old('guest_phone') }}"
                >
            </div>
            <div>
                <label class="block mb-1 font-semibold">Event</label>
                <select name="event_id" id="event_id" class="w-full p-3 rounded border border-gray-300 focus:ring-2 focus:ring-cyan-500" required>
                    <option value="">Select Event</option>
                    @foreach($events as $event)
                        <option value="{{ $event->id }}" data-price="{{ $event->price }}" {{ (isset($selectedEvent) && $selectedEvent == $event->id) ? 'selected' : '' }}>{{ $event->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-4">
                <div class="flex-1">
                    <label class="block mb-1 font-semibold">Arrival Date</label>
                    <input type="date" name="arrival_date" id="arrival_date" class="w-full p-3 rounded border border-gray-300 focus:ring-2 focus:ring-cyan-500" required min="{{ date('Y-m-d') }}">
                </div>
                <div class="flex-1">
                    <label class="block mb-1 font-semibold">Arrival Time</label>
                    <select name="arrival_time" id="arrival_time" class="w-full p-3 rounded border border-gray-300 focus:ring-2 focus:ring-cyan-500" required>
                        @for ($h = 0; $h <= 24; $h++)
                            <option value="{{ str_pad($h, 2, '0', STR_PAD_LEFT) }}:00">{{ str_pad($h, 2, '0', STR_PAD_LEFT) }}.00</option>
                        @endfor
                    </select>
                </div>
            </div>
            <div class="flex gap-4">
                <div class="flex-1">
                    <label class="block mb-1 font-semibold">Departure Date</label>
                    <input type="date" name="departure_date" id="departure_date" class="w-full p-3 rounded border border-gray-300 focus:ring-2 focus:ring-cyan-500" required min="{{ date('Y-m-d') }}">
                </div>
                <div class="flex-1">
                    <label class="block mb-1 font-semibold">Departure Time</label>
                    <select name="departure_time" id="departure_time" class="w-full p-3 rounded border border-gray-300 focus:ring-2 focus:ring-cyan-500" required>
                        @for ($h = 0; $h <= 24; $h++)
                            <option value="{{ str_pad($h, 2, '0', STR_PAD_LEFT) }}:00">{{ str_pad($h, 2, '0', STR_PAD_LEFT) }}.00</option>
                        @endfor
                    </select>
                </div>
            </div>
            <div>
                <label class="block mb-1 font-semibold">Total Attendance</label>
                <input type="number" name="total_attendance" id="total_attendance" min="1" class="w-full p-3 rounded border border-gray-300 focus:ring-2 focus:ring-cyan-500" required>
            </div>
            <div>
                <label class="block mb-1 font-semibold">Price per Pax</label>
                <input type="number" name="price_per_pax" id="price_per_pax" min="0" class="w-full p-3 rounded border border-gray-300 focus:ring-2 focus:ring-cyan-500" required readonly>
            </div>
            <div>
                <label class="block mb-1 font-semibold">Total</label>
                <input type="number" name="total" id="total" class="w-full p-3 rounded border border-gray-300 focus:ring-2 focus:ring-cyan-500" readonly>
            </div>
            <div>
                <label class="block mb-1 font-semibold">Notes</label>
                <textarea name="notes" id="notes" class="w-full p-3 rounded border border-gray-300 focus:ring-2 focus:ring-cyan-500" rows="2"></textarea>
            </div>
            <div>
                <label class="block mb-1 font-semibold">Room(s)</label>
                <select name="room_id[]" id="room_id" class="w-full p-3 rounded border border-gray-300 focus:ring-2 focus:ring-cyan-500" required multiple size="5">
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}">{{ $room->name }} (Capacity: {{ $room->capacity }})</option>
                    @endforeach
                </select>
                <div id="room-warning" class="text-red-600 font-semibold hidden mt-1">No rooms available for the selected time.</div>
                <div id="room-capacity-info" class="text-sm text-gray-600 mt-1"></div>
                <div id="capacity-warning" class="alert alert-danger hidden" style="color: #b91c1c; margin-top: 8px;"></div>
            </div>
            <div id="slot-warning" class="mb-2 text-red-600 font-semibold hidden">The selected time slot is already booked. Please choose another time.</div>
            <button type="button" class="bg-cyan-600 text-white px-6 py-3 rounded font-semibold hover:bg-cyan-700 transition" id="nextToConfirmBtn">Next: Review & Payment</button>
        </form>

        <!-- Step 2: Confirmation (hidden by default) -->
        <div id="confirmationStep" class="bg-white rounded-xl shadow p-8 flex flex-col gap-4 hidden">
            <h2 class="text-2xl font-bold mb-4 text-center">Confirm Your Booking</h2>
            <div class="space-y-2 text-lg">
                <div><span class="font-semibold">Name:</span> <span id="conf_name"></span></div>
                <div><span class="font-semibold">Phone:</span> <span id="conf_phone"></span></div>
                <div><span class="font-semibold">Event:</span> <span id="conf_event"></span></div>
                <div><span class="font-semibold">Arrival:</span> <span id="conf_arrival"></span></div>
                <div><span class="font-semibold">Departure:</span> <span id="conf_departure"></span></div>
                <div><span class="font-semibold">Total Attendance:</span> <span id="conf_attendance"></span></div>
                <div><span class="font-semibold">Price per Pax:</span> <span id="conf_price"></span></div>
                <div><span class="font-semibold">Total:</span> <span id="conf_total"></span></div>
                <div><span class="font-semibold">Notes:</span> <span id="conf_notes"></span></div>
                <div><span class="font-semibold">Rooms:</span> <span id="conf_rooms"></span></div>
            </div>
            <div class="flex gap-4 mt-6">
                <button type="button" class="flex-1 bg-gray-200 text-gray-700 px-6 py-3 rounded font-semibold hover:bg-gray-300 transition" id="backToFormBtn">Edit</button>
                <button type="button" class="flex-1 bg-cyan-600 text-white px-6 py-3 rounded font-semibold hover:bg-cyan-700 transition" id="nextToPaymentBtn">Confirm & Continue to Payment</button>
            </div>
        </div>

        <!-- Step 3: Payment (hidden by default) -->
        <div id="paymentStep" class="bg-white rounded-xl shadow p-8 flex flex-col gap-4 hidden">
            <h2 class="text-2xl font-bold mb-4 text-center">Payment Instructions</h2>
            <div class="text-lg mb-4">
                <div class="mb-2">Please transfer the total amount to the following account:</div>
                <div class="font-semibold text-xl mb-2">BCA 1234567890 a.n. PT Amaris Tasikmalaya</div>
                <div class="mb-2">Total to pay: <span class="font-bold text-cyan-700" id="pay_total"></span></div>
                <div class="mb-2">After payment, please upload your payment proof below.</div>
            </div>
            <form id="paymentProofForm" enctype="multipart/form-data">
                <input type="file" name="payment_proof" id="payment_proof" accept="image/*,application/pdf" class="mb-4">
                <input type="hidden" name="booking_data" id="booking_data">
                <button type="submit" class="bg-cyan-600 text-white px-6 py-3 rounded font-semibold hover:bg-cyan-700 transition w-full">Upload Payment Proof & Finish</button>
            </form>
            <div id="paymentSuccess" class="hidden text-green-700 font-semibold text-center mt-4">Thank you! Your booking and payment proof have been submitted. We will contact you soon.</div>
        </div>
    </div>
</div>
<script>
    // Auto-calculate total
    document.getElementById('total_attendance').addEventListener('input', updateTotal);
    document.getElementById('price_per_pax').addEventListener('input', updateTotal);
    function updateTotal() {
        const qty = parseInt(document.getElementById('total_attendance').value) || 0;
        const price = parseInt(document.getElementById('price_per_pax').value) || 0;
        document.getElementById('total').value = qty * price;
    }

    // Autofill price per pax based on selected event
    document.getElementById('event_id').addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        const price = selected.getAttribute('data-price') || 0;
        document.getElementById('price_per_pax').value = price;
        updateTotal();
    });
    // Trigger autofill on page load if event is preselected
    window.addEventListener('DOMContentLoaded', function() {
        const eventSelect = document.getElementById('event_id');
        if (eventSelect.value) {
            const selected = eventSelect.options[eventSelect.selectedIndex];
            const price = selected.getAttribute('data-price') || 0;
            document.getElementById('price_per_pax').value = price;
            updateTotal();
        }
    });

    // Departure date tidak bisa kurang dari arrival date
    document.getElementById('arrival_date').addEventListener('change', function() {
        const arrivalDate = this.value;
        const depDate = document.getElementById('departure_date');
        depDate.min = arrivalDate;
        if (depDate.value < arrivalDate) {
            depDate.value = arrivalDate;
        }
        updateDepartureTimeOptions();
    });
    document.getElementById('departure_date').addEventListener('change', updateDepartureTimeOptions);
    document.getElementById('arrival_time').addEventListener('change', updateDepartureTimeOptions);

    function updateDepartureTimeOptions() {
        const arrDate = document.getElementById('arrival_date').value;
        const depDate = document.getElementById('departure_date').value;
        const arrTime = document.getElementById('arrival_time').value;
        const depTimeSelect = document.getElementById('departure_time');
        // Enable all options first
        for (let opt of depTimeSelect.options) {
            opt.disabled = false;
        }
        if (arrDate && depDate && arrDate === depDate) {
            // Disable jam yang kurang dari/sama dengan arrival time
            for (let opt of depTimeSelect.options) {
                if (opt.value <= arrTime) {
                    opt.disabled = true;
                }
            }
            // Jika value sekarang tidak valid, reset
            if (depTimeSelect.value <= arrTime) {
                depTimeSelect.value = '';
            }
        }
    }

    // Placeholder: Check slot availability (to be implemented with AJAX)
    function checkSlotAvailability() {
        // TODO: Implement AJAX check to backend for slot availability
        // If slot is not available:
        //   document.getElementById('slot-warning').classList.remove('hidden');
        //   document.getElementById('submitBtn').disabled = true;
        // else:
        //   document.getElementById('slot-warning').classList.add('hidden');
        //   document.getElementById('submitBtn').disabled = false;
    }
    document.getElementById('arrival_date').addEventListener('change', checkSlotAvailability);
    document.getElementById('arrival_time').addEventListener('change', checkSlotAvailability);
    document.getElementById('departure_date').addEventListener('change', checkSlotAvailability);
    document.getElementById('departure_time').addEventListener('change', checkSlotAvailability);
    document.getElementById('total_attendance').addEventListener('change', updateTotal);

// Multi-step logic
const bookingForm = document.getElementById('bookingForm');
const confirmationStep = document.getElementById('confirmationStep');
const paymentStep = document.getElementById('paymentStep');
const nextToConfirmBtn = document.getElementById('nextToConfirmBtn');
const backToFormBtn = document.getElementById('backToFormBtn');
const nextToPaymentBtn = document.getElementById('nextToPaymentBtn');
const paymentProofForm = document.getElementById('paymentProofForm');
const paymentSuccess = document.getElementById('paymentSuccess');

function showStep(step) {
    bookingForm.classList.add('hidden');
    confirmationStep.classList.add('hidden');
    paymentStep.classList.add('hidden');
    if (step === 1) bookingForm.classList.remove('hidden');
    if (step === 2) confirmationStep.classList.remove('hidden');
    if (step === 3) paymentStep.classList.remove('hidden');
}

nextToConfirmBtn.onclick = function() {
    // Validasi arrival & departure date+time
    const arrivalDate = document.getElementById('arrival_date').value;
    const arrivalTime = document.getElementById('arrival_time').value;
    const departureDate = document.getElementById('departure_date').value;
    const departureTime = document.getElementById('departure_time').value;
    const arrival = new Date(arrivalDate + 'T' + arrivalTime);
    const departure = new Date(departureDate + 'T' + departureTime);
    if (!arrivalDate || !arrivalTime || !departureDate || !departureTime) {
        alert('Please fill in arrival and departure date and time.');
        return;
    }
    if (departure <= arrival) {
        alert('Departure date and time must be after arrival date and time.');
        return;
    }
    // Validasi kapasitas ruangan
    if (!validateRoomCapacity()) {
        // alert('Total capacity of selected rooms is less than total attendance. Please select more rooms.');
        const warningDiv = document.getElementById('capacity-warning');
        warningDiv.textContent = 'Total capacity of selected rooms is less than total attendance. Please select more rooms.';
        warningDiv.classList.remove('hidden');
        return;
    } else {
        const warningDiv = document.getElementById('capacity-warning');
        warningDiv.textContent = '';
        warningDiv.classList.add('hidden');
    }
    // Fill confirmation data
    document.getElementById('conf_name').textContent = document.getElementById('guest_name').value;
    document.getElementById('conf_phone').textContent = document.getElementById('guest_phone').value;
    document.getElementById('conf_event').textContent = document.getElementById('event_id').selectedOptions[0].text;
    document.getElementById('conf_arrival').textContent = arrivalDate + ' ' + arrivalTime;
    document.getElementById('conf_departure').textContent = departureDate + ' ' + departureTime;
    document.getElementById('conf_attendance').textContent = document.getElementById('total_attendance').value;
    document.getElementById('conf_price').textContent = document.getElementById('price_per_pax').value;
    document.getElementById('conf_total').textContent = document.getElementById('total').value;
    document.getElementById('conf_notes').textContent = document.getElementById('notes').value;
    // Tampilkan rooms di konfirmasi
    const roomSelect = document.getElementById('room_id');
    const selectedRooms = Array.from(roomSelect.selectedOptions).map(opt => opt.textContent).join(', ');
    document.getElementById('conf_rooms').textContent = selectedRooms;
    showStep(2);
};

backToFormBtn.onclick = function() {
    showStep(1);
};

nextToPaymentBtn.onclick = async function() {
    // Disable button to prevent double submit
    nextToPaymentBtn.disabled = true;
    nextToPaymentBtn.textContent = 'Processing...';
    // Gather form data
    const formData = new FormData(bookingForm);
    try {
        const response = await fetch('/booking', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        });
        if (response.ok) {
            let respData = null;
            try {
                respData = await response.json();
                lastReservationId = respData.reservation_id || null;
            } catch (e) {
                // Fallback: response bukan JSON, fetch reservation_id terbaru dari backend
                // Kirim data guest_phone, event_id, status tentative
                const guestPhone = document.getElementById('guest_phone').value;
                const eventId = document.getElementById('event_id').value;
                try {
                    const res = await fetch(`/my-bookings?guest_phone=${encodeURIComponent(guestPhone)}&event_id=${encodeURIComponent(eventId)}&status=tentative`);
                    const data = await res.json();
                    if (data && data.reservations && data.reservations.length > 0) {
                        lastReservationId = data.reservations[0].id;
                    }
                } catch (e2) { lastReservationId = null; }
            }
            document.getElementById('pay_total').textContent = document.getElementById('total').value;
            showStep(3);
        } else {
            let errorMsg = 'Failed to save booking.';
            try {
                const text = await response.text();
                errorMsg = `Status: ${response.status}\n${text}`;
            } catch (e) {}
            alert(errorMsg);
            nextToPaymentBtn.disabled = false;
            nextToPaymentBtn.textContent = 'Confirm & Continue to Payment';
        }
    } catch (err) {
        alert('Error saving booking.');
        nextToPaymentBtn.disabled = false;
        nextToPaymentBtn.textContent = 'Confirm & Continue to Payment';
    }
};

paymentProofForm.onsubmit = async function(e) {
    e.preventDefault();
    // Always set booking_data before submit
    document.getElementById('booking_data').value = JSON.stringify({
        reservation_id: lastReservationId,
        guest_name: document.getElementById('guest_name').value,
        guest_phone: document.getElementById('guest_phone').value,
        event_id: document.getElementById('event_id').value,
        arrival_date: document.getElementById('arrival_date').value,
        arrival_time: document.getElementById('arrival_time').value,
        departure_date: document.getElementById('departure_date').value,
        departure_time: document.getElementById('departure_time').value,
        total_attendance: document.getElementById('total_attendance').value,
        price_per_pax: document.getElementById('price_per_pax').value,
        total: document.getElementById('total').value,
        notes: document.getElementById('notes').value
    });
    const formData = new FormData(paymentProofForm);
    // If no file uploaded, just finish as tentative
    if (!formData.get('payment_proof')) {
        paymentSuccess.textContent = 'Thank you! Your booking has been submitted as tentative. We will contact you soon.';
        paymentSuccess.classList.remove('hidden');
        paymentProofForm.classList.add('hidden');
        return;
    }
    // Submit payment proof via AJAX
    try {
        const response = await fetch('/booking/payment-proof', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            },
            body: formData
        });
        const data = await response.json();
        if (data.success) {
            paymentSuccess.textContent = data.message;
            paymentSuccess.classList.remove('hidden');
            paymentProofForm.classList.add('hidden');
        } else {
            alert(data.message || 'Failed to upload payment proof.');
        }
    } catch (err) {
        alert('Error uploading payment proof.');
    }
};

showStep(1);

    // Fetch available rooms setiap arrival/departure date/time berubah
    async function fetchAvailableRooms() {
        const arrival_date = document.getElementById('arrival_date').value;
        const arrival_time = document.getElementById('arrival_time').value;
        const departure_date = document.getElementById('departure_date').value;
        const departure_time = document.getElementById('departure_time').value;
        const total_attendance = document.getElementById('total_attendance').value;
        const roomSelect = document.getElementById('room_id');
        const warning = document.getElementById('room-warning');
        if (!arrival_date || !arrival_time || !departure_date || !departure_time || !total_attendance) {
            roomSelect.innerHTML = '';
            warning.classList.add('hidden');
            document.getElementById('room-capacity-info').textContent = '';
            return;
        }
        try {
            const res = await fetch("{{ route('api.available-rooms') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value
                },
                body: JSON.stringify({ arrival_date, arrival_time, departure_date, departure_time })
            });
            const data = await res.json();
            roomSelect.innerHTML = '';
            if (data.rooms && data.rooms.length > 0) {
                data.rooms.forEach(room => {
                    const opt = document.createElement('option');
                    opt.value = room.id;
                    opt.textContent = `${room.name} (Capacity: ${room.capacity})`;
                    opt.setAttribute('data-capacity', room.capacity);
                    roomSelect.appendChild(opt);
                });
                warning.classList.add('hidden');
            } else {
                warning.classList.remove('hidden');
            }
            document.getElementById('room-capacity-info').textContent = '';
        } catch (err) {
            roomSelect.innerHTML = '';
            warning.classList.remove('hidden');
            document.getElementById('room-capacity-info').textContent = '';
        }
    }
    document.getElementById('arrival_date').addEventListener('change', fetchAvailableRooms);
    document.getElementById('arrival_time').addEventListener('change', fetchAvailableRooms);
    document.getElementById('departure_date').addEventListener('change', fetchAvailableRooms);
    document.getElementById('departure_time').addEventListener('change', fetchAvailableRooms);
    document.getElementById('total_attendance').addEventListener('input', fetchAvailableRooms);

    // Validasi kapasitas ruangan yang dipilih
    function validateRoomCapacity() {
        const totalAttendance = parseInt(document.getElementById('total_attendance').value) || 0;
        const roomSelect = document.getElementById('room_id');
        let totalCapacity = 0;
        Array.from(roomSelect.selectedOptions).forEach(opt => {
            totalCapacity += parseInt(opt.getAttribute('data-capacity')) || 0;
        });
        const info = document.getElementById('room-capacity-info');
        if (totalCapacity > 0) {
            info.textContent = `Total selected room capacity: ${totalCapacity} (Needed: ${totalAttendance})`;
        } else {
            info.textContent = '';
        }
        return totalCapacity >= totalAttendance;
    }
    document.getElementById('room_id').addEventListener('change', validateRoomCapacity);
</script>
@endsection
