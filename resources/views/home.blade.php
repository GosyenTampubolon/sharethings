
@extends('layouts.app')

@section('title', 'ShareThings - Share More, Earn More')

@push('styles')
<style>
    .hero {
        background: linear-gradient(120deg, #14532d, #16a34a);
        color: white;
        padding: 65px 45px;
        border-radius: 20px;
        margin-bottom: 45px;
        position: relative;
        overflow: hidden;
    }

    .hero-content {
        max-width: 680px;
        position: relative;
        z-index: 1;
    }

    .hero-label {
        display: inline-block;
        background: rgba(255,255,255,.15);
        padding: 8px 14px;
        border-radius: 30px;
        font-size: 13px;
        margin-bottom: 15px;
    }

    .hero h1 {
        font-size: 42px;
        line-height: 1.2;
        margin: 0;
    }

    .hero p {
        margin-top: 18px;
        line-height: 1.7;
        color: #dcfce7;
        font-size: 16px;
    }

    .search-form {
        display: flex;
        gap: 10px;
        margin-top: 28px;
        max-width: 600px;
    }

    .search-form input {
        flex: 1;
        min-width: 0;
        padding: 14px 16px;
        border: none;
        border-radius: 8px;
        outline: none;
        font-size: 14px;
    }

    .search-form button {
        padding: 13px 22px;
    }

    .hero-note {
        margin-top: 18px;
        font-size: 13px;
        color: #dcfce7;
    }

    .section {
        margin-bottom: 45px;
    }

    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }

    .section-title {
        font-size: 25px;
        margin: 0;
    }

    .section-subtitle {
        color: #6b7280;
        font-size: 14px;
        margin-top: 6px;
    }

    .category-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(145px, 1fr));
        gap: 15px;
    }

    .category-card {
        background: white;
        padding: 22px 14px;
        border-radius: 12px;
        text-align: center;
        color: #374151;
        text-decoration: none;
        border: 1px solid #e5e7eb;
        transition: .2s;
        font-weight: 600;
    }

    .category-card:hover {
        border-color: #16a34a;
        color: #16a34a;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,.05);
    }

    .item-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
        gap: 22px;
    }

    .item-card {
        background: white;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid #e5e7eb;
        transition: .2s;
    }

    .item-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 22px rgba(0,0,0,.08);
    }

    .item-image {
        height: 190px;
        background: #dcfce7;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #16a34a;
        font-size: 14px;
        overflow: hidden;
    }

    .item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .3s;
    }

    .item-card:hover .item-image img {
        transform: scale(1.04);
    }

    .item-info {
        padding: 18px;
    }

    .item-info h3 {
        font-size: 17px;
        margin: 0 0 9px;
    }

    .item-info h3 a {
        color: #1f2937;
        text-decoration: none;
    }

    .item-info h3 a:hover {
        color: #16a34a;
    }

    .muted {
        color: #6b7280;
        font-size: 13px;
        margin: 7px 0;
    }

    .price {
        color: #16a34a;
        font-size: 18px;
        font-weight: bold;
        margin: 14px 0;
    }

    .detail-btn {
        display: block;
        text-align: center;
        width: 100%;
        padding: 11px;
    }

    .empty-state {
        background: white;
        border: 1px dashed #d1d5db;
        border-radius: 12px;
        padding: 40px 20px;
        text-align: center;
        color: #6b7280;
        grid-column: 1 / -1;
    }

    @media(max-width: 600px) {
        .hero {
            padding: 38px 22px;
        }

        .hero h1 {
            font-size: 30px;
        }

        .search-form {
            flex-direction: column;
        }

        .search-form button {
            width: 100%;
        }

        .section-title {
            font-size: 22px;
        }
    }
</style>
@endpush

@section('content')

<section class="hero">
    <div class="hero-content">
        <span class="hero-label">Share More, Earn More</span>

        <h1>Barang yang Kamu Butuhkan, Bisa Jadi Milik Bersama.</h1>

        <p>
            Sewa barang yang kamu perlukan atau sewakan barang yang jarang digunakan.
            Lebih hemat untuk penyewa, lebih menguntungkan untuk pemilik.
        </p>

        <form action="{{ route('home') }}" method="GET" class="search-form">
            <input
                type="text"
                name="search"
                placeholder="Cari kamera, sepeda, laptop..."
                value="{{ request('search') }}"
            >

            <button type="submit" class="btn">
                Cari Barang
            </button>
        </form>

        <div class="hero-note">
            Temukan barang yang kamu butuhkan dengan mudah.
        </div>
    </div>
</section>

<section class="section">
    <div class="section-heading">
        <div>
            <h2 class="section-title">Jelajahi Kategori</h2>
            <p class="section-subtitle">Temukan barang berdasarkan kategori pilihanmu.</p>
        </div>
    </div>

    <div class="category-list">
        @forelse($categories as $category)
            <a
                href="{{ route('home', ['category' => $category->id]) }}"
                class="category-card"
            >
                {{ $category->name }}
            </a>
        @empty
            <p>Belum ada kategori.</p>
        @endforelse
    </div>
</section>

<section class="section">
    <div class="section-heading">
        <div>
            <h2 class="section-title">Barang Terbaru</h2>
            <p class="section-subtitle">Berbagai barang menarik yang tersedia untuk disewa.</p>
        </div>
    </div>

    <div class="item-grid">
        @forelse($items as $item)
            <div class="item-card">

                <div class="item-image">
                    @if ($item->images->first())
                        <img
                            src="{{ asset('storage/' . $item->images->first()->image_path) }}"
                            alt="{{ $item->name }}"
                        >
                    @else
                        Belum ada foto
                    @endif
                </div>

                <div class="item-info">
                    <h3>
                        <a href="{{ route('items.show', $item->slug) }}">
                            {{ $item->name }}
                        </a>
                    </h3>

                    <p class="muted">
                        {{ $item->category->name ?? 'Tanpa kategori' }}
                    </p>

                    <p class="muted">
                        Pemilik: {{ $item->owner->name }}
                    </p>

                    <p class="muted">
                        Lokasi: {{ $item->pickup_location }}
                    </p>

                    <p class="price">
                        Rp{{ number_format($item->price_per_day, 0, ',', '.') }}
                        <span style="font-size:12px;font-weight:normal;color:#6b7280;">
                            / hari
                        </span>
                    </p>

                    <a
                        href="{{ route('items.show', $item->slug) }}"
                        class="btn detail-btn"
                    >
                        Lihat Detail
                    </a>
                </div>

            </div>
        @empty
            <div class="empty-state">
                <h3>Belum Ada Barang</h3>
                <p>Belum ada barang yang tersedia saat ini.</p>
            </div>
        @endforelse
    </div>
</section>

@endsection
