<div id="reservation-detail" class="bg-[#1a2236] text-white rounded-lg shadow-lg p-8 max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div class="text-2xl font-bold text-blue-300">Confirmation Letter</div>
        <div class="text-right">
            <img src="/logo.png" alt="Hotel Logo" class="h-10 inline-block mr-2">
            <span class="font-semibold text-blue-200">EventEase Hotel</span>
        </div>
    </div>
    <div class="mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-2 text-base border border-blue-700 rounded-lg p-4 bg-[#232b47]">
            <div><span class="font-semibold text-blue-200">Guest Name:</span> <span class="text-white">{{ $reservation->guest->name ?? '-' }}</span></div>
            <div><span class="font-semibold text-blue-200">Event:</span> <span class="text-white">{{ $reservation->event->name ?? '-' }}</span></div>
            <div><span class="font-semibold text-blue-200">Room:</span> <span class="text-white">{{ $reservation->room->name ?? '-' }}</span></div>
            <div><span class="font-semibold text-blue-200">Reservation Date:</span> <span class="text-white">{{ $reservation->reservation_date }}</span></div>
            <div><span class="font-semibold text-blue-200">Arrival Date:</span> <span class="text-white">{{ $reservation->arrival_date }}</span></div>
            <div><span class="font-semibold text-blue-200">Total Attendance:</span> <span class="text-white">{{ $reservation->total_attendance }}</span></div>
            <div><span class="font-semibold text-blue-200">Company:</span> <span class="text-white">{{ $reservation->company }}</span></div>
            <div><span class="font-semibold text-blue-200">Status:</span> <span class="text-white">{{ ucfirst($reservation->status) }}</span></div>
            <div><span class="font-semibold text-blue-200">Created By:</span> <span class="text-white">{{ $reservation->created_by->name ?? '-' }}</span></div>
            <div><span class="font-semibold text-blue-200">Notes:</span> <span class="text-white">{{ $reservation->notes }}</span></div>
        </div>
    </div>
    <div class="mb-6">
        <h3 class="text-lg font-bold mb-2 text-blue-200">Payment Details</h3>
        <table class="min-w-full text-sm border border-blue-700 rounded-lg bg-[#232b47] text-white">
            <thead class="bg-blue-900 text-blue-100">
                <tr>
                    <th class="px-4 py-2 border-b border-blue-700">Arrival Date</th>
                    <th class="px-4 py-2 border-b border-blue-700">Method</th>
                    <th class="px-4 py-2 border-b border-blue-700">Amount</th>
                    <th class="px-4 py-2 border-b border-blue-700">Price/Pax</th>
                    <th class="px-4 py-2 border-b border-blue-700">Total</th>
                    <th class="px-4 py-2 border-b border-blue-700">Remaining Balance</th>
                    <th class="px-4 py-2 border-b border-blue-700">Action</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $payments = $reservation->payments->sortBy('id');
                    $paidSoFar = 0;
                @endphp
                @forelse($payments as $payment)
                    @php
                        $paidSoFar += $payment->amount;
                        $remaining = $reservation->total_amount - $paidSoFar;
                    @endphp
                    <tr>
                        <td class="px-4 py-2 border-b border-blue-800">{{ $reservation->arrival_date }}</td>
                        <td class="px-4 py-2 border-b border-blue-800">{{ ucfirst($payment->payment_method) }}</td>
                        <td class="px-4 py-2 border-b border-blue-800">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-2 border-b border-blue-800">Rp {{ number_format($reservation->price_per_pax, 0, ',', '.') }}</td>
                        <td class="px-4 py-2 border-b border-blue-800">Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-2 border-b border-blue-800">Rp {{ number_format($remaining, 0, ',', '.') }}</td>
                        <td class="px-4 py-2 border-b border-blue-800">
                            @if($payment->status !== 'void')
                            <button onclick="voidPayment({{ $payment->id }}, {{ $reservation->id }})" class="bg-red-600 px-2 py-1 rounded text-xs">Void</button>
                            @else
                            <span class="text-red-400 font-semibold">Voided</span>
                            @endif
                        </td>
                    </tr>
                @empty
                <tr>
                    <td class="px-4 py-2 border-b border-blue-800">{{ $reservation->arrival_date }}</td>
                    <td class="px-4 py-2 border-b border-blue-800">-</td>
                    <td class="px-4 py-2 border-b border-blue-800">Rp 0</td>
                    <td class="px-4 py-2 border-b border-blue-800">Rp {{ number_format($reservation->price_per_pax, 0, ',', '.') }}</td>
                    <td class="px-4 py-2 border-b border-blue-800">Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</td>
                    <td class="px-4 py-2 border-b border-blue-800">Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</td>
                    <td class="px-4 py-2 border-b border-blue-800">-</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-8 text-base text-blue-100">
        <p>Thank you for your reservation. This letter serves as a confirmation for your booking at <b>EventEase Hotel</b>. Please bring this letter upon check-in. If you have any questions, feel free to contact us.</p>
        <p class="mt-4">Best regards,<br><b>EventEase Hotel Team</b></p>
    </div>
    <div class="mt-6 flex justify-end">
        <a href="{{ route('admin.reservations.exportPdf', $reservation->id) }}" target="_blank" class="bg-blue-700 hover:bg-blue-800 text-white px-5 py-2 rounded font-semibold shadow">Export PDF</a>
    </div>
</div>
 