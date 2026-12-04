
@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
<div class="container">
    <h1>Notifikasi</h1>
    <p>Semua pemberitahuan aktivitas akun ShareThings.</p>

    @forelse ($notifications as $notification)
        <div style="
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 12px;
            background: {{ $notification->read_at ? '#fff' : '#f0fdf4' }};
        ">
            <p>
                <strong>
                    {{ $notification->data['message'] ?? 'Ada pemberitahuan baru.' }}
                </strong>
            </p>

            @if (isset($notification->data['renter_name']))
                <p>
                    Penyewa: {{ $notification->data['renter_name'] }}
                </p>
            @endif

            @if (isset($notification->data['item_name']))
                <p>
                    Barang: {{ $notification->data['item_name'] }}
                </p>
            @endif

            @if (isset($notification->data['start_date'], $notification->data['end_date']))
                <p>
                    Tanggal penyewaan:
                    {{ $notification->data['start_date'] }}
                    sampai
                    {{ $notification->data['end_date'] }}
                </p>
            @endif

            <small style="color: #777;">
                {{ $notification->created_at->format('d-m-Y H:i') }}
            </small>

            @if (!$notification->read_at)
                <form action="{{ route('notifications.read', $notification->id) }}"
                      method="POST" style="margin-top: 10px;">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn">
                        Tandai Dibaca
                    </button>
                </form>
            @else
                <p style="color: #16a34a; margin-bottom: 0;">
                    Sudah dibaca
                </p>
            @endif
        </div>
    @empty
        <p>Belum ada notifikasi.</p>
    @endforelse
</div>
@endsection
