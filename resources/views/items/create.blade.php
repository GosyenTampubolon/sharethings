
@extends('layouts.app')

@section('title', 'Tambah Barang - ShareThings')

@section('content')

<div style="max-width: 800px; margin: 0 auto;">

    <div style="margin-bottom: 25px;">
        <a href="{{ route('items.index') }}"
           style="color: #16a34a; text-decoration: none; font-size: 14px;">
            ← Kembali ke Barang Saya
        </a>

        <h1 style="font-size: 28px; margin-top: 18px;">
            Tambah Barang
        </h1>

        <p style="color: #6b7280; margin-top: 8px;">
            Bagikan barang yang kamu miliki dan dapatkan penghasilan tambahan.
        </p>
    </div>

    <div style="background: white; padding: 30px; border-radius: 12px; border: 1px solid #e5e7eb;">

        <div style="margin-bottom: 25px; padding-bottom: 18px; border-bottom: 1px solid #e5e7eb;">
            <h3 style="font-size: 18px;">Informasi Barang</h3>
            <p style="color: #6b7280; font-size: 13px; margin-top: 6px;">
                Lengkapi informasi barang dengan benar agar calon penyewa tertarik.
            </p>
        </div>

        @include('items._form')

    </div>

    <p style="text-align: center; color: #9ca3af; font-size: 13px; margin-top: 20px;">
        ShareThings — Share More, Earn More.
    </p>

</div>

@endsection
