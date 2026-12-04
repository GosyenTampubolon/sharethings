
@extends('layouts.app')

@section('title', $item->name . ' - ShareThings')

@push('styles')
<style>
    .back-link {
        display: inline-block;
        color: #16a34a;
        text-decoration: none;
        margin-bottom: 20px;
        font-weight: 600;
    }

    .back-link:hover {
        color: #15803d;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 1.1fr 1fr;
        gap: 35px;
        background: white;
        padding: 28px;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
    }

    .main-photo {
        width: 100%;
        height: 380px;
        object-fit: cover;
        border-radius: 12px;
        background: #dcfce7;
    }

    .thumb-list {
        display: flex;
        gap: 10px;
        margin-top: 14px;
        flex-wrap: wrap;
    }

    .thumb-list img {
        width: 78px;
        height: 68px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
    }

    .detail-info h1 {
        font-size: 30px;
        margin: 0 0 10px;
        color: #1f2937;
    }

    .category-label {
        display: inline-block;
        background: #dcfce7;
        color: #166534;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .detail-price {
        color: #16a34a;
        font-size: 27px;
        font-weight: bold;
        margin: 22px 0;
    }

    .detail-price span {
        font-size: 14px;
        font-weight: normal;
        color: #6b7280;
    }

    .detail-row {
        padding: 14px 0;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        justify-content: space-between;
        gap: 15px;
        font-size: 14px;
    }

    .detail-row strong {
        color: #374151;
    }

    .detail-row span {
        color: #6b7280;
        text-align: right;
    }

    .owner-box {
        background: #f8fafc;
        padding: 16px;
        border-radius: 10px;
        margin-top: 18px;
    }

    .owner-box p {
        margin: 5px 0;
    }

    .rental-box {
        background: #f8fafc;
        padding: 20px;
        border-radius: 12px;
        margin-top: 22px;
    }

    .rental-box h3 {
        margin-top: 0;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 7px;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        font-family: inherit;
        font-size: 14px;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: #16a34a;
    }

    .description,
    .report-section {
        background: white;
        padding: 28px;
        margin-top: 25px;
        border-radius: 14px;
        border: 1px solid #e5e7eb;
    }

    .description h2,
    .report-section h2 {
        font-size: 22px;
        margin-top: 0;
        margin-bottom: 15px;
    }

    .description p {
        line-height: 1.8;
        color: #4b5563;
        white-space: pre-line;
    }

    .report-section p {
        color: #6b7280;
        line-height: 1.6;
    }

    .report-section textarea,
    .report-section select {
        width: 100%;
        padding: 11px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        font-family: inherit;
    }

    .error-text {
        display: block;
        color: #dc2626;
        font-size: 12px;
        margin-top: 5px;
    }

    @media(max-width: 750px) {
        .detail-grid {
            grid-template-columns: 1fr;
            padding: 18px;
            gap: 25px;
        }

        .main-photo {
            height: 270px;
        }

        .detail-info h1 {
            font-size: 25px;
        }

        .detail-price {
            font-size: 23px;
        }

        .description,
        .report-section {
            padding: 20px;
        }
    }
</style>
@endpush

@section('content')

<a href="{{ route('home') }}" class="back-link">
    ← Kembali ke Beranda
</a>

<div class="detail-grid">

    {{-- Foto barang --}}
    <div>
        @if ($item->images->first())
            <img
                class="main-photo"
                src="{{ asset('storage/' . $item->images->first()->image_path) }}"
                alt="{{ $item->name }}"
            >
        @else
            <div class="main-photo" style="display:grid;place-items:center;">
                Belum ada foto barang
            </div>
        @endif

        <div class="thumb-list">
            @foreach ($item->images as $image)
                <img
                    src="{{ asset('storage/' . $image->image_path) }}"
                    alt="Foto {{ $item->name }}"
                >
            @endforeach
        </div>
    </div>

    {{-- Informasi barang --}}
    <div class="detail-info">

        <span class="category-label">
            {{ $item->category->name ?? 'Tanpa kategori' }}
        </span>

        <h1 style="margin-top:15px;">
            {{ $item->name }}
        </h1>

        <div class="detail-price">
            Rp{{ number_format($item->price_per_day, 0, ',', '.') }}
            <span>/ hari</span>
        </div>

        <div class="detail-row">
            <strong>Kondisi</strong>
            <span>
                {{ [
                    'new' => 'Baru',
                    'good' => 'Baik',
                    'fair' => 'Cukup Baik',
                ][$item->condition] ?? $item->condition }}
            </span>
        </div>

        <div class="detail-row">
            <strong>Deposit</strong>
            <span>
                Rp{{ number_format($item->deposit_amount, 0, ',', '.') }}
            </span>
        </div>

        <div class="detail-row">
            <strong>Lokasi</strong>
            <span>{{ $item->pickup_location }}</span>
        </div>

        <div class="owner-box">
            <strong>Informasi Pemilik</strong>
            <p>{{ $item->owner->name }}</p>
        </div>

        @auth
            @if (auth()->id() === $item->user_id)

                <a href="{{ route('items.edit', $item) }}"
                    class="btn"
                    style="margin-top:20px;">
                    Edit Barang
                </a>

            @else

                <div class="rental-box">
                    <h3>Ajukan Penyewaan</h3>

                    @if ($errors->has('rental'))
                        <p style="color:red;">
                            {{ $errors->first('rental') }}
                        </p>
                    @endif

                    <form
                        action="{{ route('rentals.store', $item->slug) }}"
                        method="POST"
                    >
                        @csrf

                        <div class="form-group">
                            <label>Tanggal Mulai</label>

                            <input
                                type="date"
                                name="start_date"
                                min="{{ date('Y-m-d') }}"
                                value="{{ old('start_date') }}"
                                required
                            >

                            @error('start_date')
                                <small class="error-text">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Tanggal Selesai</label>

                            <input
                                type="date"
                                name="end_date"
                                min="{{ date('Y-m-d') }}"
                                value="{{ old('end_date') }}"
                                required
                            >

                            @error('end_date')
                                <small class="error-text">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Tujuan Penyewaan</label>

                            <textarea
                                name="purpose"
                                rows="3"
                                placeholder="Jelaskan tujuan penyewaan..."
                            >{{ old('purpose') }}</textarea>

                            @error('purpose')
                                <small class="error-text">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit" class="btn" style="width:100%;">
                            Ajukan Penyewaan
                        </button>
                    </form>
                </div>

            @endif
        @else

            <a href="{{ route('login') }}"
                class="btn"
                style="display:block;text-align:center;margin-top:20px;">
                Login untuk Menyewa
            </a>

        @endauth

    </div>
</div>

{{-- Deskripsi --}}
<div class="description">
    <h2>Deskripsi Barang</h2>
    <p>{{ $item->description }}</p>
</div>

{{-- Rating dan ulasan pemilik --}}
<div class="description">
    @include('items._owner-reviews')
</div>

{{-- Laporan barang --}}
@auth
    @if (auth()->id() !== $item->user_id)

        <div class="report-section">
            <h2>Laporkan Barang</h2>

            <p>
                Menemukan sesuatu yang mencurigakan?
                Bantu kami menjaga keamanan ShareThings dengan mengirimkan laporan.
            </p>

            @if ($errors->has('report'))
                <p style="color:red;">
                    {{ $errors->first('report') }}
                </p>
            @endif

            <form
                action="{{ route('reports.store', $item->slug) }}"
                method="POST"
            >
                @csrf

                <div class="form-group">
                    <label>Alasan Laporan</label>

                    <select name="reason" required>
                        <option value="">Pilih alasan laporan</option>
                        <option value="Informasi barang tidak sesuai">Informasi barang tidak sesuai</option>
                        <option value="Barang mencurigakan">Barang mencurigakan</option>
                        <option value="Dugaan penipuan">Dugaan penipuan</option>
                        <option value="Foto barang tidak sesuai">Foto barang tidak sesuai</option>
                        <option value="Pelanggaran lainnya">Pelanggaran lainnya</option>
                    </select>

                    @error('reason')
                        <small class="error-text">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Penjelasan Laporan</label>

                    <textarea
                        name="description"
                        rows="4"
                        maxlength="2000"
                        placeholder="Jelaskan alasan kamu melaporkan barang ini..."
                        required
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <small class="error-text">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn">
                    Kirim Laporan
                </button>
            </form>
        </div>

    @endif
@endauth

@endsection
