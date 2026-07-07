<?php

namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class BookingsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function collection()
    {
        return Booking::with(['guest', 'rooms', 'user'])->orderBy('created_at', 'desc')->get();
    }

    public function map($booking): array
    {
        return [
            $booking->booking_code,
            $booking->guest->name ?? '-',
            $booking->guest->nik ?? '-',
            $booking->rooms->pluck('room_number')->join(', '),
            optional($booking->check_in_date)->format('d/m/Y'),
            optional($booking->check_out_date)->format('d/m/Y'),
            'Rp ' . number_format((float) $booking->total_price, 0, ',', '.'),
            ucfirst(str_replace('_', ' ', $booking->status)),
            $booking->user->name ?? '-',
            ucfirst($booking->user->role ?? '-'),
            optional($booking->created_at)->format('d/m/Y H:i'),
        ];
    }

    public function headings(): array
    {
        return [
            'Kode Booking',
            'Tamu',
            'NIK',
            'Kamar',
            'Check In',
            'Check Out',
            'Total Harga',
            'Status',
            'Petugas',
            'Role Petugas',
            'Dibuat',
        ];
    }
}
