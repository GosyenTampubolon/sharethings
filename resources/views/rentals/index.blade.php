
@extends('layouts.app')

@section('title', 'Penyewaan Saya - ShareThings')

@section('content')

<style>
    .rental-header {
        margin-bottom: 28px;
    }

    .rental-header h1 {
        font-size: 28px;
        margin-bottom: 8px;
    }

    .rental-header p {
        color: #6b7280;
        font-size: 14px;
    }

    .rental-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 20px;
    }

    .rental-card h3 {
        font-size: 19px;
        margin-bottom: 18px;
    }

    .rental-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 14px;
        margin-bottom: 18px;
    }

    .info-box {
        background: #f9fafb;
        padding: 13px;
        border-radius: 8px;
    }

    .info-box small {
        display: block;
        color: #6b7280;
        margin-bottom: 6px;
    }

    .info-box strong {
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .rental-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        margin: 8px 0 15px;
    }

    .status-pending { background: #fef3c7; color: #92400e; }
    .status-approved, .status-paid { background: #dbeafe; color: #1e40af; }
    .status-borrowed { background: #ede9fe; color: #6b21a8; }
    .status-completed { background: #dcfce7; color: #166534; }
    .status-rejected, .status-cancelled { background: #fee2e2; color: #991b1b; }
    .status-return_requested { background: #ffedd5; color: #9a3412; }

    .rental-action {
        margin-top: 18px;
        padding-top: 18px;
        border-top: 1px solid #e5e7eb;
    }

    .review-box {
        background: #f0fdf4;
        padding: 18px;
        border-radius: 10px;
        margin-top: 15px;
    }

    .review-form {
        margin-top: 18px;
    }

    .review-form label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .review-form select,
    .review-form textarea {
        display: block;
        width: 100%;
        padding: 11px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        font-family: inherit;
        margin-bottom: 15px;
    }

    .empty-rentals {
        background: white;
        padding: 50px 20px;
        text-align: center;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
    }

    @media(max-width: 500px) {
        .rental-card { padding: 17px; }
        .rental-header h1 { font-size: 24px; }
    }
</style>

<div class="rental-header">
    <h1>🛒 Penyewaan Saya</h1>
    <p>Pantau seluruh transaksi barang yang pernah atau sedang kamu sewa.</p>
</div>

@forelse ($rentals as $rental)

    <div class="rental-card">

        <h3>{{ $rental->item->name }}</h3>

        <div class="rental-info">

            <div class="info-box">
                <small>Pemilik Barang</small>
                <strong>{{ $rental->item->owner->name }}</strong>
            </div>

            <div class="info-box">
                <small>Tanggal Penyewaan</small>
                <strong>
                    {{ $rental->start_date->format('d M Y') }}
                    – {{ $rental->end_date->format('d M Y') }}
                </strong>
            </div>

            <div class="info-box">
                <small>Durasi</small>
                <strong>{{ $rental->duration_days }} hari</strong>
            </div>

            <div class="info-box">
                <small>Total Pembayaran</small>
                <strong style="color: #16a34a;">
                    Rp{{ number_format($rental->total_amount, 0, ',', '.') }}
                </strong>
            </div>

        </div>

        <strong style="font-size: 14px;">Status Penyewaan</strong>
        <br>

        <span class="rental-status status-{{ $rental->status }}">
            {{ ucfirst(str_replace('_', ' ', $rental->status)) }}
        </span>

        <div class="rental-action">

            @if ($rental->status === 'approved')

                <p style="font-size: 14px; margin-bottom: 15px;">
                    Pemilik sudah menyetujui penyewaan. Silakan lakukan pembayaran.
                </p>

                <a href="{{ route('payments.show', $rental) }}" class="btn">
                    💳 Lakukan Pembayaran
                </a>

            @elseif ($rental->status === 'borrowed')

                <p style="font-size: 14px; margin-bottom: 15px;">
                    Barang sedang kamu sewa. Jika sudah selesai, ajukan pengembalian.
                </p>

                <form action="{{ route('rentals.requestReturn', $rental) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn"
                        onclick="return confirm('Yakin ingin mengajukan pengembalian barang?')">
                        📦 Ajukan Pengembalian
                    </button>
                </form>

            @elseif ($rental->status === 'return_requested')

                <p style="color: #9a3412; font-size: 14px;">
                    Pengajuan pengembalian sudah dikirim. Menunggu konfirmasi pemilik.
                </p>

            @elseif ($rental->status === 'completed')

                <p style="color: #16a34a; font-size: 14px;">
                    ✓ Penyewaan telah selesai.
                </p>

                @php
                    $myReview = $rental->reviews->firstWhere(
                        'reviewer_id',
                        auth()->id()
                    );
                @endphp

                @if ($myReview)

                    <div class="review-box">
                        <h4>⭐ Ulasan Kamu</h4>

                        <p style="color: #d97706; font-size: 22px; margin: 8px 0;">
                            {{ str_repeat('★', $myReview->rating) }}{{ str_repeat('☆', 5 - $myReview->rating) }}
                        </p>

                        <p style="font-size: 13px; color: #6b7280;">
                            {{ $myReview->rating }}/5
                        </p>

                        @if ($myReview->comment)
                            <p style="margin-top: 10px;">
                                {{ $myReview->comment }}
                            </p>
                        @endif
                    </div>

                @else

                    <div class="review-form">
                        <h4>⭐ Berikan Rating dan Ulasan</h4>

                        <p style="color: #6b7280; font-size: 13px; margin: 7px 0 18px;">
                            Bagikan pengalamanmu setelah menyewa barang ini.
                        </p>

                        <form action="{{ route('reviews.store', $rental) }}" method="POST">
                            @csrf

                            <label for="rating-{{ $rental->id }}">
                                Rating (1–5 bintang)
                            </label>

                            <select
                                name="rating"
                                id="rating-{{ $rental->id }}"
                                required
                            >
                                <option value="">Pilih rating</option>
                                <option value="5">★★★★★ - Sangat baik</option>
                                <option value="4">★★★★☆ - Baik</option>
                                <option value="3">★★★☆☆ - Cukup</option>
                                <option value="2">★★☆☆☆ - Kurang</option>
                                <option value="1">★☆☆☆☆ - Buruk</option>
                            </select>

                            <label for="comment-{{ $rental->id }}">
                                Komentar (opsional)
                            </label>

                            <textarea
                                name="comment"
                                id="comment-{{ $rental->id }}"
                                rows="4"
                                maxlength="1000"
                                placeholder="Bagaimana pengalaman kamu menyewa barang ini?"
                            ></textarea>

                            <button type="submit" class="btn">
                                Kirim Ulasan
                            </button>
                        </form>
                    </div>

                @endif

            @elseif ($rental->status === 'pending')

                <p style="font-size: 14px; color: #92400e;">
                    Pengajuan penyewaan sedang menunggu persetujuan pemilik.
                </p>

            @elseif ($rental->status === 'paid')

                <p style="font-size: 14px; color: #1e40af;">
                    ✓ Pembayaran berhasil diverifikasi. Menunggu serah terima barang.
                </p>

            @elseif ($rental->status === 'rejected')

                <p style="font-size: 14px; color: #dc2626;">
                    Maaf, pengajuan penyewaan kamu ditolak oleh pemilik.
                </p>

            @elseif ($rental->status === 'cancelled')

                <p style="font-size: 14px; color: #6b7280;">
                    Penyewaan ini telah dibatalkan.
                </p>

            @endif

        </div>

    </div>

@empty

    <div class="empty-rentals">
        <div style="font-size: 45px; margin-bottom: 15px;">🛒</div>

        <h3>Belum Ada Penyewaan</h3>

        <p style="color: #6b7280; margin: 12px 0 20px;">
            Kamu belum memiliki riwayat penyewaan barang.
        </p>

        <a href="{{ route('home') }}" class="btn">
            Cari Barang
        </a>
    </div>

@endforelse

@if(method_exists($rentals, 'links'))
    <div style="margin-top: 20px;">
        {{ $rentals->links() }}
    </div>
@endif

@endsection
