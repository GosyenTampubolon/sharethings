
@extends('layouts.app')

@section('title', 'Pengajuan Penyewaan - ShareThings')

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
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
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

    .rental-divider {
        border: none;
        border-top: 1px solid #e5e7eb;
        margin: 20px 0;
    }

    .rental-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
    }

    .reject-form {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        width: 100%;
        max-width: 500px;
    }

    .reject-form input {
        flex: 1;
        min-width: 180px;
        padding: 10px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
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
    <h1>📋 Pengajuan Penyewaan</h1>
    <p>Kelola permintaan dan pantau proses penyewaan barang milikmu.</p>
</div>

@if ($rentals->isEmpty())

    <div class="empty-rentals">
        <div style="font-size: 45px; margin-bottom: 15px;">📭</div>
        <h3>Belum Ada Pengajuan</h3>
        <p style="color: #6b7280; margin-top: 10px;">
            Belum ada pengguna yang mengajukan penyewaan barangmu.
        </p>
    </div>

@else

    @foreach ($rentals as $rental)

        <div class="rental-card">

            <h3>{{ $rental->item->name }}</h3>

            <div class="rental-info">

                <div class="info-box">
                    <small>Nama Penyewa</small>
                    <strong>{{ $rental->renter->name }}</strong>
                </div>

                <div class="info-box">
                    <small>Tanggal Penyewaan</small>
                    <strong>
                        {{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}
                                                –
                        {{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}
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

            @if ($rental->purpose)
                <p style="font-size: 14px; margin-bottom: 12px;">
                    <strong>Keperluan:</strong> {{ $rental->purpose }}
                </p>
            @endif

            <strong style="font-size: 14px;">Status Penyewaan</strong>

            <br>

            <span class="rental-status status-{{ $rental->status }}">
                {{ ucfirst(str_replace('_', ' ', $rental->status)) }}
            </span>

            @if ($rental->owner_note)
                <p style="font-size: 14px; margin-top: 8px;">
                    <strong>Catatan Pemilik:</strong>
                    {{ $rental->owner_note }}
                </p>
            @endif

            <hr class="rental-divider">

            @if ($rental->status === 'pending')

                <p style="font-size: 14px; margin-bottom: 15px;">
                    Pengajuan ini menunggu persetujuanmu.
                </p>

                <div class="rental-actions">

                    <form action="{{ route('owner.rentals.approve', $rental) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn"
                            onclick="return confirm('Yakin ingin menyetujui pengajuan ini?')">
                            ✓ Setujui Pengajuan
                        </button>
                    </form>

                    <form action="{{ route('owner.rentals.reject', $rental) }}"
                          method="POST" class="reject-form">
                        @csrf
                        @method('PATCH')

                        <input
                            type="text"
                            name="owner_note"
                            placeholder="Alasan penolakan"
                            required
                            maxlength="1000"
                        >

                        <button type="submit" class="btn"
                            style="background: #dc2626;"
                            onclick="return confirm('Yakin ingin menolak pengajuan ini?')">
                            ✕ Tolak
                        </button>
                    </form>

                </div>

            @endif

            @if ($rental->status === 'paid')

                <p style="font-size: 14px; margin-bottom: 15px;">
                    <strong style="color: #16a34a;">Pembayaran sudah diverifikasi.</strong>
                    Silakan serahkan barang kepada penyewa.
                </p>

                <form action="{{ route('rentals.handover', $rental) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn"
                        onclick="return confirm('Konfirmasi bahwa barang sudah diserahkan kepada penyewa?')">
                        📦 Konfirmasi Serah Terima
                    </button>
                </form>

            @endif

            @if ($rental->status === 'return_requested')

                <p style="font-size: 14px; margin-bottom: 15px;">
                    Penyewa mengajukan pengembalian. Periksa kondisi barang sebelum mengonfirmasi.
                </p>

                <form action="{{ route('rentals.confirmReturn', $rental) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn"
                        onclick="return confirm('Pastikan barang sudah diterima kembali. Selesaikan penyewaan ini?')">
                        ✓ Konfirmasi Pengembalian
                    </button>
                </form>

            @endif

            @if ($rental->status === 'borrowed')
                <p style="color: #6b21a8; font-size: 14px;">
                    Barang sudah diserahkan dan sedang digunakan penyewa.
                </p>
            @endif

            @if ($rental->status === 'completed')
                <p style="color: #16a34a; font-size: 14px;">
                    ✓ Penyewaan telah selesai.
                </p>
            @endif

            @if ($rental->status === 'rejected')
                <p style="color: #dc2626; font-size: 14px;">
                    Pengajuan penyewaan ditolak.
                </p>
            @endif

            @if ($rental->status === 'cancelled')
                <p style="color: #6b7280; font-size: 14px;">
                    Pengajuan penyewaan dibatalkan.
                </p>
            @endif

        </div>

    @endforeach

    @if(method_exists($rentals, 'links'))
        <div style="margin-top: 20px;">
            {{ $rentals->links() }}
        </div>
    @endif

@endif

@endsection
