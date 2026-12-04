
@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
<div style="max-width:700px;margin:auto;">
    <h1>Edit Profil</h1>
    <p>Perbarui informasi akun ShareThings kamu.</p>

    <div style="background:white;border:1px solid #ddd;border-radius:10px;padding:25px;margin-top:20px;">

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="margin-bottom:15px;">
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required style="display:block;width:100%;padding:10px;margin-top:5px;">
            </div>

            <div style="margin-bottom:15px;">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required style="display:block;width:100%;padding:10px;margin-top:5px;">
            </div>

            <div style="margin-bottom:15px;">
                <label>Nomor Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" style="display:block;width:100%;padding:10px;margin-top:5px;">
            </div>

            <div style="margin-bottom:15px;">
                <label>Alamat</label>
                <textarea name="address" rows="3" style="display:block;width:100%;padding:10px;margin-top:5px;">{{ old('address', $user->address) }}</textarea>
            </div>

            <div style="margin-bottom:20px;">
                <label>Foto Profil</label>
                <input type="file" name="avatar" accept="image/*" style="display:block;margin-top:8px;">

                @if ($user->avatar)
                    <p>Foto saat ini:</p>
                    <img src="{{ asset('storage/' . $user->avatar) }}" width="100" style="border-radius:50%;">
                @endif
            </div>

            <button type="submit" class="btn">Simpan Perubahan</button>
            <a href="{{ route('profile.show') }}" style="margin-left:10px;">Batal</a>
        </form>
    </div>
</div>

<div style="background:white;border:1px solid #ddd;border-radius:10px;padding:25px;margin-top:25px;">
    <h2>Ganti Password</h2>
    <p>Gunakan password baru yang minimal terdiri dari 8 karakter.</p>

    <form action="{{ route('profile.password.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom:15px;">
            <label>Password Saat Ini</label>
            <input type="password" name="current_password" required style="display:block;width:100%;padding:10px;margin-top:5px;">
        </div>

        <div style="margin-bottom:15px;">
            <label>Password Baru</label>
            <input type="password" name="password" required style="display:block;width:100%;padding:10px;margin-top:5px;">
        </div>

        <div style="margin-bottom:15px;">
            <label>Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" required style="display:block;width:100%;padding:10px;margin-top:5px;">
        </div>

        <button type="submit" class="btn">Ganti Password</button>
    </form>
</div>


@endsection
