<?php

namespace App\Http\Controllers;

use App\Models\Item;

class ItemDetailController extends Controller
{
    public function show(Item $item)
    {
        // Barang yang tidak aktif tidak bisa dilihat
        abort_unless($item->status === 'active', 404);

        // Ambil informasi barang, pemilik, kategori, dan gambar
        $item->load([
            'owner',
            'category',
            'images',
        ]);

        // Ambil semua ulasan yang diterima pemilik barang
        $ownerReviews = $item->owner
            ->reviewsReceived()
            ->with('reviewer')
            ->latest()
            ->get();

        // Hitung rata-rata rating pemilik
        $averageRating = $item->owner
            ->reviewsReceived()
            ->avg('rating');

        return view('items.show', compact(
            'item',
            'ownerReviews',
            'averageRating'
        ));
    }
}
