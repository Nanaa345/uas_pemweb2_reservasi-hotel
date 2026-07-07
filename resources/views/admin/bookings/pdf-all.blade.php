<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Reservasi Hotel</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
        }
        h1 {
            text-align: center;
            font-size: 18px;
            margin-bottom: 5px;
        }
        .subtitle {
            text-align: center;
            color: #666;
            font-size: 11px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background: #2563eb;
            color: #fff;
            padding: 8px 10px;
            text-align: left;
            font-size: 11px;
        }
        td {
            padding: 7px 10px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 11px;
        }
        tr:nth-child(even) {
            background: #f9fafb;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 10px;
            color: #999;
        }
        .status-pending { color: #f59e0b; }
        .status-checked_in { color: #10b981; }
        .status-checked_out { color: #6b7280; }
    </style>
</head>
<body>
    <h1>Laporan Reservasi Hotel</h1>
    <p class="subtitle">Periode: {{ now()->format('d F Y') }}</p>
    <p class="subtitle">Dicetak oleh: {{ auth()->user()->name ?? 'Sistem' }}{{ auth()->user()->role ? ' (' . ucfirst(auth()->user()->role) . ')' : '' }}</p>

    <table>
        <thead>
            <tr>
                <th>Kode Booking</th>
                <th>Tamu</th>
                <th>Kamar</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th class="text-right">Total Harga</th>
                <th class="text-center">Status</th>
                <th>Petugas</th>
                <th>Role Petugas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $booking)
            <tr>
                <td>{{ $booking->booking_code }}</td>
                <td>{{ $booking->guest->name ?? '-' }}</td>
                <td>
                    @foreach($booking->rooms as $room)
                        {{ $room->room_number }}@if(!$loop->last), @endif
                    @endforeach
                </td>
                <td>{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d/m/Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($booking->check_out_date)->format('d/m/Y') }}</td>
                <td class="text-right">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                <td class="text-center">
                    @if($booking->status === 'pending')
                        <span class="status-pending">Pending</span>
                    @elseif($booking->status === 'checked_in')
                        <span class="status-checked_in">Check In</span>
                    @else
                        <span class="status-checked_out">Check Out</span>
                    @endif
                </td>
                <td>{{ $booking->user->name ?? '-' }}</td>
                <td>{{ ucfirst($booking->user->role ?? '-') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center" style="padding: 20px; color: #999;">Tidak ada data reservasi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada {{ now()->format('d F Y H:i:s') }} oleh {{ auth()->user()->name ?? 'Sistem' }}{{ auth()->user()->role ? ' (' . ucfirst(auth()->user()->role) . ')' : '' }}
    </div>
</body>
</html>
