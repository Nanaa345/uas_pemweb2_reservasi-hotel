<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>E-Voucher - {{ $booking->booking_code }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .container {
            max-width: 750px;
            margin: 0 auto;
            padding: 40px;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #2563eb;
            font-size: 28px;
            margin: 0;
        }
        .header p {
            color: #64748b;
            font-size: 14px;
            margin-top: 5px;
        }
        .section {
            margin-bottom: 25px;
        }
        .section h2 {
            font-size: 16px;
            color: #2563eb;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table td {
            padding: 6px 10px;
            font-size: 13px;
        }
        table td:first-child {
            font-weight: 600;
            color: #64748b;
            width: 35%;
        }
        .room-item {
            background: #f8fafc;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 8px;
        }
        .room-item .room-number {
            font-weight: 600;
            font-size: 14px;
        }
        .room-item .room-type {
            color: #64748b;
            font-size: 12px;
        }
        .room-item .room-price {
            float: right;
            font-weight: 600;
            color: #2563eb;
        }
        .total {
            text-align: right;
            padding: 15px 0;
            border-top: 2px solid #2563eb;
            margin-top: 15px;
        }
        .total span {
            font-size: 18px;
            font-weight: 700;
            color: #2563eb;
        }
        .qr-section {
            text-align: center;
            margin: 30px 0;
            padding: 20px;
            border: 2px dashed #e2e8f0;
            border-radius: 8px;
        }
        .qr-section p {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 10px;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            background: #fef3c7;
            color: #d97706;
        }
        .footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            font-size: 11px;
            color: #94a3b8;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>E-Voucher Booking</h1>
            <p>Sistem Reservasi Hotel</p>
            <p style="font-size: 18px; font-weight: 700; color: #333; margin-top: 10px;">{{ $booking->booking_code }}</p>
        </div>

        <div class="section">
            <h2>Informasi Tamu</h2>
            <table>
                <tr>
                    <td>Nama Tamu</td>
                    <td><strong>{{ $booking->guest->name }}</strong></td>
                </tr>
                <tr>
                    <td>NIK</td>
                    <td>{{ $booking->guest->nik }}</td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>{{ $booking->guest->email }}</td>
                </tr>
                <tr>
                    <td>Telepon</td>
                    <td>{{ $booking->guest->phone }}</td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>{{ $booking->guest->address }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <h2>Detail Pemesanan</h2>
            <table>
                <tr>
                    <td>Kode Booking</td>
                    <td><strong>{{ $booking->booking_code }}</strong></td>
                </tr>
                <tr>
                    <td>Check In</td>
                    <td>{{ $booking->check_in_date->format('d F Y') }}</td>
                </tr>
                <tr>
                    <td>Check Out</td>
                    <td>{{ $booking->check_out_date->format('d F Y') }}</td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td><span class="status-badge">{{ ucfirst(str_replace('_', ' ', $booking->status)) }}</span></td>
                </tr>
            </table>
        </div>

        <div class="section">
            <h2>Kamar yang Dipesan</h2>
            @foreach($booking->rooms as $room)
            <div class="room-item">
                <span class="room-number">Kamar {{ $room->room_number }}</span>
                <span class="room-type">{{ $room->roomType->name }}</span>
                <span class="room-price">Rp {{ number_format($room->roomType->price, 0, ',', '.') }}/malam</span>
            </div>
            @endforeach

            <div class="total">
                <span>Total: Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="qr-section">
            {!! $qrCodeSvg !!}
            <p>Scan QR Code untuk verifikasi check-in</p>
        </div>

        <div class="footer">
            <p>Dicetak pada: {{ now()->format('d F Y H:i:s') }}</p>
            <p>Sistem Reservasi Hotel &copy; {{ date('Y') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
