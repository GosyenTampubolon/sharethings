@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div style="max-width:700px; margin:auto;">
    <h1>Profil Saya</h1>
    <p>Informasi akun pengguna ShareThings.</p>

    <div style="background:white; border:1px solid #ddd; border-radius:10px; padding:25px; margin-top:20px;">

        <div style="text-align:center; margin-bottom:25px;">
            @if ($user->avatar)
                <img
                    src="{{ asset('storage/' . $user->avatar) }}"
                    alt="Foto Profil"
                    style="width:120px;height:120px;object-fit:cover;border-radius:50%;"
                >
            @else
                <div style="width:120px;height:120px;border-radius:50%;background:#dcfce7;color:#16a34a;display:flex;align-items:center;justify-content:center;font-size:40px;font-weight:bold;margin:auto;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif
        </div>

        <p><strong>Nama:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Nomor Telepon:</strong> {{ $user->phone ?? 'Belum diisi' }}</p>
        <p><strong>Alamat:</strong> {{ $user->address ?? 'Belum diisi' }}</p>
        <p><strong>Role:</strong> {{ ucfirst($user->role) }}</p>

        <a href="{{ route('profile.edit') }}" class="btn" style="margin-top:15px;">
            Edit Profil
        </a>
    </div>
</div>
@endsection