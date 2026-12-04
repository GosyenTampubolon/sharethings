<?php

namespace App\Notifications;

use App\Models\Rental;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RentalRequestNotification extends Notification
{
    use Queueable;

    protected $rental;

    public function __construct(Rental $rental)
    {
        $this->rental = $rental;
    }

    // Notifikasi disimpan ke database
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    // Data yang disimpan dalam tabel notifications
    public function toDatabase(object $notifiable): array
    {
        return [
            'message' => 'Ada pengajuan penyewaan baru untuk barang '
                . $this->rental->item->name,

            'rental_id' => $this->rental->id,

            'item_name' => $this->rental->item->name,

            'renter_name' => $this->rental->renter->name,

            'start_date' => $this->rental->start_date->format('d-m-Y'),

            'end_date' => $this->rental->end_date->format('d-m-Y'),

            'url' => route('owner.rentals.index'),
        ];
    }
}
