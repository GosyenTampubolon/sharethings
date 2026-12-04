
@extends('layouts.app')

@section('title', 'Pengelolaan Laporan')

@section('content')

<style>
    .report-header {
        margin-bottom: 25px;
    }

    .report-header h1 {
        font-size: 28px;
        margin-bottom: 8px;
    }

    .report-header p {
        color: #6b7280;
    }

    .report-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 20px;
    }

    .report-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .report-card-header h3 {
        margin: 0;
        font-size: 18px;
    }

    .report-badge {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .badge-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-resolved {
        background: #dcfce7;
        color: #166534;
    }

    .badge-rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .report-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }

    .report-info {
        background: #f9fafb;
        padding: 15px;
        border-radius: 8px;
    }

    .report-info small {
        display: block;
        color: #6b7280;
        margin-bottom: 7px;
    }

    .report-info strong {
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .report-description {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        padding: 16px;
        border-radius: 8px;
        margin: 15px 0;
        font-size: 14px;
        line-height: 1.7;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .report-reason {
        color: #dc2626;
        font-weight: 600;
    }

    .report-date {
        color: #9ca3af;
        font-size: 12px;
        margin-top: 15px;
    }

    .report-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        border-top: 1px solid #e5e7eb;
        padding-top: 18px;
        margin-top: 18px;
    }

    .btn-danger {
        background: #dc2626;
    }

    .btn-danger:hover {
        background: #b91c1c;
    }

    .report-processed {
        background: #f9fafb;
        padding: 12px;
        border-radius: 8px;
        color: #6b7280;
        font-size: 13px;
        margin-top: 18px;
    }

    .report-empty {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        text-align: center;
        padding: 45px 20px;
        color: #6b7280;
    }

    @media(max-width: 500px) {
        .report-card {
            padding: 17px;
        }

        .report-header h1 {
            font-size: 24px;
        }
    }
</style>

<div class="report-header">
    <h1>🚩 Pengelolaan Laporan</h1>
    <p>Periksa laporan yang dikirim oleh pengguna ShareThings dan tindak lanjuti sesuai kebutuhan.</p>
</div>

@forelse ($reports as $report)

    <div class="report-card">

        <div class="report-card-header">
            <h3>Laporan #{{ $report->id }}</h3>

            @php
                $statusClass = match ($report->status) {
                    'pending' => 'badge-pending',
                    'resolved' => 'badge-resolved',
                    'rejected' => 'badge-rejected',
                    default => 'badge-pending',
                };

                $statusLabel = match ($report->status) {
                    'pending' => 'Menunggu Pemeriksaan',
                    'resolved' => 'Selesai Diproses',
                    'rejected' => 'Ditolak',
                    default => ucfirst($report->status),
                };
            @endphp

            <span class="report-badge {{ $statusClass }}">
                {{ $statusLabel }}
            </span>
        </div>

        <div class="report-info-grid">

            <div class="report-info">
                <small>Pelapor</small>
                <strong>{{ $report->reporter->name }}</strong>
            </div>

            <div class="report-info">
                <small>Pengguna yang Dilaporkan</small>
                <strong>{{ $report->reportedUser->name }}</strong>
            </div>

            <div class="report-info">
                <small>Barang Terkait</small>
                <strong>
                    {{ $report->item?->name ?? 'Tidak terkait barang tertentu' }}
                </strong>
            </div>

        </div>

        <div>
            <small style="color: #6b7280;">Alasan Laporan</small>
            <p class="report-reason" style="margin: 7px 0 15px;">
                {{ $report->reason }}
            </p>
        </div>

        <div>
            <strong style="font-size: 14px;">Deskripsi Laporan</strong>

            <div class="report-description">
                {{ $report->description }}
            </div>
        </div>

        <p class="report-date">
            <icon-placeholder></icon-placeholder>
            Dikirim pada {{ $report->created_at->format('d-m-Y H:i') }}
        </p>

        @if ($report->status === 'pending')

            <div class="report-actions">

                <form
                    action="{{ route('admin.reports.update', $report) }}"
                    method="POST"
                    onsubmit="return confirm('Tandai laporan ini sebagai selesai?')"
                >
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="status" value="resolved">

                    <button type="submit" class="btn">
                        ✓ Selesaikan Laporan
                    </button>
                </form>

                <form
                    action="{{ route('admin.reports.update', $report) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menolak laporan ini?')"
                >
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="status" value="rejected">

                    <button type="submit" class="btn btn-danger">
                        ✕ Tolak Laporan
                    </button>
                </form>

            </div>

        @else

            <div class="report-processed">
                ✓ Laporan ini sudah diproses oleh admin.
            </div>

        @endif

    </div>

@empty

    <div class="report-empty">
        <div style="font-size: 42px; margin-bottom: 12px;">📭</div>
        <h3 style="color: #374151;">Belum Ada Laporan</h3>
        <p>Belum ada laporan yang masuk dari pengguna ShareThings.</p>
    </div>

@endforelse

@if (method_exists($reports, 'links'))
    <div style="margin-top: 20px;">
        {{ $reports->links() }}
    </div>
@endif

@endsection
