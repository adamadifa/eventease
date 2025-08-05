@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto py-12 px-4">
    <h1 class="text-3xl font-bold mb-8 text-center">My Bookings</h1>
    @if(count($bookings) === 0)
        <div class="bg-white rounded-xl shadow p-8 text-center text-gray-500">You have no bookings yet.</div>
    @else
        <div class="space-y-8">
            @foreach($bookings as $booking)
                <div class="bg-white rounded-xl shadow p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                    <div class="flex-1">
                        <div class="text-lg font-semibold mb-1">{{ $booking->event->name ?? '-' }}</div>
                        <div class="text-sm text-gray-500 mb-2">Booking ID: <span class="font-mono">#{{ $booking->id }}</span></div>
                        <div class="text-sm mb-1">Arrival: <span class="font-semibold">{{ \Carbon\Carbon::parse($booking->arrival_date)->format('d M Y H:i') }}</span></div>
                        <div class="text-sm mb-1">Departure: <span class="font-semibold">{{ \Carbon\Carbon::parse($booking->departure_date)->format('d M Y H:i') }}</span></div>
                        <div class="text-sm mb-1">Total Attendance: <span class="font-semibold">{{ $booking->total_attendance }}</span></div>
                        <div class="text-sm mb-1">Total: <span class="font-semibold">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</span></div>
                        <div class="text-sm mb-1">Status:
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold
                                @if($booking->status === 'confirmed') bg-green-100 text-green-700
                                @elseif($booking->status === 'tentative') bg-yellow-100 text-yellow-700
                                @elseif($booking->status === 'cancelled') bg-red-100 text-red-700
                                @else bg-gray-200 text-gray-700 @endif">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </div>
                        <div class="text-sm mb-1">Payment:
                            @if($booking->payments && $booking->payments->count())
                                @foreach($booking->payments as $payment)
                                    <div class="mb-1">
                                        <span class="font-semibold">{{ ucfirst($payment->payment_method) }}</span> - Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                        @if($payment->payment_proof)
                                            <a href="{{ asset('storage/' . $payment->payment_proof) }}" target="_blank" class="text-blue-600 underline ml-2">View Proof</a>
                                        @endif
                                        <span class="ml-2 text-xs px-2 py-1 rounded @if($payment->status=='completed') bg-green-200 text-green-800 @elseif($payment->status=='pending') bg-yellow-200 text-yellow-800 @else bg-gray-200 text-gray-700 @endif">{{ ucfirst($payment->status) }}</span>
                                    </div>
                                @endforeach
                            @else
                                <span class="text-gray-500">No payment yet</span>
                            @endif
                        </div>
                    </div>
                    @if($booking->status === 'tentative')
                        <div class="flex flex-col items-center gap-2">
                            <form action="{{ route('booking.payment_proof') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-2 upload-proof-form">
                                @csrf
                                <input type="hidden" name="booking_data" value="{{ json_encode([
                                    'reservation_id' => $booking->id,
                                    'guest_name' => Auth::user()->name,
                                    'guest_phone' => Auth::user()->guest_phone,
                                    'event_id' => $booking->event_id,
                                    'arrival_date' => \Carbon\Carbon::parse($booking->arrival_date)->format('Y-m-d'),
                                    'arrival_time' => \Carbon\Carbon::parse($booking->arrival_date)->format('H:i'),
                                    'departure_date' => \Carbon\Carbon::parse($booking->departure_date)->format('Y-m-d'),
                                    'departure_time' => \Carbon\Carbon::parse($booking->departure_date)->format('H:i'),
                                    'total_attendance' => $booking->total_attendance,
                                    'price_per_pax' => $booking->price_per_pax,
                                    'total' => $booking->total_amount,
                                    'notes' => $booking->notes,
                                ]) }}" />
                                <input type="file" name="payment_proof" accept="image/*,application/pdf" required class="border rounded p-2">
                                <button type="submit" class="bg-cyan-600 text-white px-4 py-2 rounded font-semibold hover:bg-cyan-700 transition">Upload Payment Proof</button>
                            </form>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
<script>
// AJAX upload for payment proof in My Bookings
const forms = document.querySelectorAll('.upload-proof-form');
forms.forEach(form => {
    form.onsubmit = async function(e) {
        e.preventDefault();
        const formData = new FormData(form);
        const btn = form.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.textContent = 'Uploading...';
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value
                },
                body: formData
            });
            const data = await response.json();
            if (data.success) {
                btn.textContent = 'Uploaded!';
                btn.classList.remove('bg-cyan-600');
                btn.classList.add('bg-green-600');
                setTimeout(() => window.location.reload(), 1200);
            } else {
                alert(data.message || 'Failed to upload payment proof.');
                btn.disabled = false;
                btn.textContent = 'Upload Payment Proof';
            }
        } catch (err) {
            alert('Error uploading payment proof.');
            btn.disabled = false;
            btn.textContent = 'Upload Payment Proof';
        }
    };
});
</script>
@endsection
