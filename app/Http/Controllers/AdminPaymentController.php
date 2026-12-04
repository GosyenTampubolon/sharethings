<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Notifications\PaymentStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPaymentController extends Controller
{
    // Menampilkan daftar pembayaran
    public function index()
    {
        $payments = Payment::with([
            'rental.item',
            'rental.renter',
        ])
            ->latest()
            ->get();

        return view('admin.payments.index', compact('payments'));
    }

    // Menyetujui pembayaran
    public function approve(Payment $payment)
    {
        if ($payment->status !== 'submitted') {
            return back()->withErrors([
                'payment' => 'Pembayaran ini sudah diproses atau belum diajukan.',
            ]);
        }

        DB::transaction(function () use ($payment) {
            $payment->update([
                'status' => 'verified',
                'verified_by' => auth()->id(),
                'verified_at' => now(),
                'rejection_note' => null,
            ]);

            $payment->rental()->update([
                'status' => 'paid',
            ]);
        });

        // Kirim notifikasi kepada penyewa
        $payment->rental->renter->notify(
            new PaymentStatusNotification($payment)
        );

        return back()->with(
            'success',
            'Pembayaran berhasil diverifikasi!'
        );
    }

    // Menolak pembayaran
    public function reject(Request $request, Payment $payment)
    {
        if ($payment->status !== 'submitted') {
            return back()->withErrors([
                'payment' => 'Pembayaran ini sudah diproses atau belum diajukan.',
            ]);
        }

        $validated = $request->validate([
            'rejection_note' => 'required|string|max:1000',
        ]);

        $payment->update([
            'status' => 'rejected',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'rejection_note' => $validated['rejection_note'],
        ]);

        // Kirim notifikasi kepada penyewa
        $payment->rental->renter->notify(
            new PaymentStatusNotification($payment)
        );

        return back()->with(
            'success',
            'Pembayaran berhasil ditolak.'
        );
    }
}
