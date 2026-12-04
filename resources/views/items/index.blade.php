
@extends('layouts.app')

@section('title', 'Barang Saya - ShareThings')

@section('content')

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 28px;
    }

    .page-header h1 {
        font-size: 28px;
        margin-bottom: 8px;
    }

    .page-header p {
        color: #6b7280;
        font-size: 14px;
    }

    .item-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
        gap: 22px;
    }

    .item-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        transition: transform .2s, box-shadow .2s;
    }

    .item-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0,0,0,.07);
    }

    .item-image {
        height: 180px;
        background: #ecfdf5;
        overflow: hidden;
    }

    .item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .no-image {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6b7280;
        font-size: 14px;
    }

    .item-content {
        padding: 18px;
    }

    .item-content h3 {
        font-size: 17px;
        margin-bottom: 7px;
    }

    .item-category {
        color: #6b7280;
        font-size: 13px;
    }

    .item-price {
        color: #16a34a;
        font-weight: bold;
        font-size: 17px;
        margin-top: 15px;
    }

    .item-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        margin-top: 12px;
    }

    .status-active {
        background: #dcfce7;
        color: #166534;
    }

    .status-inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    .item-actions {
        display: flex;
        gap: 9px;
        margin-top: 18px;
    }

    .item-actions .btn {
        flex: 1;
        text-align: center;
    }

    .delete-btn {
        flex: 1;
        padding: 9px 12px;
        border: none;
        border-radius: 6px;
        background: #fee2e2;
        color: #b91c1c;
        cursor: pointer;
        font-size: 14px;
    }

    .delete-btn:hover {
        background: #fecaca;
    }

    .empty-state {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 55px 20px;
        text-align: center;
    }

    @media (max-width: 500px) {
        .page-header h1 {
            font-size: 24px;
        }

        .item-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="page-header">
    <div>
        <h1>📦 Barang Saya</h1>
        <p>Kelola barang yang kamu sewakan di ShareThings.</p>
    </div>

    <a href="{{ route('items.create') }}" class="btn">
        + Tambah Barang
    </a>
</div>

@if($items->isEmpty())

    <div class="empty-state">
        <div style="font-size: 48px; margin-bottom: 15px;">📦</div>
        <h3>Belum Ada Barang</h3>

        <p style="color: #6b7280; margin: 12px 0 22px;">
            Kamu belum memiliki barang yang disewakan.
            Yuk, tambahkan barang pertamamu!
        </p>

        <a href="{{ route('items.create') }}" class="btn">
            Tambahkan Barang Pertama
        </a>
    </div>

@else

    <div class="item-grid">

        @foreach($items as $item)

            <div class="item-card">

                <div class="item-image">
                    @if($item->images->first())
                        <img
                            src="{{ asset('storage/' . $item->images->first()->image_path) }}"
                            alt="{{ $item->name }}"
                        >
                    @else
                        <div class="no-image">
                            Belum ada foto
                        </div>
                    @endif
                </div>

                <div class="item-content">

                    <h3>{{ $item->name }}</h3>

                    <p class="item-category">
                        {{ $item->category->name }}
                    </p>

                    <p class="item-price">
                        Rp{{ number_format($item->price_per_day, 0, ',', '.') }}
                        <span style="font-size: 12px; font-weight: normal; color: #6b7280;">
                            / hari
                        </span>
                    </p>

                    <span class="item-status {{ $item->status === 'active' ? 'status-active' : 'status-inactive' }}">
                        {{ $item->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                    </span>

                    <div class="item-actions">

                        <a href="{{ route('items.edit', $item) }}" class="btn">
                            Edit
                        </a>

                        <form
                            action="{{ route('items.destroy', $item) }}"
                            method="POST"
                            style="flex: 1;"
                            onsubmit="return confirm('Yakin ingin menghapus barang ini?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="delete-btn" style="width: 100%;">
                                Hapus
                            </button>
                        </form>

                    </div>

                </div>
            </div>

        @endforeach

    </div>

    @if(method_exists($items, 'links'))
        <div style="margin-top: 25px;">
            {{ $items->links() }}
        </div>
    @endif

@endif

@endsection
