<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Menyimpan review dari penyewa
    public function store(Request $request, Rental $rental)
    {
        // Pastikan yang memberikan review adalah penyewa
        abort_unless($rental->renter_id === auth()->id(), 403);

        // Review hanya boleh diberikan setelah penyewaan selesai
        if ($rental->status !== 'completed') {
            return back()->withErrors([
                'review' => 'Kamu hanya bisa memberikan ulasan setelah penyewaan selesai.',
            ]);
        }

        // Pastikan satu transaksi hanya memiliki satu review dari penyewa
        if (Review::where('rental_id', $rental->id)
            ->where('reviewer_id', auth()->id())
            ->exists()) {
            return back()->withErrors([
                'review' => 'Kamu sudah memberikan ulasan untuk penyewaan ini.',
            ]);
        }

        // Validasi input
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Simpan review
        Review::create([
            'rental_id' => $rental->id,
            'reviewer_id' => auth()->id(),
            'reviewed_user_id' => $rental->owner_id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return back()->with(
            'success',
            'Terima kasih! Rating dan ulasan berhasil dikirim.'
        );
    }
}
