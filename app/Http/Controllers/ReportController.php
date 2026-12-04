<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request, Item $item)
    {
        // Pastikan pengguna tidak melaporkan barang miliknya sendiri
        if ($item->user_id === auth()->id()) {
            return back()->withErrors([
                'report' => 'Kamu tidak bisa melaporkan barang milik sendiri.',
            ]);
        }

        // Validasi laporan
        $validated = $request->validate([
            'reason' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
        ]);

        // Simpan laporan ke database
        Report::create([
            'reporter_id' => auth()->id(),
            'reported_user_id' => $item->user_id,
            'item_id' => $item->id,
            'reason' => $validated['reason'],
            'description' => $validated['description'],
            'status' => 'pending',
        ]);

        return back()->with(
            'success',
            'Laporan berhasil dikirim. Admin akan memeriksanya.'
        );
    }
}
