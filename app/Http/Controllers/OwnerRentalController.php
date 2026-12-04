<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Notifications\RentalStatusNotification;
use Illuminate\Http\Request;

class OwnerRentalController extends Controller
{
    // Menampilkan pengajuan penyewaan yang masuk
    public function index()
    {
        $rentals = Rental::with(['item', 'renter'])
            ->where('owner_id', auth()->id())
            ->latest()
            ->get();

        return view('owner.rentals.index', compact('rentals'));
    }

    // Menyetujui pengajuan
    public function approve(Rental $rental)
    {
        abort_unless($rental->owner_id === auth()->id(), 403);

        if ($rental->status !== 'pending') {
            return back()->withErrors([
                'rental' => 'Pengajuan ini sudah diproses.'
            ]);
        }

        // Periksa apakah ada penyewaan lain yang bentrok
        $hasConflict = Rental::where('item_id', $rental->item_id)
            ->where('id', '!=', $rental->id)
            ->whereIn('status', [
                'approved',
                'paid',
                'borrowed',
                'return_requested'
            ])
            ->whereDate('start_date', '<=', $rental->end_date)
            ->whereDate('end_date', '>=', $rental->start_date)
            ->exists();

        if ($hasConflict) {
            return back()->withErrors([
                'rental' => 'Tanggal penyewaan berbenturan dengan pengajuan lain yang sudah disetujui.'
            ]);
        }

        $rental->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        // Kirim notifikasi kepada penyewa
        $rental->renter->notify(
            new RentalStatusNotification($rental, 'approved')
        );

        return back()->with('success', 'Pengajuan penyewaan berhasil disetujui!');
    }

    // Menolak pengajuan
    public function reject(Request $request, Rental $rental)
    {
        abort_unless($rental->owner_id === auth()->id(), 403);

        if ($rental->status !== 'pending') {
            return back()->withErrors([
                'rental' => 'Pengajuan ini sudah diproses.'
            ]);
        }

        $validated = $request->validate([
            'owner_note' => 'required|string|max:1000',
        ]);

        $rental->update([
            'status' => 'rejected',
            'owner_note' => $validated['owner_note'],
        ]);

        // Kirim notifikasi kepada penyewa
        $rental->renter->notify(
            new RentalStatusNotification($rental, 'rejected')
        );

        return back()->with('success', 'Pengajuan penyewaan berhasil ditolak.');
    }
}
