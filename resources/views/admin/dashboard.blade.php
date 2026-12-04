
@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

@php
    $totalUsers = \App\Models\User::where('role', 'user')->count();
    $totalItems = \App\Models\Item::count();
    $totalRentals = \App\Models\Rental::count();

    $pendingPayments = \App\Models\Payment::where('status', 'submitted')->count();
    $pendingReports = \App\Models\Report::where('status', 'pending')->count();

    $activeItems = \App\Models\Item::where('status', 'active')->count();
    $completedRentals = \App\Models\Rental::where('status', 'completed')->count();
@endphp

<style>
    .admin-header {
        margin-bottom: 28px;
    }

    .admin-header h1 {
        font-size: 29px;
        margin-bottom: 8px;
    }

    .admin-header p {
        color: #6b7280;
    }

    .admin-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 18px;
        margin-bottom: 30px;
    }

    .admin-stat-card {
        background: white;
        padding: 22px;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
    }

    .admin-stat-card p {
        color: #6b7280;
        font-size: 14px;
        margin: 0;
    }

    .admin-stat-card h2 {
        font-size: 30px;
        margin: 12px 0 5px;
    }

    .admin-stat-card small {
        color: #9ca3af;
    }

    .admin-section-title {
        font-size: 20px;
        margin-bottom: 18px;
    }

    .admin-menu {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 18px;
    }

    .admin-menu-card {
        display: block;
        background: white;
        padding: 22px;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        text-decoration: none;
        color: #1f2937;
        transition: 0.2s;
    }

    .admin-menu-card:hover {
        border-color: #16a34a;
        transform: translateY(-3px);
    }

    .admin-menu-card h3 {
        margin: 0 0 10px;
        font-size: 17px;
    }

    .admin-menu-card p {
        color: #6b7280;
        font-size: 13px;
        line-height: 1.6;
        margin: 0;
    }

    @media(max-width: 500px) {
        .admin-header h1 {
            font-size: 24px;
        }
    }
</style>

<div class="admin-header">
    <h1>Dashboard Admin 👋</h1>

    <p>
        Selamat datang, {{ auth()->user()->name }}.
        Berikut ringkasan aktivitas platform ShareThings.
    </p>
</div>

<h2 class="admin-section-title">Statistik Platform</h2>

<div class="admin-stats">

    <div class="admin-stat-card">
        <p>👥 Total Pengguna</p>
        <h2 style="color:#2563eb;">
            {{ $totalUsers }}
        </h2>
        <small>Pengguna terdaftar</small>
    </div>

    <div class="admin-stat-card">
        <p>📦 Total Barang</p>
        <h2 style="color:#16a34a;">
            {{ $totalItems }}
        </h2>
        <small>{{ $activeItems }} barang aktif</small>
    </div>

    <div class="admin-stat-card">
        <p>🛒 Total Penyewaan</p>
        <h2 style="color:#7c3aed;">
            {{ $totalRentals }}
        </h2>
        <small>{{ $completedRentals }} transaksi selesai</small>
    </div>

    <div class="admin-stat-card">
        <p>💳 Pembayaran Menunggu</p>
        <h2 style="color:#d97706;">
            {{ $pendingPayments }}
        </h2>
        <small>Perlu verifikasi admin</small>
    </div>

    <div class="admin-stat-card">
        <p>🚩 Laporan Menunggu</p>
        <h2 style="color:#dc2626;">
            {{ $pendingReports }}
        </h2>
        <small>Perlu ditindaklanjuti</small>
    </div>

</div>

<h2 class="admin-section-title">Menu Pengelolaan</h2>

<div class="admin-menu">

    <a href="{{ route('admin.payments.index') }}" class="admin-menu-card">
        <h3 style="color:#d97706;">💳 Verifikasi Pembayaran</h3>
        <p>
            Periksa bukti transfer dan verifikasi pembayaran penyewaan.
            {{ $pendingPayments }} pembayaran menunggu.
        </p>
    </a>

    <a href="{{ route('admin.reports.index') }}" class="admin-menu-card">
        <h3 style="color:#dc2626;">🚩 Kelola Laporan</h3>
        <p>
            Periksa laporan pengguna dan tindak lanjuti masalah.
            {{ $pendingReports }} laporan menunggu.
        </p>
    </a>

    <a href="{{ route('home') }}" class="admin-menu-card">
        <h3 style="color:#16a34a;">🔍 Lihat Platform</h3>
        <p>
            Kunjungi halaman utama dan lihat barang yang ditawarkan pengguna.
        </p>
    </a>

</div>

@endsection
