@extends('layouts.gudang')

@section('title', 'Master Data Barang')
@section('breadcrumb', 'Master Data Barang')

@section('content')

@php
    // Menentukan apakah modal perlu dibuka kembali
    // ketika validasi form Tambah Barang gagal.
    $createErrorFields = [
        'code',
        'part_number',
        'name',
        'unit',
        'description',
        'vehicle_types',
        'rack_gudang_id',
        'rack_bengkel_id',
        'minimum_stock_gudang',
        'minimum_stock_bengkel',
    ];

    $createModalHasErrors = collect($errors->keys())->contains(
        fn($key) => in_array($key, $createErrorFields, true)
            || str_starts_with($key, 'vehicle_types.')
    );
@endphp

<style>
    .barang-page {
        color: #1e293b;
    }

    /* HEADER */

    .barang-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
        gap: 15px;
    }

    .barang-header h1 {
        font-size: 25px;
        font-weight: 750;
        margin: 0 0 7px;
    }

    .barang-header p {
        color: #8490a0;
        font-size: 13px;
        margin: 0;
    }

    .btn-primary {
        background: #3269d6;
        color: white;
        border: 0;
        padding: 12px 17px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 650;
        cursor: pointer;
        white-space: nowrap;
    }

    .btn-primary:hover {
        background: #2558bd;
    }

    /* NOTIFICATION */

    .alert-success {
        background: #dcf5e9;
        color: #21845c;
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 16px;
        font-size: 12px;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 16px;
        font-size: 12px;
    }

    /* PANEL */

    .barang-panel {
        background: white;
        border: 1px solid #e4eaf1;
        border-radius: 13px;
        overflow: hidden;
    }

    .panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 19px 20px;
        font-size: 14px;
        font-weight: 700;
        border-bottom: 1px solid #e9edf2;
    }

    .panel-count {
        color: #8490a0;
        font-size: 11px;
        font-weight: 500;
    }

    /* FILTER */

    .barang-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        padding: 17px 20px;
        border-bottom: 1px solid #e9edf2;
    }

    .barang-filter input,
    .barang-filter select {
        height: 38px;
        border: 1px solid #dce3ed;
        border-radius: 9px;
        padding: 0 12px;
        font-size: 12px;
        background: white;
        outline: none;
    }

    .barang-filter input {
        width: 220px;
    }

    .barang-filter select {
        min-width: 145px;
    }

    .barang-filter input:focus,
    .barang-filter select:focus {
        border-color: #3269d6;
    }

    .filter-submit {
        background: #3269d6;
        color: white;
        border: 0;
        border-radius: 9px;
        padding: 0 17px;
        font-size: 12px;
        cursor: pointer;
    }

    .filter-reset {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 14px;
        height: 38px;
        border: 1px solid #dce3ed;
        border-radius: 9px;
        color: #64748b;
        font-size: 12px;
        text-decoration: none;
    }

    /* TABLE */

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .barang-table {
        width: 100%;
        border-collapse: collapse;
        white-space: nowrap;
    }

    .barang-table th {
        background: #f8fafc;
        color: #8490a0;
        font-size: 10px;
        font-weight: 650;
        padding: 14px 15px;
        text-align: left;
        border-bottom: 1px solid #e9edf2;
    }

    .barang-table td {
        padding: 13px 15px;
        font-size: 11px;
        border-bottom: 1px solid #edf0f4;
        vertical-align: middle;
    }

    .barang-table tbody tr:hover {
        background: #fafcff;
    }

    .barang-name {
        font-weight: 700;
        color: #263449;
    }

    .barang-sub {
        display: block;
        color: #8490a0;
        font-size: 10px;
        margin-top: 5px;
    }

    .rack-badge {
        display: inline-block;
        background: #eaf1ff;
        color: #3565b3;
        padding: 5px 9px;
        border-radius: 7px;
        font-size: 10px;
        margin: 2px 0;
    }

    .minimum-info {
        display: block;
        color: #64748b;
        font-size: 10px;
        line-height: 1.8;
    }

    /* STATUS */

    .status-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
    }

    .status-empty {
        background: #fee2e2;
        color: #bd3434;
    }

    .status-low {
        background: #fff0ce;
        color: #a46b0b;
    }

    .status-safe {
        background: #dcf5e9;
        color: #21845c;
    }

    /* ACTION */

    .action-group {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #dce3ed;
        background: white;
        color: #263449;
        padding: 8px 11px;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
    }

    .action-btn:hover {
        background: #f1f5f9;
    }

    .action-delete {
        background: #fff1f2;
        border-color: #fecdd3;
        color: #ce3947;
    }

    .action-delete:hover {
        background: #fee2e2;
    }

    .delete-form {
        display: inline-flex;
        margin: 0;
    }

    .empty-row {
        text-align: center;
        padding: 35px !important;
        color: #8490a0;
    }

    /* PAGINATION */

    .table-footer {
        padding: 15px 19px;
        font-size: 11px;
        color: #8490a0;
    }

    .table-pagination {
        padding: 0 19px 15px;
    }

    /* MODAL */

    .barang-modal {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        background: rgba(15, 23, 42, .58);
    }

    .barang-modal.open {
        display: flex;
    }

    .modal-card {
        width: 100%;
        max-width: 760px;
        max-height: 90vh;
        overflow-y: auto;
        background: white;
        border-radius: 14px;
        box-shadow: 0 20px 60px rgba(0,0,0,.18);
    }

    .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 17px 20px;
        border-bottom: 1px solid #e9edf2;
        position: sticky;
        top: 0;
        background: white;
        z-index: 2;
    }

    .modal-header h2 {
        font-size: 14px;
        font-weight: 750;
        margin: 0;
    }

    .modal-close {
        width: 39px;
        height: 39px;
        border: 1px solid #dce3ed;
        background: white;
        border-radius: 9px;
        font-size: 21px;
        cursor: pointer;
    }

    .modal-body {
        padding: 22px;
    }

    /* FORM */

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px 14px;
    }

    .form-field label {
        display: block;
        font-size: 11px;
        font-weight: 650;
        margin-bottom: 8px;
    }

    .form-field input,
    .form-field select,
    .form-field textarea {
        width: 100%;
        min-height: 41px;
        padding: 10px 11px;
        border: 1px solid #dce3ed;
        border-radius: 8px;
        font-size: 12px;
        background: white;
        outline: none;
        box-sizing: border-box;
    }

    .form-field textarea {
        resize: vertical;
        min-height: 80px;
    }

    .form-field input:focus,
    .form-field select:focus,
    .form-field textarea:focus {
        border-color: #3269d6;
    }

    .form-field.full {
        grid-column: 1 / -1;
    }

    .field-error {
        color: #dc2626;
        font-size: 10px;
        margin-top: 5px;
    }

    /* LOCATION */

    .location-title {
        font-size: 12px;
        font-weight: 700;
        margin: 22px 0 12px;
    }

    .location-table {
        border: 1px solid #e5eaf0;
        border-radius: 9px;
        overflow: hidden;
    }

    .location-row {
        display: grid;
        grid-template-columns: 140px 1fr 145px;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border-bottom: 1px solid #edf0f4;
    }

    .location-row:last-child {
        border-bottom: 0;
    }

    .location-row.header {
        background: #f8fafc;
        color: #8490a0;
        font-size: 10px;
        font-weight: 650;
    }

    .location-row strong {
        font-size: 11px;
    }

    .location-row input,
    .location-row select {
        width: 100%;
        height: 37px;
        border: 1px solid #dce3ed;
        border-radius: 7px;
        padding: 0 9px;
        font-size: 11px;
        background: white;
        box-sizing: border-box;
    }

    /* VEHICLE */

    .vehicle-title {
        font-size: 11px;
        font-weight: 650;
        margin: 22px 0 10px;
    }

    .vehicle-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 9px;
    }

    .vehicle-option {
        display: flex;
        align-items: center;
        gap: 7px;
        border: 1px solid #e5eaf0;
        border-radius: 8px;
        padding: 10px;
        font-size: 11px;
        cursor: pointer;
    }

    .vehicle-option input {
        accent-color: #3269d6;
    }

    /* MODAL ACTIONS */

    .modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        padding: 16px 20px;
        border-top: 1px solid #e9edf2;
        position: sticky;
        bottom: 0;
        background: white;
    }

    .btn-cancel {
        border: 1px solid #dce3ed;
        background: white;
        padding: 10px 17px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-save {
        background: #3269d6;
        color: white;
        border: 0;
        padding: 10px 18px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 650;
        cursor: pointer;
    }

    .btn-save:hover {
        background: #2558bd;
    }

    @media(max-width: 700px) {

        .barang-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .barang-filter {
            flex-direction: column;
        }

        .barang-filter input,
        .barang-filter select,
        .barang-filter button,
        .filter-reset {
            width: 100%;
            height: 40px;
            box-sizing: border-box;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-field.full {
            grid-column: auto;
        }

        .location-row {
            grid-template-columns: 1fr;
        }

        .location-row.header {
            display: none;
        }

        .vehicle-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .action-group {
            flex-wrap: wrap;
        }
    }
</style>


<div class="barang-page">

    <!-- HEADER -->
    <div class="barang-header">

        <div>
            <h1>Master Data Barang</h1>

            <p>
                Kelola data spare part: tambah, lihat detail,
                ubah, dan hapus data yang memenuhi syarat.
            </p>
        </div>

        <button
            type="button"
            class="btn-primary"
            id="openBarangModal">

            + Tambah Barang

        </button>

    </div>



    {{-- NOTIFIKASI BERHASIL --}}
    @if(session('success'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            <div class="flex items-center gap-2">
                <span>✓</span>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    {{-- NOTIFIKASI ERROR --}}
    @if(session('error'))
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif



    <!-- TABEL BARANG -->
    <div class="barang-panel">

        <div class="panel-heading">

            <span>Daftar Barang</span>

            <span class="panel-count">
                Total {{ $totalItems }} jenis barang
            </span>

        </div>


        <!-- FILTER -->
        <form
            method="GET"
            action="{{ route('gudang.barang.index') }}"
            class="barang-filter">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari kode, nama, nomor part">

            <select name="rack_id">

                <option value="">
                    Semua rak
                </option>

                @foreach($racks as $rack)

                    <option
                        value="{{ $rack->id }}"
                        @selected(request('rack_id') == $rack->id)>

                        {{ $rack->code }}
                        -
                        {{ $rack->location?->name ?? $rack->location?->code }}

                    </option>

                @endforeach

            </select>


            <select name="condition">

                <option
                    value="all"
                    @selected(request('condition', 'all') == 'all')>

                    Semua kondisi

                </option>

                <option
                    value="habis"
                    @selected(request('condition') == 'habis')>

                    Stok habis

                </option>

                <option
                    value="lokasi_kosong"
                    @selected(request('condition') == 'lokasi_kosong')>

                    Salah satu lokasi kosong

                </option>

                <option
                    value="minimum"
                    @selected(request('condition') == 'minimum')>

                    Mencapai / di bawah minimum

                </option>

                <option
                    value="aman"
                    @selected(request('condition') == 'aman')>

                    Aman

                </option>

            </select>


            <button type="submit" class="filter-submit">
                Terapkan
            </button>

            <a
                href="{{ route('gudang.barang.index') }}"
                class="filter-reset">

                Reset

            </a>

        </form>


        <!-- TABEL -->
        <div class="table-wrapper">

            <table class="barang-table">

                <thead>

                    <tr>
                        <th>Barang</th>
                        <th>Rak</th>
                        <th>Stok Gudang</th>
                        <th>Stok Bengkel</th>
                        <th>Minimum G / B</th>
                        <th>Kondisi</th>
                        <th>Aksi</th>
                    </tr>

                </thead>


                <tbody>

                    @forelse($items as $item)

                        @php

                            // AMBIL STOK GUDANG
                            $gudang = $item->stocks->first(
                                fn($s) => $s->location?->code === 'GUDANG'
                            );

                            // AMBIL STOK BENGKEL
                            $bengkel = $item->stocks->first(
                                fn($s) => $s->location?->code === 'BENGKEL'
                            );

                            // JUMLAH STOK
                            $stokG = (int) ($gudang?->quantity ?? 0);

                            $stokB = (int) ($bengkel?->quantity ?? 0);

                            // MINIMUM PER LOKASI
                            $minimumG = (int) ($gudang?->minimum_stock ?? 0);

                            $minimumB = (int) ($bengkel?->minimum_stock ?? 0);


                            // KONDISI HABIS
                            $habis = $stokG === 0 && $stokB === 0;


                            // SALAH SATU LOKASI KOSONG
                            $lokasiKosong = !$habis
                                && ($stokG === 0 || $stokB === 0);


                            // STOK GUDANG MENCAPAI MINIMUM
                            $minimumGudang = $minimumG > 0
                                && $stokG <= $minimumG;


                            // STOK BENGKEL MENCAPAI MINIMUM
                            $minimumBengkel = $minimumB > 0
                                && $stokB <= $minimumB;


                            // KONDISI MINIMUM
                            $diBawahMinimum = !$habis
                                && !$lokasiKosong
                                && ($minimumGudang || $minimumBengkel);


                            // KODE RAK PER LOKASI
                            $rakGudang = $gudang?->rack?->code ?? '-';

                            $rakBengkel = $bengkel?->rack?->code ?? '-';

                        @endphp


                        <tr>

                            <!-- BARANG -->
                            <td>

                                <span class="barang-name">
                                    {{ $item->name }}
                                </span>

                                <span class="barang-sub">

                                    Part:
                                    {{ $item->part_number ?: '-' }}

                                    &nbsp; | &nbsp;

                                    Kode:
                                    {{ $item->code }}

                                </span>

                            </td>


                            <!-- RAK -->
                            <td>

                                <span class="rack-badge">
                                    G: {{ $rakGudang }}
                                </span>

                                <br>

                                <span class="rack-badge">
                                    B: {{ $rakBengkel }}
                                </span>

                            </td>


                            <!-- STOK GUDANG -->
                            <td>
                                {{ $stokG }}
                                {{ $item->unit }}
                            </td>


                            <!-- STOK BENGKEL -->
                            <td>
                                {{ $stokB }}
                                {{ $item->unit }}
                            </td>


                            <!-- MINIMUM PER LOKASI -->
                            <td>

                                <span class="minimum-info">
                                    Gudang: {{ $minimumG }}
                                </span>

                                <span class="minimum-info">
                                    Bengkel: {{ $minimumB }}
                                </span>

                            </td>


                            <!-- STATUS -->
                            <td>

                                @if($habis)

                                    <span class="status-badge status-empty">
                                        Stok Habis
                                    </span>

                                @elseif($lokasiKosong)

                                    <span class="status-badge status-low">
                                        Lokasi Kosong
                                    </span>

                                @elseif($diBawahMinimum)

                                    <span class="status-badge status-low">
                                        Stok Minimum
                                    </span>

                                @else

                                    <span class="status-badge status-safe">
                                        Aman
                                    </span>

                                @endif

                            </td>


                            <!-- AKSI -->
                            <td>

                                <div class="action-group">

                                    <!-- DETAIL -->
                                    <a
                                        href="{{ route('gudang.barang.show', $item->id) }}"
                                        class="action-btn">

                                        Detail

                                    </a>


                                    <!-- UBAH -->
                                    <a
                                        href="{{ route('gudang.barang.edit', $item->id) }}"
                                        class="action-btn">

                                        Ubah

                                    </a>


                                    <!-- HAPUS -->
                                    <form
                                        action="{{ route('gudang.barang.destroy', $item->id) }}"
                                        method="POST"
                                        class="delete-form"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus barang ini dari daftar aktif?')">

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-btn action-delete">

                                            Hapus

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>


                    @empty

                        <tr>

                            <td colspan="7" class="empty-row">

                                <div style="font-weight:700;margin-bottom:6px">
                                    Data barang tidak ditemukan
                                </div>

                                <span>
                                    Silakan ubah kata pencarian atau filter.
                                </span>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <!-- FOOTER -->
        <div class="table-footer">

            Menampilkan
            {{ $items->firstItem() ?? 0 }}

            sampai
            {{ $items->lastItem() ?? 0 }}

            dari
            {{ $items->total() }}

            barang

        </div>


        <!-- PAGINATION -->
        <div class="table-pagination">

            {{ $items->links() }}

        </div>

    </div>

</div>



<!-- MODAL TAMBAH BARANG -->
<div class="barang-modal {{ $errors->any() ? 'open' : '' }}"
     id="barangModal">

    <div class="modal-card">

        <!-- HEADER -->
        <div class="modal-header">

            <h2>Tambah Master Barang</h2>

            <button type="button"
                    class="modal-close"
                    data-close-modal>
                &times;
            </button>

        </div>

        <!-- FORM -->
        <form method="POST"
              action="{{ route('gudang.barang.store') }}">

            @csrf

            <div class="modal-body">

                <div class="form-grid">

                    <!-- KODE BARANG -->
                    <div class="form-field">

                        <label>Kode barang *</label>

                        <input
                            type="text"
                            name="code"
                            value="{{ old('code') }}"
                            placeholder="Contoh: SAM-2105"
                            required>

                        @error('code')
                            <div class="field-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <!-- NOMOR PART -->
                    <div class="form-field">

                        <label>Nomor part *</label>

                        <input
                            type="text"
                            name="part_number"
                            value="{{ old('part_number') }}"
                            placeholder="Nomor part dari katalog"
                            required>

                        @error('part_number')
                            <div class="field-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <!-- NAMA BARANG -->
                    <div class="form-field full">

                        <label>Nama barang *</label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Nama spare part"
                            required>

                        @error('name')
                            <div class="field-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <!-- STOK MINIMUM -->
                    <div class="form-field">

                        <label>Stok minimum *</label>

                        <input
                            type="number"
                            name="minimum_stock_gudang"
                            value="{{ old('minimum_stock_gudang', 0) }}"
                            min="0"
                            placeholder="0"
                            required>

                        @error('minimum_stock_gudang')
                            <div class="field-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <!-- KODE RAK -->
                    <div class="form-field">

                        <label>Kode rak *</label>

                        <select
                            name="rack_gudang_id"
                            required>

                            <option value="">
                                -- Pilih kode rak --
                            </option>

                            @foreach($racks->filter(
                                fn($rack) => $rack->location?->code === 'GUDANG'
                            ) as $rack)

                                <option
                                    value="{{ $rack->id }}"
                                    @selected(old('rack_gudang_id') == $rack->id)>

                                    {{ $rack->code }}

                                </option>

                            @endforeach

                        </select>

                        @error('rack_gudang_id')
                            <div class="field-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <!-- TIPE KENDARAAN -->
                    <div class="form-field full">

                        <label>
                            Tipe kendaraan / model mobil (opsional)
                        </label>

                        <input
                            type="text"
                            name="vehicle_types"
                            value="{{ old('vehicle_types') }}"
                            placeholder="Pisahkan dengan koma, misalnya Livina, X-Trail">

                        @error('vehicle_types')
                            <div class="field-error">
                                {{ $message }}
                            </div>
                        @enderror

                        <small style="
                            display:block;
                            margin-top:8px;
                            font-size:10px;
                            color:#8490a0;
                            line-height:1.6;
                        ">
                            Isi berdasarkan kecocokan part yang sudah
                            diverifikasi. Bisa dikosongkan jika data
                            belum tersedia.
                        </small>

                    </div>

                </div>

                <!-- FIELD INTERNAL UNTUK BACKEND -->
                <input type="hidden" name="unit" value="Pcs">

                <input
                    type="hidden"
                    name="minimum_stock_bengkel"
                    value="0">

            </div>


            <!-- FOOTER -->
            <div class="modal-actions">

                <button
                    type="button"
                    class="btn-cancel"
                    data-close-modal>

                    Batal

                </button>

                <button
                    type="submit"
                    class="btn-save">

                    Simpan

                </button>

            </div>

        </form>

    </div>

</div>



<!-- JAVASCRIPT MODAL -->
<script>

    document.addEventListener('DOMContentLoaded', function () {

        const barangModal = document.getElementById('barangModal');

        const openBarangModal = document.getElementById('openBarangModal');


        // BUKA MODAL
        function openModal() {

            barangModal.classList.add('open');

            document.body.style.overflow = 'hidden';

        }


        // TUTUP MODAL
        function closeModal() {

            barangModal.classList.remove('open');

            document.body.style.overflow = '';

        }


        // TOMBOL TAMBAH BARANG
        if (openBarangModal) {

            openBarangModal.addEventListener('click', openModal);

        }


        // TOMBOL BATAL DAN X
        document.querySelectorAll('[data-close-modal]').forEach(button => {

            button.addEventListener('click', closeModal);

        });


        // KLIK DI LUAR MODAL
        barangModal.addEventListener('click', function (event) {

            if (event.target === barangModal) {

                closeModal();

            }

        });


        // TOMBOL ESCAPE
        document.addEventListener('keydown', function (event) {

            if (event.key === 'Escape' && barangModal.classList.contains('open')) {

                closeModal();

            }

        });


        // JIKA MODAL TERBUKA KARENA VALIDASI GAGAL
        if (barangModal.classList.contains('open')) {

            document.body.style.overflow = 'hidden';

        }

    });

</script>

@endsection
