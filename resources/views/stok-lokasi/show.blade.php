@extends('layouts.gudang')

@section('title', 'Detail Stok Barang')
@section('breadcrumb', 'Stok per Lokasi / Detail')

@section('content')

<style>
    .detail-page {
        color: #1e293b;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .detail-header h1 {
        font-size: 24px;
        font-weight: 750;
        margin: 0 0 7px;
    }

    .detail-header p {
        font-size: 13px;
        color: #8490a0;
        margin: 0;
    }

    .detail-card {
        background: white;
        border: 1px solid #e4eaf1;
        border-radius: 13px;
        margin-bottom: 18px;
        overflow: hidden;
    }

    .detail-card-heading {
        padding: 18px 20px;
        border-bottom: 1px solid #e9edf2;
        font-size: 14px;
        font-weight: 700;
    }

    .detail-card-body {
        padding: 20px;
    }

    .detail-info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .detail-info-label {
        color: #8490a0;
        font-size: 11px;
        margin-bottom: 7px;
    }

    .detail-info-value {
        font-size: 13px;
        font-weight: 650;
    }

    .detail-summary {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        margin-bottom: 18px;
    }

    .detail-summary-card {
        padding: 20px;
        background: white;
        border: 1px solid #e4eaf1;
        border-radius: 12px;
    }

    .detail-summary-card small {
        color: #8490a0;
        font-size: 11px;
    }

    .detail-summary-card strong {
        display: block;
        margin-top: 12px;
        font-size: 27px;
    }

    .detail-table {
        width: 100%;
        border-collapse: collapse;
    }

    .detail-table th {
        background: #f8fafc;
        padding: 14px;
        text-align: left;
        color: #8490a0;
        font-size: 10px;
    }

    .detail-table td {
        padding: 15px 14px;
        border-top: 1px solid #edf0f4;
        font-size: 12px;
    }

    .detail-status {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 10px;
    }

    .detail-danger {
        background: #fee2e2;
        color: #b42332;
    }

    .detail-warning {
        background: #fff1cc;
        color: #946200;
    }

    .detail-success {
        background: #dcf5e9;
        color: #21845c;
    }

    .detail-back {
        display: inline-block;
        padding: 10px 16px;
        border: 1px solid #dce3ed;
        border-radius: 8px;
        background: white;
        color: #334155;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
    }

    @media(max-width: 600px) {
        .detail-info-grid,
        .detail-summary {
            grid-template-columns: 1fr;
        }

        .detail-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .detail-table-wrapper {
            overflow-x: auto;
        }

        .detail-table {
            min-width: 600px;
        }
    }
</style>


<div class="detail-page">

    <div class="detail-header">

        <div>
            <h1>Detail Stok Barang</h1>

            <p>
                Informasi persediaan barang pada setiap lokasi penyimpanan.
            </p>
        </div>

        <a href="{{ route('gudang.stok.index') }}"
           class="detail-back">
            ← Kembali
        </a>

    </div>


    {{-- INFORMASI BARANG --}}
    <div class="detail-card">

        <div class="detail-card-heading">
            Informasi Barang
        </div>

        <div class="detail-card-body">

            <div class="detail-info-grid">

                <div>
                    <div class="detail-info-label">
                        Kode Barang
                    </div>

                    <div class="detail-info-value">
                        {{ $item->code }}
                    </div>
                </div>


                <div>
                    <div class="detail-info-label">
                        Nomor Part
                    </div>

                    <div class="detail-info-value">
                        {{ $item->part_number ?: '-' }}
                    </div>
                </div>


                <div>
                    <div class="detail-info-label">
                        Nama Barang
                    </div>

                    <div class="detail-info-value">
                        {{ $item->name }}
                    </div>
                </div>


                <div>
                    <div class="detail-info-label">
                        Satuan
                    </div>

                    <div class="detail-info-value">
                        {{ $item->unit }}
                    </div>
                </div>


                <div>
                    <div class="detail-info-label">
                        Tipe Kendaraan
                    </div>

                    <div class="detail-info-value">
                        {{ $item->vehicleTypes->pluck('name')->join(', ') ?: '-' }}
                    </div>
                </div>


                <div>
                    <div class="detail-info-label">
                        Keterangan
                    </div>

                    <div class="detail-info-value">
                        {{ $item->description ?: '-' }}
                    </div>
                </div>

            </div>

        </div>

    </div>


    {{-- RINGKASAN --}}
    <div class="detail-summary">

        <div class="detail-summary-card">
            <small>Total Stok Seluruh Lokasi</small>

            <strong>
                {{ number_format($totalStock) }}
            </strong>
        </div>


        <div class="detail-summary-card">
            <small>Total Stok Minimum</small>

            <strong>
                {{ number_format($totalMinimum) }}
            </strong>
        </div>

    </div>


    {{-- STOK SETIAP LOKASI --}}
    <div class="detail-card">

        <div class="detail-card-heading">
            Rincian Stok per Lokasi
        </div>

        <div class="detail-table-wrapper">

            <table class="detail-table">

                <thead>
                    <tr>
                        <th>Lokasi</th>
                        <th>Kode Rak</th>
                        <th>Jumlah Stok</th>
                        <th>Stok Minimum</th>
                        <th>Kondisi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($item->stocks as $stock)

                        @php
                            if ($stock->quantity <= 0) {
                                $status = 'Stok habis';
                                $statusClass = 'detail-danger';
                            } elseif ($stock->quantity <= $stock->minimum_stock) {
                                $status = 'Di bawah minimum';
                                $statusClass = 'detail-warning';
                            } else {
                                $status = 'Stok aman';
                                $statusClass = 'detail-success';
                            }
                        @endphp

                        <tr>

                            <td>
                                <strong>
                                    {{ $stock->location?->name ?? '-' }}
                                </strong>
                            </td>

                            <td>
                                {{ $stock->rack?->code ?? '-' }}
                            </td>

                            <td>
                                {{ number_format($stock->quantity) }}
                                {{ $item->unit }}
                            </td>

                            <td>
                                {{ number_format($stock->minimum_stock) }}
                                {{ $item->unit }}
                            </td>

                            <td>
                                <span class="detail-status {{ $statusClass }}">
                                    {{ $status }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" style="text-align:center;padding:30px">
                                Data stok belum tersedia.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
