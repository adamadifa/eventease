@extends('layouts.admin')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-[#0a192f] to-[#1a2a4f] text-white p-8 pl-72">
    <div class="w-full">
        <h1 class="text-2xl font-bold mb-6">Payment List</h1>
        <div class="bg-gradient-to-r from-cyan-900 via-blue-900 to-gray-900 border border-cyan-700 shadow-xl rounded-2xl p-8 mb-6 relative overflow-hidden w-full">
            <div class="absolute right-6 top-6 opacity-10 text-cyan-400 text-7xl pointer-events-none select-none">
                <svg class="inline w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a5 5 0 00-10 0v2M5 9h14a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2zm7 4h.01" /></svg>
            </div>
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end z-10 relative">
                <div>
                    <label class="block text-sm mb-1 text-cyan-200">Guest Name</label>
                    <input type="text" name="guest" value="{{ request('guest') }}" placeholder="Guest Name" class="bg-gray-800 text-white p-2 rounded-lg w-full focus:ring-2 focus:ring-cyan-400 focus:outline-none border border-cyan-700">
                </div>
                <div>
                    <label class="block text-sm mb-1 text-cyan-200">Company</label>
                    <input type="text" name="company" value="{{ request('company') }}" placeholder="Company" class="bg-gray-800 text-white p-2 rounded-lg w-full focus:ring-2 focus:ring-cyan-400 focus:outline-none border border-cyan-700">
                </div>
                <div>
                    <label class="block text-sm mb-1 text-cyan-200">Transaction Date</label>
                    <input type="date" name="transaction_date" value="{{ request('transaction_date') }}" class="bg-gray-800 text-white p-2 rounded-lg w-full focus:ring-2 focus:ring-cyan-400 focus:outline-none border border-cyan-700">
                </div>
                <div>
                    <label class="block text-sm mb-1 text-cyan-200">Payment Method</label>
                    <select name="payment_method" class="bg-gray-800 text-white p-2 rounded-lg w-full focus:ring-2 focus:ring-cyan-400 focus:outline-none border border-cyan-700">
                        <option value="">All Methods</option>
                        @foreach($paymentMethods as $method)
                            <option value="{{ $method }}" @if(request('payment_method') == $method) selected @endif>{{ ucfirst(str_replace('_', ' ', $method)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-4 flex gap-2 mt-4">
                    <button type="submit" class="bg-cyan-600 hover:bg-cyan-700 px-6 py-2 rounded-lg text-white font-semibold shadow">Filter</button>
                    <a href="{{ route('admin.payments.index') }}" class="bg-gray-700 hover:bg-gray-800 px-6 py-2 rounded-lg text-white font-semibold shadow text-center">Reset</a>
                </div>
            </form>
        </div>
        <div class="flex justify-end mb-4">
            <button onclick="openAddPaymentModal()" class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded text-white">+ Add Payment</button>
        </div>
        <div class="bg-cyan-900/60 rounded-2xl shadow-lg overflow-x-auto p-6 w-full">
            <table class="w-full min-w-max divide-y divide-cyan-800">
                <thead class="bg-cyan-800 text-cyan-200">
                    @php
                        $sort = request('sort', 'created_at');
                        $dir = request('dir', 'desc');
                        function sort_link($label, $field) {
                            $isActive = request('sort') === $field;
                            $dir = $isActive && request('dir', 'desc') === 'asc' ? 'desc' : 'asc';
                            $icon = $isActive ? (request('dir', 'desc') === 'asc' ? '▲' : '▼') : '';
                            $params = array_merge(request()->except('page'), ['sort' => $field, 'dir' => $dir]);
                            $url = url()->current() . '?' . http_build_query($params);
                            return '<a href="' . $url . '" class="hover:underline">' . $label . ' <span style="font-size:10px">' . $icon . '</span></a>';
                        }
                    @endphp
                    <tr>
                        <th class="whitespace-nowrap px-3 py-2">{!! sort_link('Deposit ID', 'id') !!}</th>
                        <th class="whitespace-nowrap px-3 py-2">{!! sort_link('Transaction Date', 'created_at') !!}</th>
                        <th class="whitespace-nowrap px-3 py-2">{!! sort_link('Guest', 'guest') !!}</th>
                        <th class="whitespace-nowrap px-3 py-2">{!! sort_link('Company', 'company') !!}</th>
                        <th class="whitespace-nowrap px-3 py-2">{!! sort_link('Event', 'event') !!}</th>
                        <th class="whitespace-nowrap px-3 py-2">{!! sort_link('Method', 'payment_method') !!}</th>
                        <th class="whitespace-nowrap px-3 py-2">{!! sort_link('Amount', 'amount') !!}</th>
                        <th class="whitespace-nowrap px-3 py-2">Notes</th>
                        <th class="whitespace-nowrap px-3 py-2">Reservation</th>
                        <th class="whitespace-nowrap px-3 py-2">Status</th>
                        <th class="whitespace-nowrap px-3 py-2">User</th>
                        <th class="whitespace-nowrap px-3 py-2">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cyan-800 text-cyan-100">
                    @foreach ($payments as $payment)
                    <tr>
                        <td class="whitespace-nowrap px-3 py-2">{{ $payment->id }}</td>
                        <td class="whitespace-nowrap px-3 py-2">{{ $payment->created_at->format('Y-m-d H:i:s') }}</td>
                        <td class="whitespace-nowrap px-3 py-2">{{ $payment->reservation->guest->name ?? '-' }}</td>
                        <td class="whitespace-nowrap px-3 py-2">{{ $payment->reservation->company ?? '-' }}</td>
                        <td class="whitespace-nowrap px-3 py-2">{{ $payment->reservation->event->name ?? '-' }}</td>
                        <td class="whitespace-nowrap px-3 py-2">{{ $payment->payment_method === 'credit_card' ? 'Debit/CC' : ucfirst($payment->payment_method) }}</td>
                        <td class="whitespace-nowrap px-3 py-2">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td class="whitespace-nowrap px-3 py-2">{{ $payment->notes }}</td>
                        <td class="whitespace-nowrap px-3 py-2">
                            @if($payment->reservation)
                                <a href="javascript:void(0)" onclick="openDetailModal({{ $payment->reservation->id }})" class="text-blue-400 underline">View</a>
                            @else
                                -
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-3 py-2">{{ $payment->reservation_id ? 'Posted' : '' }}</td>
                        <td class="whitespace-nowrap px-3 py-2">{{ $payment->created_by->name ?? '-' }}</td>
                        <td class="whitespace-nowrap px-3 py-2 flex gap-1">
                            <button onclick="openEditPaymentModal({{ $payment->id }})" class="bg-yellow-500 px-2 py-1 rounded text-xs">Edit</button>
                            @if($payment->status !== 'void')
                            <button onclick="voidPayment({{ $payment->id }})" class="bg-red-600 px-2 py-1 rounded text-xs">Void</button>
                            @else
                            <span class="text-red-400 font-semibold">Voided</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">
                {{ $payments->links() }}
            </div>
        </div>
    </div>
</div>
<!-- Modal Add/Edit Payment -->
<div id="paymentModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden z-50">
    <div class="bg-gray-800 rounded-lg p-6 w-full max-w-md">
        <h2 id="paymentModalTitle" class="text-xl font-bold mb-4 text-cyan-300">Add Payment</h2>
        <form id="paymentForm" method="POST">
            @csrf
            <input type="hidden" name="_method" value="POST">
            <div class="mb-4">
                <label class="block text-sm mb-1 text-cyan-300">Payment Date & Time</label>
                <input type="datetime-local" name="payment_date" id="payment_date" class="w-full bg-white text-gray-900 rounded p-2 border border-cyan-400 placeholder-gray-400" readonly placeholder="YYYY-MM-DD HH:MM">
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1 text-cyan-300">Reservation <span class="text-gray-400">(optional)</span></label>
                <select name="reservation_id" id="reservation_id" class="w-full bg-white text-gray-900 rounded p-2 border border-cyan-400">
                    <option value="">-</option>
                    @foreach($reservations as $reservation)
                        <option value="{{ $reservation->id }}">#{{ $reservation->id }} - {{ $reservation->guest->name ?? '-' }} ({{ $reservation->event->name ?? '-' }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1 text-cyan-300">Payment Method</label>
                <select name="payment_method" id="payment_method" class="w-full bg-white text-gray-900 rounded p-2 border border-cyan-400" required>
                    <option value="">Select Method</option>
                    <option value="cash">Cash</option>
                    <option value="credit_card">Debit/CC</option>
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="qris">QRIS</option>
                    <option value="point">Point</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1 text-cyan-300">Amount</label>
                <input type="number" name="amount" id="payment_amount" class="w-full bg-white text-gray-900 rounded p-2 border border-cyan-400 placeholder-gray-400" required placeholder="Enter amount">
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1 text-cyan-300">Notes</label>
                <textarea name="notes" id="payment_notes" class="w-full bg-white text-gray-900 rounded p-2 border border-cyan-400 placeholder-gray-400" rows="2" placeholder="Add notes (optional)"></textarea>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closePaymentModal()" class="px-4 py-2 bg-gray-600 rounded">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-green-600 rounded">Save</button>
            </div>
        </form>
    </div>
</div>
<div id="toast" class="fixed bottom-4 right-4 bg-gray-800 text-white px-6 py-3 rounded-lg shadow-lg transform translate-y-full opacity-0 transition-all duration-300 z-50">
    <div class="flex items-center gap-2">
        <svg id="toastIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"></svg>
        <p id="toastMessage"></p>
    </div>
</div>
<script>
function openAddPaymentModal() {
    document.getElementById('paymentModalTitle').textContent = 'Add Payment';
    document.getElementById('paymentForm').reset();
    document.getElementById('paymentForm').action = '/admin/payments';
    document.querySelector('input[name="_method"]').value = 'POST';
    const now = new Date();
    const pad = n => n.toString().padStart(2, '0');
    const formatted = now.getFullYear() + '-' + pad(now.getMonth()+1) + '-' + pad(now.getDate()) + 'T' + pad(now.getHours()) + ':' + pad(now.getMinutes());
    document.getElementById('payment_date').value = formatted;
    document.getElementById('payment_date').readOnly = true;
    document.getElementById('paymentModal').classList.remove('hidden');
}
function openEditPaymentModal(id) {
    fetch(`/admin/payments/${id}/edit`)
        .then(res => res.json())
        .then(data => {
            document.getElementById('paymentModalTitle').textContent = 'Edit Payment';
            document.getElementById('paymentModalTitle').classList.add('text-cyan-300', 'font-bold');
            document.getElementById('paymentForm').action = `/admin/payments/${id}`;
            document.querySelector('input[name="_method"]').value = 'PUT';
            document.getElementById('reservation_id').value = data.reservation_id;
            document.getElementById('payment_method').value = data.payment_method;
            document.getElementById('payment_amount').value = data.amount;
            document.getElementById('payment_notes').value = data.notes;
            if (data.payment_date) {
                let val = data.payment_date;
                if (!val.includes('T')) {
                    val = val.replace(' ', 'T');
                }
                document.getElementById('payment_date').value = val;
            } else {
                const now = new Date();
                const pad = n => n.toString().padStart(2, '0');
                const formatted = now.getFullYear() + '-' + pad(now.getMonth()+1) + '-' + pad(now.getDate()) + 'T' + pad(now.getHours()) + ':' + pad(now.getMinutes());
                document.getElementById('payment_date').value = formatted;
            }
            document.getElementById('payment_date').readOnly = true;
            document.getElementById('paymentModal').classList.remove('hidden');
        });
}
function closePaymentModal() {
    document.getElementById('paymentModal').classList.add('hidden');
    document.getElementById('paymentForm').reset();
}
function voidPayment(paymentId) {
    if (!confirm('Are you sure you want to void this payment?')) return;
    fetch(`/admin/payments/${paymentId}/void`, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // Update status & button in table
            const row = document.querySelector(`button[onclick="voidPayment(${paymentId})"]`).closest('tr');
            row.querySelectorAll('td').forEach((td, idx) => {
                // Status column (10th from left, 0-based)
                if (idx === 9) td.innerHTML = 'Voided';
                // Action column (11th from left)
                if (idx === 11) td.innerHTML = '<span class="text-red-400 font-semibold">Voided</span>';
            });
        } else {
            alert(data.message || 'Failed to void payment!');
        }
    })
    .catch(() => {
        alert('Failed to void payment!');
    });
}
document.getElementById('paymentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        }
    })
    .then(response => {
        if (response.redirected) {
            showToast('Payment added successfully', 'success');
            closePaymentModal();
            window.location.reload();
        } else {
            response.text().then(text => {
                showToast('Failed to add payment', 'error');
            });
        }
    })
    .catch(error => {
        showToast('Failed to add payment: ' + error.message, 'error');
    });
});
function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    const toastIcon = document.getElementById('toastIcon');
    const toastMessage = document.getElementById('toastMessage');
    if (type === 'success') {
        toastIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>';
        toast.classList.add('bg-green-500');
        toast.classList.remove('bg-red-500');
    } else {
        toastIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>';
        toast.classList.add('bg-red-500');
        toast.classList.remove('bg-green-500');
    }
    toastMessage.textContent = message;
    toast.classList.remove('translate-y-full', 'opacity-0');
    setTimeout(() => {
        toast.classList.add('translate-y-full', 'opacity-0');
    }, 3000);
}
</script>
@endsection
