@extends('layouts.gudang')

@section('title', 'Detail Barang')
@section('breadcrumb', 'Master Data Barang / Detail')

@section('content')

@php
    $gudang = $item->stocks->first(
        fn($s) => $s->location?->code === 'GUDANG'
    );

    $bengkel = $item->stocks->first(
        fn($s) => $s->location?->code === 'BENGKEL'
    );
@endphp

<style>
    .detail-page {
        color:#263449;
    }

    .detail-header {
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:22px;
        gap:12px;
    }

    .detail-header h1 {
        font-size:24px;
        font-weight:750;
        margin:0 0 7px;
    }

    .detail-header p {
        color:#8490a0;
        font-size:12px;
        margin:0;
    }

    .detail-actions {
        display:flex;
        gap:8px;
    }

    .detail-btn {
        padding:11px 17px;
        border-radius:8px;
        font-size:12px;
        font-weight:600;
    }

    .detail-edit {
        background:#3269d6;
        color:white;
    }

    .detail-back {
        border:1px solid #dce3ed;
        background:white;
        color:#475569;
    }

    .detail-card {
        background:white;
        border:1px solid #e5eaf0;
        border-radius:12px;
        padding:22px;
        margin-bottom:18px;
    }

    .detail-card h3 {
        font-size:14px;
        font-weight:700;
        margin:0 0 18px;
    }

    .detail-grid {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:22px;
    }

    .detail-label {
        color:#8490a0;
        font-size:11px;
        margin-bottom:6px;
    }

    .detail-value {
        font-size:13px;
        font-weight:650;
    }

    .detail-table {
        width:100%;
        border-collapse:collapse;
    }

    .detail-table th,
    .detail-table td {
        text-align:left;
        padding:14px;
        font-size:12px;
        border-bottom:1px solid #edf0f4;
    }

    .detail-table th {
        background:#f8fafc;
        color:#8490a0;
        font-size:10px;
    }

    .detail-vehicle {
        display:inline-block;
        background:#eaf1ff;
        color:#3565b3;
        padding:7px 11px;
        border-radius:20px;
        margin:3px;
        font-size:11px;
    }

    .detail-alert {
        padding:12px;
        background:#dcf5e9;
        color:#21845c;
        border-radius:8px;
        margin-bottom:15px;
        font-size:12px;
    }

    @media(max-width:650px) {
        .detail-header {
            flex-direction:column;
            align-items:flex-start;
        }

        .detail-grid {
            grid-template-columns:1fr;
        }
    }
</style>

<div class="detail-page">

    <div class="detail-header">
        <div>
            <h1>Detail Barang</h1>
            <p>Informasi lengkap master spare part MM Joko Motor.</p>
        </div>

        <div class="detail-actions">
            <a href="{{ route('gudang.barang.index') }}"
               class="detail-btn detail-back">
                Kembali
            </a>

            <a href="{{ route('gudang.barang.edit', $item->id) }}"
               class="detail-btn detail-edit">
                Ubah Barang
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="detail-alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="detail-card">

        <h3>Informasi Barang</h3>

        <div class="detail-grid">

            <div>
                <div class="detail-label">Kode Barang</div>
                <div class="detail-value">{{ $item->code }}</div>
            </div>

            <div>
                <div class="detail-label">Nomor Part</div>
                <div class="detail-value">
                    {{ $item->part_number ?: '-' }}
                </div>
            </div>

            <div>
                <div class="detail-label">Nama Barang</div>
                <div class="detail-value">{{ $item->name }}</div>
            </div>

            <div>
                <div class="detail-label">Satuan</div>
                <div class="detail-value">{{ $item->unit }}</div>
            </div>

            <div>
                <div class="detail-label">Tanggal Dibuat</div>
                <div class="detail-value">
                    {{ $item->created_at?->format('d/m/Y H:i') }}
                </div>
            </div>

            <div>
                <div class="detail-label">Terakhir Diperbarui</div>
                <div class="detail-value">
                    {{ $item->updated_at?->format('d/m/Y H:i') }}
                </div>
            </div>

        </div>

    </div>

    <div class="detail-card">

        <h3>Stok dan Lokasi Penyimpanan</h3>

        <div style="overflow-x:auto">

            <table class="detail-table">

                <thead>
                    <tr>
                        <th>Lokasi</th>
                        <th>Kode Rak</th>
                        <th>Jumlah Stok</th>
                        <th>Minimum Stok</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>Gudang</td>
                        <td>{{ $gudang?->rack?->code ?? '-' }}</td>
                        <td>{{ $gudang?->quantity ?? 0 }}</td>
                        <td>{{ $gudang?->minimum_stock ?? 0 }}</td>
                    </tr>

                    <tr>
                        <td>Area Bengkel</td>
                        <td>{{ $bengkel?->rack?->code ?? '-' }}</td>
                        <td>{{ $bengkel?->quantity ?? 0 }}</td>
                        <td>{{ $bengkel?->minimum_stock ?? 0 }}</td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>

    <div class="detail-card">

        <h3>Kesesuaian Kendaraan</h3>

        @forelse($item->vehicleTypes as $type)

            <span class="detail-vehicle">
                {{ $type->name }}
            </span>

        @empty

            <span style="font-size:12px;color:#8490a0">
                Belum ada tipe kendaraan yang ditentukan.
            </span>

        @endforelse

    </div>

    <div class="detail-card">

        <h3>Keterangan</h3>

        <p style="font-size:12px;color:#64748b;line-height:1.7">
            {{ $item->description ?: 'Tidak ada keterangan tambahan.' }}
        </p>

    </div>

</div>

@endsection
