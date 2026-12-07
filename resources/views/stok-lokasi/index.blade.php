@extends('layouts.gudang')

@section('title', 'Stok per Lokasi')
@section('breadcrumb', 'Stok per Lokasi')

@section('content')

<style>
    .stock-page {
        color: #1e293b;
    }

    .stock-heading {
        display: flex;
        justify-content: space-between;
        margin-bottom: 22px;
    }

    .stock-heading h1 {
        font-size: 25px;
        font-weight: 750;
        margin: 0 0 7px;
    }

    .stock-heading p {
        color: #8490a0;
        font-size: 13px;
        margin: 0;
        line-height: 1.6;
    }

    .stock-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }

    .stock-stat {
        background: white;
        border: 1px solid #e4eaf1;
        border-radius: 13px;
        padding: 20px;
        min-height: 145px;
    }

    .stock-stat-label {
        font-size: 12px;
        color: #8490a0;
        margin-bottom: 17px;
    }

    .stock-stat-number {
        font-size: 27px;
        font-weight: 750;
        margin-bottom: 8px;
    }

    .stock-stat-description {
        font-size: 11px;
        color: #8490a0;
    }

    .stock-panel {
        background: white;
        border: 1px solid #e4eaf1;
        border-radius: 13px;
        overflow: hidden;
    }

    .stock-panel-header {
        padding: 19px 20px;
        border-bottom: 1px solid #e9edf2;
        font-size: 14px;
        font-weight: 700;
    }

    .stock-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        padding: 17px 20px;
        border-bottom: 1px solid #e9edf2;
    }

    .stock-filters input,
    .stock-filters select {
        height: 39px;
        padding: 0 12px;
        border: 1px solid #dce3ed;
        border-radius: 9px;
        background: white;
        color: #334155;
        font-size: 12px;
        outline: none;
    }

    .stock-filters input {
        width: 195px;
    }

    .stock-filters select {
        min-width: 125px;
    }

    .stock-filter-button {
        border: none;
        border-radius: 8px;
        padding: 0 15px;
        background: #3269d6;
        color: white;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .stock-reset {
        display: inline-flex;
        align-items: center;
        padding: 0 12px;
        height: 39px;
        border: 1px solid #dce3ed;
        border-radius: 8px;
        text-decoration: none;
        color: #475569;
        font-size: 12px;
    }

    .stock-table-wrapper {
        overflow-x: auto;
    }

    .stock-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
    }

    .stock-table thead {
        background: #f8fafc;
    }

    .stock-table th {
        padding: 14px 15px;
        color: #8490a0;
        font-size: 10px;
        text-align: left;
        white-space: nowrap;
    }

    .stock-table td {
        padding: 14px 15px;
        border-top: 1px solid #edf0f4;
        font-size: 12px;
        vertical-align: middle;
    }

    .stock-table tbody tr:hover {
        background: #fafcff;
    }

    .stock-item-name {
        font-weight: 650;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .stock-item-code {
        color: #8490a0;
        font-size: 10px;
    }

    .stock-rack-list {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .stock-rack-badge {
        display: inline-block;
        width: fit-content;
        padding: 5px 8px;
        border-radius: 20px;
        background: #e8efff;
        color: #3269d6;
        font-size: 10px;
        white-space: nowrap;
    }

    .stock-quantity {
        font-size: 13px;
        font-weight: 600;
    }

    .stock-minimum {
        font-weight: 600;
    }

    .stock-status {
        display: inline-flex;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 10px;
        white-space: nowrap;
    }

    .stock-status-danger {
        background: #fee2e2;
        color: #b42332;
    }

    .stock-status-warning {
        background: #fff1cc;
        color: #946200;
    }

    .stock-status-success {
        background: #dcf5e9;
        color: #21845c;
    }

    .stock-detail-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 14px;
        border: 1px solid #dce3ed;
        border-radius: 8px;
        background: white;
        color: #1e293b;
        font-size: 11px;
        font-weight: 650;
        text-decoration: none;
    }

    .stock-detail-button:hover {
        background: #f8fafc;
    }

    .stock-empty {
        text-align: center;
        padding: 45px 15px !important;
        color: #8490a0;
    }

    .stock-footer {
        padding: 14px 20px;
        border-top: 1px solid #edf0f4;
        color: #8490a0;
        font-size: 11px;
    }

    .stock-pagination {
        padding: 12px 20px;
    }

    .stock-alert {
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 17px;
        font-size: 12px;
    }

    .stock-alert-success {
        background: #dcf5e9;
        color: #21845c;
    }

    .stock-alert-error {
        background: #fee2e2;
        color: #991b1b;
    }

    @media(max-width: 1050px) {
        .stock-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 600px) {
        .stock-heading {
            flex-direction: column;
        }

        .stock-stats {
            grid-template-columns: 1fr;
        }

        .stock-filters input,
        .stock-filters select {
            width: 100%;
        }

        .stock-filter-button {
            height: 39px;
        }
    }
</style>


<div class="stock-page">

    {{-- HEADER --}}
    <div class="stock-heading">
        <div>
            <h1>Stok per Lokasi</h1>

            <p>
                Pantau saldo barang di Gudang dan Area Bengkel,
                termasuk kode rak penyimpanan berdasarkan lokasi.
            </p>
        </div>
    </div>


    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="stock-alert stock-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="stock-alert stock-alert-error">
            {{ session('error') }}
        </div>
    @endif


    {{-- RINGKASAN --}}
    <div class="stock-stats">

        <div class="stock-stat">
            <div class="stock-stat-label">
                Jenis Barang
            </div>

            <div class="stock-stat-number">
                {{ number_format($totalItems) }}
            </div>

            <div class="stock-stat-description">
                Master data barang
            </div>
        </div>


        <div class="stock-stat">
            <div class="stock-stat-label">
                Stok Gudang
            </div>

            <div class="stock-stat-number">
                {{ number_format($totalGudang) }}
            </div>

            <div class="stock-stat-description">
                Total unit di Gudang
            </div>
        </div>


        <div class="stock-stat">
            <div class="stock-stat-label">
                Stok Area Bengkel
            </div>

            <div class="stock-stat-number">
                {{ number_format($totalBengkel) }}
            </div>

            <div class="stock-stat-description">
                Total unit di Area Bengkel
            </div>
        </div>


        <div class="stock-stat">
            <div class="stock-stat-label">
                Barang stok nol
            </div>

            <div class="stock-stat-number">
                {{ number_format($zeroStockItems) }}
            </div>

            <div class="stock-stat-description">
                Minimal satu lokasi memiliki stok nol
            </div>
        </div>

    </div>


    {{-- TABEL STOK --}}
    <div class="stock-panel">

        <div class="stock-panel-header">
            Stok per Lokasi
        </div>


        {{-- FILTER --}}
        <form method="GET"
              action="{{ route('gudang.stok.index') }}"
              class="stock-filters">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari kode, nama, nomor part..."
            >


            <select name="location_id">

                <option value="">
                    Semua lokasi
                </option>

                @foreach($locations as $location)

                    <option
                        value="{{ $location->id }}"
                        @selected(request('location_id') == $location->id)
                    >
                        {{ $location->name }}
                    </option>

                @endforeach

            </select>


            <select name="rack_id">

                <option value="">
                    Semua rak
                </option>

                @foreach($racks as $rack)

                    <option
                        value="{{ $rack->id }}"
                        @selected(request('rack_id') == $rack->id)
                    >
                        {{ $rack->code }} - {{ $rack->location?->name }}
                    </option>

                @endforeach

            </select>


            <select name="condition">

                <option value="all">
                    Semua kondisi
                </option>

                <option value="habis"
                    @selected(request('condition') == 'habis')>
                    Stok habis
                </option>

                <option value="lokasi_kosong"
                    @selected(request('condition') == 'lokasi_kosong')>
                    Salah satu lokasi kosong
                </option>

                <option value="minimum"
                    @selected(request('condition') == 'minimum')>
                    Di bawah minimum
                </option>

                <option value="aman"
                    @selected(request('condition') == 'aman')>
                    Stok aman
                </option>

            </select>


            <button type="submit" class="stock-filter-button">
                Terapkan
            </button>


            <a href="{{ route('gudang.stok.index') }}"
               class="stock-reset">
                Reset
            </a>

        </form>


        {{-- DATA --}}
        <div class="stock-table-wrapper">

            <table class="stock-table">

                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Kode Rak</th>
                        <th>Gudang</th>
                        <th>Area Bengkel</th>
                        <th>Minimum</th>
                        <th>Kondisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>


                <tbody>

                    @forelse($items as $item)

                        @php
                            $statusClass = match($item->condition_key) {
                                'habis' => 'stock-status-danger',
                                'lokasi_kosong' => 'stock-status-warning',
                                'minimum' => 'stock-status-warning',
                                default => 'stock-status-success',
                            };
                        @endphp

                        <tr>

                            {{-- BARANG --}}
                            <td>
                                <div class="stock-item-name">
                                    {{ $item->name }}
                                </div>

                                <div class="stock-item-code">
                                    {{ $item->code }}
                                    @if($item->part_number)
                                        · {{ $item->part_number }}
                                    @endif
                                </div>
                            </td>


                            {{-- KODE RAK --}}
                            <td>
                                <div class="stock-rack-list">

                                    @if($item->gudang_rack_code)
                                        <span class="stock-rack-badge">
                                            G: {{ $item->gudang_rack_code }}
                                        </span>
                                    @endif

                                    @if($item->bengkel_rack_code)
                                        <span class="stock-rack-badge">
                                            B: {{ $item->bengkel_rack_code }}
                                        </span>
                                    @endif

                                    @if(!$item->gudang_rack_code && !$item->bengkel_rack_code)
                                        -
                                    @endif

                                </div>
                            </td>


                            {{-- STOK GUDANG --}}
                            <td>
                                <span class="stock-quantity">
                                    {{ number_format($item->gudang_quantity) }}
                                </span>
                            </td>


                            {{-- STOK BENGKEL --}}
                            <td>
                                <span class="stock-quantity">
                                    {{ number_format($item->bengkel_quantity) }}
                                </span>
                            </td>


                            {{-- MINIMUM --}}
                            <td>
                                <span class="stock-minimum">
                                    {{ number_format($item->total_minimum) }}
                                </span>
                            </td>


                            {{-- KONDISI --}}
                            <td>
                                <span class="stock-status {{ $statusClass }}">
                                    {{ $item->condition_label }}
                                </span>
                            </td>


                            {{-- DETAIL --}}
                            <td>
                                <a
                                    href="{{ route('gudang.stok.show', $item) }}"
                                    class="stock-detail-button"
                                >
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="stock-empty">
                                <strong>Data stok tidak ditemukan</strong>

                                <div style="margin-top:7px">
                                    Coba ubah kata pencarian atau filter.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- FOOTER --}}
        <div class="stock-footer">

            Menampilkan
            {{ $items->firstItem() ?? 0 }}
            sampai
            {{ $items->lastItem() ?? 0 }}
            dari
            {{ $items->total() }}
            barang

        </div>


        {{-- PAGINATION --}}
        <div class="stock-pagination">
            {{ $items->links() }}
        </div>

    </div>

</div>

@endsection
