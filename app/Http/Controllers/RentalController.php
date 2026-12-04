<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Rental;
use App\Notifications\RentalRequestNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RentalController extends Controller
{
    public function store(Request $request, Item $item)
    {
        // Pastikan barang masih aktif
        if ($item->status !== 'active') {
            return back()->withErrors([
                'rental' => 'Barang ini sedang tidak tersedia.',
            ]);
        }

        // Pemilik tidak boleh menyewa barang sendiri
        if ($item->user_id === auth()->id()) {
            return back()->withErrors([
                'rental' => 'Kamu tidak bisa menyewa barang milik sendiri.',
            ]);
        }

        // Validasi data pengajuan
        $validated = $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'purpose' => 'nullable|string|max:1000',
        ]);

        // Hitung durasi penyewaan
        $startDate = \Carbon\Carbon::parse($validated['start_date']);
        $endDate = \Carbon\Carbon::parse($validated['end_date']);

        $duration = (int) $startDate->diffInDays($endDate) + 1;

        // Hitung biaya
        $subtotal = $duration * $item->price_per_day;
        $deposit = $item->deposit_amount;
        $total = $subtotal + $deposit;

        // Periksa apakah jadwal bertabrakan
        $hasConflict = Rental::where('item_id', $item->id)
            ->whereIn('status', [
                'approved',
                'paid',
                'borrowed',
                'return_requested',
            ])
            ->whereDate('start_date', '<=', $validated['end_date'])
            ->whereDate('end_date', '>=', $validated['start_date'])
            ->exists();

        if ($hasConflict) {
            return back()->withErrors([
                'rental' => 'Barang sudah memiliki jadwal penyewaan pada tanggal tersebut.',
            ]);
        }

        // Simpan pengajuan penyewaan
        $rental = Rental::create([
            'item_id' => $item->id,
            'renter_id' => auth()->id(),
            'owner_id' => $item->user_id,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'duration_days' => $duration,
            'price_per_day' => $item->price_per_day,
            'subtotal' => $subtotal,
            'deposit_amount' => $deposit,
            'total_amount' => $total,
            'purpose' => $validated['purpose'] ?? null,
            'status' => 'pending',
        ]);

        // Kirim notifikasi kepada pemilik barang
        $item->owner->notify(
            new RentalRequestNotification($rental)
        );

        return redirect()
            ->route('rentals.index')
            ->with('success', 'Pengajuan penyewaan berhasil dikirim!');
    }
}
