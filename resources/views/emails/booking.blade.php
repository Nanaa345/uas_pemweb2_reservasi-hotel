<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #ffffff;
        }
        .header {
            text-align: center;
            padding: 30px 0;
            border-bottom: 3px solid #2563eb;
        }
        .header h1 {
            margin: 0;
            color: #2563eb;
            font-size: 24px;
        }
        .content {
            padding: 30px 0;
        }
        .details {
            background-color: #f8fafc;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .details table {
            width: 100%;
            border-collapse: collapse;
        }
        .details td {
            padding: 8px 12px;
            font-size: 14px;
        }
        .details td:first-child {
            font-weight: 600;
            color: #64748b;
            width: 40%;
        }
        .footer {
            text-align: center;
            padding: 20px 0;
            border-top: 1px solid #e2e8f0;
            color: #94a3b8;
            font-size: 12px;
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-pending {
            background-color: #fef3c7;
            color: #d97706;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>E-Voucher Booking Hotel</h1>
            <p style="color: #64748b; margin-top: 8px;">{{ $booking->booking_code }}</p>
        </div>

        <div class="content">
            <p>Yth. <strong>{{ $booking->guest->name }}</strong>,</p>
            <p>Terima kasih telah melakukan reservasi di hotel kami. Berikut adalah detail pemesanan Anda:</p>

            <div class="details">
                <table>
                    <tr>
                        <td>Kode Booking</td>
                        <td><strong>{{ $booking->booking_code }}</strong></td>
                    </tr>
                    <tr>
                        <td>Nama Tamu</td>
                        <td>{{ $booking->guest->name }}</td>
                    </tr>
                    <tr>
                        <td>Check-in</td>
                        <td>{{ $booking->check_in_date->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td>Check-out</td>
                        <td>{{ $booking->check_out_date->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td>Status</td>
                        <td><span class="badge badge-pending">{{ ucfirst(str_replace('_', ' ', $booking->status)) }}</span></td>
                    </tr>
                    <tr>
                        <td>Total Harga</td>
                        <td><strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong></td>
                    </tr>
                </table>
            </div>

            <p>Silakan tunjukkan e-voucher PDF (terlampir) saat melakukan check-in di hotel.</p>
            <p>Terima kasih atas kepercayaan Anda.</p>
            <p>Salam hangat,<br><strong>Manajemen Hotel</strong></p>
        </div>

        <div class="footer">
            <p>Email ini dikirim secara otomatis. Mohon tidak membalas email ini.</p>
            <p>&copy; {{ date('Y') }} Sistem Reservasi Hotel. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
