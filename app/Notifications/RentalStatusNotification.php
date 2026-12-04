<?php

namespace App\Notifications;

use App\Models\Rental;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RentalStatusNotification extends Notification
{
    use Queueable;

    protected Rental $rental;
    protected string $status;

    public function __construct(Rental $rental, string $status)
    {
        $this->rental = $rental;
        $this->status = $status;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $message = $this->status === 'approved'
            ? 'Pengajuan penyewaan barang ' . $this->rental->item->name . ' telah disetujui pemilik.'
            : 'Pengajuan penyewaan barang ' . $this->rental->item->name . ' telah ditolak pemilik.';

        return [
            'message' => $message,
            'rental_id' => $this->rental->id,
            'item_name' => $this->rental->item->name,
            'status' => $this->status,
            'url' => route('rentals.index'),
        ];
    }
}
