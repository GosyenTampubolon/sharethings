<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Notifications\RentalReturnNotification;

class RentalProcessController extends Controller
{
    // Pemilik mengonfirmasi barang sudah diserahkan
    public function handover(Rental $rental)
    {
        abort_unless($rental->owner_id === auth()->id(), 403);

        if ($rental->status !== 'paid') {
            return back()->withErrors([
                'rental' => 'Barang hanya bisa diserahkan setelah pembayaran diverifikasi.',
            ]);
        }

        $rental->update([
            'status' => 'borrowed',
            'borrowed_at' => now(),
        ]);

        return back()->with(
            'success',
            'Serah terima barang berhasil dikonfirmasi!'
        );
    }

    // Penyewa mengajukan pengembalian barang
    public function requestReturn(Rental $rental)
    {
        abort_unless($rental->renter_id === auth()->id(), 403);

        if ($rental->status !== 'borrowed') {
            return back()->withErrors([
                'rental' => 'Pengembalian hanya bisa diajukan saat barang sedang disewa.',
            ]);
        }

        $rental->update([
            'status' => 'return_requested',
            'return_requested_at' => now(),
        ]);

        $rental->owner->notify(
            new RentalReturnNotification($rental, 'return_requested')
        );

        return back()->with(
            'success',
            'Pengajuan pengembalian barang berhasil dikirim!'
        );
    }

    // Pemilik mengonfirmasi barang sudah dikembalikan
    public function confirmReturn(Rental $rental)
    {
        abort_unless($rental->owner_id === auth()->id(), 403);

        if ($rental->status !== 'return_requested') {
            return back()->withErrors([
                'rental' => 'Belum ada pengajuan pengembalian yang perlu dikonfirmasi.',
            ]);
        }

        $rental->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        $rental->renter->notify(
            new RentalReturnNotification($rental, 'completed')
        );

        return back()->with(
            'success',
            'Pengembalian berhasil dikonfirmasi. Penyewaan telah selesai!'
        );
    }
}
