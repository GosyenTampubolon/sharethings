<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    // Menampilkan halaman pembayaran
    public function show(Rental $rental)
    {
        abort_unless($rental->renter_id === auth()->id(), 403);

        abort_unless($rental->status === 'approved', 403);

        $rental->load('item', 'payment');

        return view('payments.show', compact('rental'));
    }

    // Mengunggah bukti transfer
    public function store(Request $request, Rental $rental)
    {
        abort_unless($rental->renter_id === auth()->id(), 403);

        abort_unless($rental->status === 'approved', 403);

        $payment = $rental->payment;

        if ($payment && $payment->status === 'verified') {
            return back()->withErrors([
                'payment' => 'Pembayaran ini sudah diverifikasi.'
            ]);
        }

        if ($payment && $payment->status === 'submitted') {
            return back()->withErrors([
                'payment' => 'Bukti pembayaran sedang menunggu verifikasi admin.'
            ]);
        }

        $validated = $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Hapus bukti lama jika penyewa mengunggah ulang
        if ($payment && $payment->payment_proof) {
            Storage::disk('public')->delete($payment->payment_proof);
        }

        // Simpan file bukti transfer
        $path = $request->file('payment_proof')
            ->store('payment-proofs', 'public');

        // Simpan data pembayaran
        Payment::updateOrCreate(
            ['rental_id' => $rental->id],
            [
                'payment_method' => 'bank_transfer',
                'amount' => $rental->total_amount,
                'payment_proof' => $path,
                'status' => 'submitted',
                'verified_by' => null,
                'verified_at' => null,
                'rejection_note' => null,
            ]
        );

        return redirect()
            ->route('payments.show', $rental->id)
            ->with('success', 'Bukti pembayaran berhasil diunggah dan menunggu verifikasi admin.');
    }
}