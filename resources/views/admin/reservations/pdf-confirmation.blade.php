<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Eventease</title>
    <link rel="icon" type="image/png" href="/images/eventease-logo.png">
    <style>
        @page { size: A4; margin: 32px 24px 32px 24px; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #222;
            margin: 0;
            padding: 0;
            background: #f7f9fb;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
            padding: 32px 32px 24px 32px;
            min-height: 1000px;
        }
        .header {
            text-align: center;
            margin-bottom: 28px;
        }
        .logo {
            max-width: 110px;
            margin-bottom: 8px;
        }
        .title {
            font-size: 28px;
            font-weight: 700;
            color: #1a365d;
            margin-bottom: 2px;
            letter-spacing: 1px;
        }
        .subtitle {
            font-size: 15px;
            color: #4a5568;
            margin-bottom: 8px;
        }
        .thanks {
            font-size: 16px;
            color: #1a365d;
            font-weight: 600;
            margin: 18px 0 8px 0;
            text-align: center;
        }
        .instructions {
            font-size: 13px;
            color: #444;
            margin-bottom: 18px;
            text-align: center;
        }
        .section {
            margin-bottom: 18px;
        }
        .section-title {
            font-size: 17px;
            font-weight: 600;
            color: #1a365d;
            margin-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 3px;
            letter-spacing: 0.5px;
        }
        .info-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 6px;
            background: #f6faff;
            border-radius: 10px;
            margin-bottom: 0;
            font-size: 15px;
        }
        .info-table td {
            padding: 2px 8px 2px 0;
            vertical-align: middle;
        }
        .info-label {
            color: #4a5568;
            font-weight: 500;
            text-align: right;
            width: 140px;
            letter-spacing: 0.2px;
        }
        .info-colon {
            color: #b5b5b5;
            font-weight: 600;
            width: 10px;
            text-align: center;
            padding: 0 2px;
        }
        .info-value {
            color: #222;
            font-weight: 600;
            text-align: left;
            padding-left: 2px;
        }
        .status {
            display: inline-block;
            padding: 4px 16px;
            border-radius: 16px;
            font-size: 14px;
            font-weight: 600;
        }
        .status-confirmed {
            background: #e6ffe6;
            color: #1a7f37;
        }
        .status-tentative {
            background: #fffbe6;
            color: #b08900;
        }
        .status-cancelled {
            background: #ffeaea;
            color: #d32f2f;
        }
        .info-row {
            border-bottom: 1px solid #e2e8f0;
        }
        .info-table tr:last-child td {
            border-bottom: none;
        }
        .info-flex {
            display: flex;
            gap: 32px;
            flex-wrap: wrap;
        }
        .info-half {
            flex: 1 1 320px;
            min-width: 280px;
        }
        .payment-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background: #f8fafc;
            border-radius: 8px;
            overflow: hidden;
            font-size: 14px;
        }
        .payment-table th,
        .payment-table td {
            border: 1px solid #e2e8f0;
            padding: 8px 6px;
            text-align: left;
        }
        .payment-table th {
            background: #e2e8f0;
            font-weight: 600;
            color: #1a365d;
        }
        .footer {
            margin-top: 32px;
            text-align: center;
            font-size: 13px;
            color: #4a5568;
        }
        .contact {
            margin-top: 14px;
            font-size: 13px;
            color: #4a5568;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ public_path('images/logo.png') }}" alt="Logo" class="logo">
            <div class="title">Reservation Confirmation</div>
            <div class="subtitle">EventEase Reservation System</div>
        </div>

        <div class="thanks">Thank you for your reservation!</div>
        <div class="instructions">
            Please present this confirmation letter upon check-in.<br>
            If you have any questions, feel free to contact us.
        </div>

        <div class="info-flex">
            <div class="info-half section">
                <div class="section-title">Reservation Information</div>
                <table class="info-table">
                    <tr><td class="info-label">Reservation ID</td><td class="info-colon">:</td><td class="info-value">{{ $reservation->id }}</td></tr>
                    <tr><td class="info-label">Guest Name</td><td class="info-colon">:</td><td class="info-value">{{ $reservation->guest->name }}</td></tr>
                    <tr><td class="info-label">Event</td><td class="info-colon">:</td><td class="info-value">{{ $reservation->event->name }}</td></tr>
                    <tr><td class="info-label">Arrival Date</td><td class="info-colon">:</td><td class="info-value">{{ $reservation->arrival_date ? \Carbon\Carbon::parse($reservation->arrival_date)->format('d M Y') : '-' }}</td></tr>
                    <tr><td class="info-label">Departure Date</td><td class="info-colon">:</td><td class="info-value">{{ $reservation->departure_date ? \Carbon\Carbon::parse($reservation->departure_date)->format('d M Y') : '-' }}</td></tr>
                    <tr><td class="info-label">Status</td><td class="info-colon">:</td><td class="info-value"><span class="status status-{{ $reservation->status }}">{{ ucfirst($reservation->status) }}</span></td></tr>
                </table>
            </div>
            <div class="info-half section">
                <div class="section-title">Payment Information</div>
                <table class="info-table">
                    <tr><td class="info-label">Total Amount</td><td class="info-colon">:</td><td class="info-value">Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</td></tr>
                    <tr><td class="info-label">Total Paid</td><td class="info-colon">:</td><td class="info-value" style="color:#1a7f37">Rp {{ number_format($reservation->payments->sum('amount'), 0, ',', '.') }}</td></tr>
                    <tr><td class="info-label">Balance</td><td class="info-colon">:</td><td class="info-value" style="color:#b08900">Rp {{ number_format($reservation->total_amount - $reservation->payments->sum('amount'), 0, ',', '.') }}</td></tr>
                </table>
            </div>
        </div>

        <div class="section">
            <div class="section-title">Payment History</div>
            <table class="payment-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Method</th>
                        <th>Amount</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reservation->payments as $payment)
                    <tr>
                        <td>{{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d M Y H:i') : '-' }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                        <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td>{{ $payment->notes ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="footer">
            <div class="contact">
                <strong>Hotel EventEase</strong><br>
                Jl. Contoh No. 123, Jakarta<br>
                Tel: (021) 123-4567 &nbsp;|&nbsp; Email: info@eventease.com
            </div>
            <p style="margin-top:10px;">This is a computer-generated document. No signature is required.<br>
            Generated on {{ now()->format('d M Y H:i:s') }}</p>
        </div>
    </div>
</body>
</html>
