<?php

namespace App\Notifications;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PaymentStatusNotification extends Notification
{
    use Queueable;

    protected Payment $payment;

    public function __construct(Payment $payment)
    {
        $this->payment = $payment;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $rental = $this->payment->rental;
        $itemName = $rental->item->name;

        if ($this->payment->status === 'verified') {
            $message = 'Pembayaran penyewaan barang ' . $itemName
                . ' berhasil diverifikasi. Kamu sudah bisa menunggu proses serah terima barang.';
        } else {
            $message = 'Pembayaran penyewaan barang ' . $itemName
                . ' ditolak. Silakan periksa alasan penolakan dan unggah ulang bukti pembayaran.';
        }

        return [
            'message' => $message,
            'rental_id' => $rental->id,
            'item_name' => $itemName,
            'status' => $this->payment->status,
            'rejection_note' => $this->payment->rejection_note,
            'url' => route('rentals.index'),
        ];
    }
}
