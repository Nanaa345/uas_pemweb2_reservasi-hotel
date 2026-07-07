<?php

namespace App\Mail;

use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BookingMail extends Mailable
{
    use Queueable, SerializesModels;

    public Booking $booking;
    public string $qrCodeSvg;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
        $this->booking->load(['guest', 'user', 'rooms.roomType']);

        $this->qrCodeSvg = QrCode::format('svg')
            ->size(200)
            ->errorCorrection('M')
            ->generate(route('admin.bookings.show', $booking));
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'E-Voucher Booking - ' . $this->booking->booking_code,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking',
        );
    }

    public function attachments(): array
    {
        $pdf = Pdf::loadView('admin.bookings.pdf', [
            'booking' => $this->booking,
            'qrCodeSvg' => $this->qrCodeSvg,
        ]);

        return [
            Attachment::fromData(
                fn() => $pdf->output(),
                'booking-' . $this->booking->booking_code . '.pdf'
            )->withMime('application/pdf'),
        ];
    }
}
