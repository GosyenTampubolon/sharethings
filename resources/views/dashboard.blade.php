
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div style="margin-bottom:30px;">
    <h1 style="font-size:30px;margin-bottom:8px;">
        Halo, {{ auth()->user()->name }}! 👋
    </h1>

    <p style="color:#6b7280;">
        Selamat datang kembali di ShareThings.
        Yuk, mulai berbagi dan mendapatkan penghasilan!
    </p>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:18px;margin-bottom:30px;">

    <div style="background:white;padding:22px;border-radius:12px;border:1px solid #e5e7eb;">
        <p style="color:#6b7280;margin:0;">Barang Saya</p>
        <h2 style="font-size:30px;color:#16a34a;margin:10px 0;">
            {{ auth()->user()->items()->count() }}
        </h2>
        <p style="font-size:13px;color:#6b7280;">Barang yang kamu tawarkan</p>
    </div>

    <div style="background:white;padding:22px;border-radius:12px;border:1px solid #e5e7eb;">
        <p style="color:#6b7280;margin:0;">Penyewaan Saya</p>
        <h2 style="font-size:30px;color:#2563eb;margin:10px 0;">
            {{ auth()->user()->rentalsAsRenter()->count() }}
        </h2>
        <p style="font-size:13px;color:#6b7280;">Total transaksi penyewaan</p>
    </div>

    <div style="background:white;padding:22px;border-radius:12px;border:1px solid #e5e7eb;">
        <p style="color:#6b7280;margin:0;">Permintaan Masuk</p>
        <h2 style="font-size:30px;color:#d97706;margin:10px 0;">
            {{ auth()->user()->rentalsAsOwner()->where('status', 'pending')->count() }}
        </h2>
        <p style="font-size:13px;color:#6b7280;">Menunggu persetujuanmu</p>
    </div>

</div>

<h2 style="margin-bottom:18px;">Akses Cepat</h2>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px;">

    <a href="{{ route('items.index') }}" style="background:white;padding:22px;border-radius:12px;border:1px solid #e5e7eb;text-decoration:none;color:#1f2937;">
        <h3 style="color:#16a34a;margin-top:0;">📦 Barang Saya</h3>
        <p style="color:#6b7280;font-size:14px;">Kelola barang yang ingin kamu sewakan.</p>
    </a>

    <a href="{{ route('owner.rentals.index') }}" style="background:white;padding:22px;border-radius:12px;border:1px solid #e5e7eb;text-decoration:none;color:#1f2937;">
        <h3 style="color:#2563eb;margin-top:0;">📋 Permintaan Sewa</h3>
        <p style="color:#6b7280;font-size:14px;">Lihat dan kelola permintaan penyewaan.</p>
    </a>

    <a href="{{ route('rentals.index') }}" style="background:white;padding:22px;border-radius:12px;border:1px solid #e5e7eb;text-decoration:none;color:#1f2937;">
        <h3 style="color:#d97706;margin-top:0;">🛒 Penyewaan Saya</h3>
        <p style="color:#6b7280;font-size:14px;">Pantau transaksi barang yang kamu sewa.</p>
    </a>

    <a href="{{ route('profile.show') }}" style="background:white;padding:22px;border-radius:12px;border:1px solid #e5e7eb;text-decoration:none;color:#1f2937;">
        <h3 style="color:#7c3aed;margin-top:0;">👤 Profil Saya</h3>
        <p style="color:#6b7280;font-size:14px;">Kelola informasi akun dan password.</p>
    </a>

    <a href="{{ route('home') }}" style="background:white;padding:22px;border-radius:12px;border:1px solid #e5e7eb;text-decoration:none;color:#1f2937;">
        <h3 style="color:#0891b2;margin-top:0;">🔍 Cari Barang</h3>
        <p style="color:#6b7280;font-size:14px;">Temukan barang yang ingin kamu sewa.</p>
    </a>

</div>

@endsection
