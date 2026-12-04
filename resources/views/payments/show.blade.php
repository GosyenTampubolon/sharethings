
@extends('layouts.app')

@section('title', 'Pembayaran Penyewaan - ShareThings')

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
        font-size: 14px;
    }

    .payment-container {
        max-width: 800px;
        margin: auto;
    }

    .payment-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 20px;
    }

    .payment-card h3 {
        font-size: 18px;
        margin-bottom: 18px;
    }

    .payment-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 15px;
        font-size: 14px;
    }

    .payment-row span:first-child {
        color: #6b7280;
    }

    .payment-row strong {
        text-align: right;
    }

    .total-payment {
        background: #f0fdf4;
        border-radius: 9px;
        padding: 18px;
        margin-top: 20px;
    }

    .total-payment p {
        color: #166534;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .total-payment h2 {
        color: #15803d;
        font-size: 25px;
    }

    .bank-info {
        background: #f9fafb;
        padding: 18px;
        border-radius: 9px;
        margin: 15px 0;
    }

    .bank-row {
        margin-bottom: 13px;
        font-size: 14px;
    }

    .bank-row:last-child {
        margin-bottom: 0;
    }

    .bank-row small {
        display: block;
        color: #6b7280;
        margin-bottom: 5px;
    }

    .bank-row strong {
        font-size: 16px;
    }

    .payment-warning {
        background: #fff7ed;
        color: #9a3412;
        padding: 13px;
        border-radius: 8px;
        font-size: 13px;
        line-height: 1.6;
    }

    .payment-status {
        padding: 13px 15px;
        border-radius: 8px;
        margin-bottom: 18px;
        font-size: 14px;
    }

    .status-submitted {
        background: #fef3c7;
        color: #92400e;
    }

    .status-verified {
        background: #dcfce7;
        color: #166534;
    }

    .status-rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .upload-area {
        background: #f9fafb;
        border: 1px dashed #d1d5db;
        padding: 20px;
        border-radius: 9px;
        margin-bottom: 18px;
    }

    .upload-area label {
        display: block;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 10px;
    }

    .upload-area input {
        width: 100%;
    }

    .upload-area small {
        display: block;
        color: #6b7280;
        margin-top: 9px;
        font-size: 12px;
    }

    @media(max-width: 500px) {
        .payment-card {
            padding: 18px;
        }

        .payment-header h1 {
            font-size: 24px;
        }

        .payment-row {
            font-size: 13px;
        }
    }
</style>

<div class="payment-container">

    <div class="payment-header">
        <h1>💳 Pembayaran Penyewaan</h1>
        <p>Selesaikan pembayaran agar proses penyewaan barang dapat dilanjutkan.</p>
    </div>

    {{-- Detail Tagihan --}}
    <div class="payment-card">

        <h3>🧾 Detail Tagihan</h3>

        <div class="payment-row">
            <span>Barang</span>
            <strong>{{ $rental->item->name }}</strong>
        </div>

        <div class="payment-row">
            <span>Durasi Penyewaan</span>
            <strong>{{ $rental->duration_days }} hari</strong>
        </div>

        <div class="payment-row">
            <span>Harga Sewa</span>
            <strong>
                Rp{{ number_format($rental->subtotal, 0, ',', '.') }}
            </strong>
        </div>

        <div class="payment-row">
            <span>Deposit</span>
            <strong>
                Rp{{ number_format($rental->deposit_amount, 0, ',', '.') }}
            </strong>
        </div>

        <div class="total-payment">
            <p>Total yang harus dibayarkan</p>
            <h2>
                Rp{{ number_format($rental->total_amount, 0, ',', '.') }}
            </h2>
        </div>

    </div>

    {{-- Informasi Transfer --}}
    <div class="payment-card">

        <h3>🏦 Informasi Transfer</h3>

        <p style="font-size: 14px; color: #6b7280;">
            Silakan transfer sesuai jumlah tagihan ke rekening berikut.
        </p>

        <div class="bank-info">

            <div class="bank-row">
                <small>Bank</small>
                <strong>BRI</strong>
            </div>

            <div class="bank-row">
                <small>Nomor Rekening</small>
                <strong>GANTI_DENGAN_NOMOR_REKENING</strong>
            </div>

            <div class="bank-row">
                <small>Atas Nama</small>
                <strong>GANTI_DENGAN_NAMA_PEMILIK_REKENING</strong>
            </div>

            <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 15px 0;">

            <div class="bank-row">
                <small>Jumlah Transfer</small>
                <strong style="color: #16a34a; font-size: 20px;">
                    Rp{{ number_format($rental->total_amount, 0, ',', '.') }}
                </strong>
            </div>

        </div>

        <div class="payment-warning">
            ⚠️ Pastikan nomor rekening dan nama penerima sudah benar sebelum melakukan transfer.
            Jangan melakukan transfer ke rekening yang belum dikonfirmasi.
        </div>

    </div>

    {{-- Upload Bukti Pembayaran --}}
    <div class="payment-card">

        <h3>📤 Bukti Pembayaran</h3>

        @if ($rental->payment && $rental->payment->status === 'submitted')

            <div class="payment-status status-submitted">
                ⏳ Bukti pembayaran sudah dikirim dan sedang menunggu verifikasi admin.
            </div>

        @elseif ($rental->payment && $rental->payment->status === 'verified')

            <div class="payment-status status-verified">
                ✓ Pembayaran berhasil diverifikasi oleh admin.
            </div>

        @elseif ($rental->payment && $rental->payment->status === 'rejected')

            <div class="payment-status status-rejected">
                ✕ Pembayaran ditolak.
                @if ($rental->payment->rejection_note)
                    <p style="margin-top: 8px;">
                        Alasan: {{ $rental->payment->rejection_note }}
                    </p>
                @endif
                Silakan periksa kembali dan unggah bukti pembayaran yang benar.
            </div>

            <form action="{{ route('payments.store', $rental->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="upload-area">
                    <label for="payment_proof">Upload Ulang Bukti Transfer</label>

                    <input
                        type="file"
                        name="payment_proof"
                        id="payment_proof"
                        accept=".jpg,.jpeg,.png,.webp"
                        required
                    >

                    <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                </div>

                <button type="submit" class="btn">
                    Upload Ulang Bukti Pembayaran
                </button>
            </form>

        @else

            <p style="color: #6b7280; font-size: 14px; margin-bottom: 18px;">
                Setelah melakukan transfer, unggah bukti pembayaran untuk diperiksa admin.
            </p>

            <form action="{{ route('payments.store', $rental->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="upload-area">
                    <label for="payment_proof">Pilih Bukti Transfer</label>

                    <input
                        type="file"
                        name="payment_proof"
                        id="payment_proof"
                        accept=".jpg,.jpeg,.png,.webp"
                        required
                    >

                    <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                </div>

                <button type="submit" class="btn">
                    Upload Bukti Pembayaran
                </button>

            </form>

        @endif

    </div>

</div>

@endsection
