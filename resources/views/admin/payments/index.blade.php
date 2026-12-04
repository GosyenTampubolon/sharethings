
@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran')

@section('content')

<style>
    .payment-header {
        margin-bottom: 25px;
    }

    .payment-header h1 {
        font-size: 28px;
        margin-bottom: 8px;
    }

    .payment-header p {
        color: #6b7280;
    }

    .payment-admin-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 20px;
    }

    .payment-admin-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .payment-admin-top h3 {
        margin: 0;
        font-size: 18px;
    }

    .payment-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .badge-submitted {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-verified {
        background: #dcfce7;
        color: #166534;
    }

    .badge-rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .badge-unpaid {
        background: #f3f4f6;
        color: #374151;
    }

    .payment-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
        margin-bottom: 22px;
    }

    .payment-info {
        background: #f9fafb;
        padding: 15px;
        border-radius: 8px;
    }

    .payment-info small {
        display: block;
        color: #6b7280;
        margin-bottom: 7px;
    }

    .payment-info strong {
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .payment-amount {
        color: #16a34a;
        font-size: 18px !important;
    }

    .payment-proof {
        margin-bottom: 20px;
    }

    .payment-proof h4 {
        margin-bottom: 12px;
    }

    .payment-proof img {
        display: block;
        width: 100%;
        max-width: 350px;
        max-height: 350px;
        object-fit: contain;
        border: 1px solid #e5e7eb;
        border-radius: 9px;
        background: #f9fafb;
    }

    .payment-proof a {
        display: inline-block;
    }

    .rejection-info {
        background: #fef2f2;
        color: #991b1b;
        padding: 13px;
        border-radius: 8px;
        font-size: 14px;
        margin-bottom: 18px;
    }

    .payment-actions {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        align-items: flex-start;
        border-top: 1px solid #e5e7eb;
        padding-top: 20px;
    }

    .payment-reject-form {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
    }

    .payment-reject-form input {
        padding: 10px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        min-width: 220px;
    }

    .btn-danger {
        background: #dc2626;
    }

    .btn-danger:hover {
        background: #b91c1c;
    }

    .empty-payment {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 40px 20px;
        text-align: center;
        color: #6b7280;
    }

    @media(max-width: 500px) {
        .payment-admin-card {
            padding: 17px;
        }

        .payment-header h1 {
            font-size: 24px;
        }

        .payment-reject-form {
            width: 100%;
        }

        .payment-reject-form input {
            width: 100%;
            min-width: 0;
        }
    }
</style>

<div class="payment-header">
    <h1>💳 Verifikasi Pembayaran</h1>
    <p>Periksa bukti transfer dari penyewa dan tentukan status pembayarannya.</p>
</div>

@if ($payments->isEmpty())

    <div class="empty-payment">
        <div style="font-size: 40px; margin-bottom: 12px;">📭</div>
        <h3 style="color: #374151;">Belum Ada Pembayaran</h3>
        <p>Belum ada data pembayaran yang dapat ditampilkan.</p>
    </div>

@else

    @foreach ($payments as $payment)

        <div class="payment-admin-card">

            <div class="payment-admin-top">
                <h3>Pembayaran #{{ $payment->id }}</h3>

                @php
                    $statusClass = match ($payment->status) {
                        'submitted' => 'badge-submitted',
                        'verified' => 'badge-verified',
                        'rejected' => 'badge-rejected',
                        default => 'badge-unpaid',
                    };
                @endphp

                <span class="payment-badge {{ $statusClass }}">
                    {{ ucfirst($payment->status) }}
                </span>
            </div>

            <div class="payment-info-grid">

                <div class="payment-info">
                    <small>Barang</small>
                    <strong>{{ $payment->rental->item->name }}</strong>
                </div>

                <div class="payment-info">
                    <small>Penyewa</small>
                    <strong>{{ $payment->rental->renter->name }}</strong>
                </div>

                <div class="payment-info">
                    <small>Total Pembayaran</small>
                    <strong class="payment-amount">
                        Rp{{ number_format($payment->amount, 0, ',', '.') }}
                    </strong>
                </div>

            </div>

            <div class="payment-proof">

                <h4>📷 Bukti Transfer</h4>

                @if ($payment->payment_proof)

                    <a href="{{ asset('storage/' . $payment->payment_proof) }}" target="_blank">
                        <img
                            src="{{ asset('storage/' . $payment->payment_proof) }}"
                            alt="Bukti pembayaran #{{ $payment->id }}"
                        >
                    </a>

                    <p style="font-size: 12px; color: #6b7280; margin-top: 8px;">
                        Klik gambar untuk melihat ukuran penuh.
                    </p>

                @else

                    <p style="color: #6b7280;">
                        Bukti transfer belum tersedia.
                    </p>

                @endif

            </div>

            @if ($payment->rejection_note)

                <div class="rejection-info">
                    <strong>Alasan Penolakan:</strong>
                    <p style="margin: 7px 0 0;">
                        {{ $payment->rejection_note }}
                    </p>
                </div>

            @endif

            @if ($payment->status === 'submitted')

                <div class="payment-actions">

                    <form
                        action="{{ route('admin.payments.approve', $payment) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menyetujui pembayaran ini?')"
                    >
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn">
                            ✓ Setujui Pembayaran
                        </button>
                    </form>

                    <form
                        action="{{ route('admin.payments.reject', $payment) }}"
                        method="POST"
                        class="payment-reject-form"
                        onsubmit="return confirm('Yakin ingin menolak pembayaran ini?')"
                    >
                        @csrf
                        @method('PATCH')

                        <input
                            type="text"
                            name="rejection_note"
                            placeholder="Masukkan alasan penolakan"
                            required
                            maxlength="1000"
                        >

                        <button type="submit" class="btn btn-danger">
                            ✕ Tolak Pembayaran
                        </button>
                    </form>

                </div>

            @endif

        </div>

    @endforeach

    @if (method_exists($payments, 'links'))
        <div style="margin-top: 20px;">
            {{ $payments->links() }}
        </div>
    @endif

@endif

@endsection
