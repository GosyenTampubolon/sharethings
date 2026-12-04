<?php

namespace App\Notifications;

use App\Models\Rental;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RentalReturnNotification extends Notification
{
    use Queueable;

    protected Rental $rental;
    protected string $type;

    public function __construct(Rental $rental, string $type)
    {
        $this->rental = $rental;
        $this->type = $type;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $itemName = $this->rental->item->name;

        if ($this->type === 'return_requested') {
            $message = 'Penyewa ' . $this->rental->renter->name
                . ' mengajukan pengembalian barang ' . $itemName . '.';
        } else {
            $message = 'Pengembalian barang ' . $itemName
                . ' telah dikonfirmasi. Penyewaan telah selesai.';
        }

        return [
            'message' => $message,
            'rental_id' => $this->rental->id,
            'item_name' => $itemName,
            'type' => $this->type,
            'url' => $this->type === 'return_requested'
                ? route('owner.rentals.index')
                : route('rentals.index'),
        ];
    }
}
