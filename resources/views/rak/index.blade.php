@extends('layouts.gudang')

@section('title', 'Master Rak')
@section('breadcrumb', 'Master Rak')

@section('content')

@php
    $showRackModal = ($showModal ?? false) || $errors->any();
@endphp

<style>
    .rack-page {
        color: #1e293b;
    }

    .rack-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .rack-header h1 {
        font-size: 25px;
        font-weight: 750;
        margin: 0 0 7px;
    }

    .rack-header p {
        color: #8490a0;
        font-size: 13px;
        line-height: 1.6;
        margin: 0;
        max-width: 750px;
    }

    .rack-btn-primary {
        background: #3269d6;
        color: white;
        border: 0;
        padding: 12px 17px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 650;
        cursor: pointer;
        white-space: nowrap;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .rack-btn-primary:hover {
        background: #2558bd;
        color: white;
    }

    /* NOTIFIKASI */

    .rack-alert {
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 17px;
        font-size: 12px;
    }

    .rack-alert-success {
        background: #dcf5e9;
        color: #21845c;
        border: 1px solid #bcebd3;
    }

    .rack-alert-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    /* RINGKASAN */

    .rack-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }

    .rack-stat-card {
        background: white;
        border: 1px solid #e4eaf1;
        border-radius: 13px;
        padding: 20px;
        min-height: 140px;
    }

    .rack-stat-label {
        font-size: 12px;
        color: #8490a0;
        margin-bottom: 15px;
    }

    .rack-stat-number {
        font-size: 28px;
        font-weight: 750;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .rack-stat-description {
        font-size: 11px;
        color: #8490a0;
    }

    /* PANEL */

    .rack-panel {
        background: white;
        border: 1px solid #e4eaf1;
        border-radius: 13px;
        overflow: hidden;
    }

    .rack-panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 19px 20px;
        font-size: 14px;
        font-weight: 700;
        border-bottom: 1px solid #e9edf2;
    }

    .rack-panel-count {
        font-size: 11px;
        font-weight: 500;
        color: #8490a0;
    }

    /* FILTER */

    .rack-filter {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 9px;
        padding: 17px 20px;
        border-bottom: 1px solid #e9edf2;
    }

    .rack-filter input,
    .rack-filter select {
        height: 39px;
        padding: 0 12px;
        border: 1px solid #dce3ed;
        border-radius: 9px;
        background: white;
        color: #334155;
        font-size: 12px;
        outline: none;
    }

    .rack-filter input {
        width: 195px;
    }

    .rack-filter select {
        min-width: 145px;
    }

    .rack-filter input:focus,
    .rack-filter select:focus {
        border-color: #3269d6;
    }

    .rack-filter-submit {
        height: 39px;
        padding: 0 16px;
        border: 0;
        border-radius: 8px;
        background: #3269d6;
        color: white;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .rack-filter-reset {
        display: inline-flex;
        align-items: center;
        height: 39px;
        padding: 0 12px;
        border: 1px solid #dce3ed;
        border-radius: 8px;
        text-decoration: none;
        color: #475569;
        font-size: 12px;
    }

    /* TABEL */

    .rack-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .rack-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .rack-table thead {
        background: #f8fafc;
    }

    .rack-table th {
        padding: 14px 15px;
        text-align: left;
        color: #8490a0;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .rack-table td {
        padding: 14px 15px;
        border-top: 1px solid #edf0f4;
        font-size: 12px;
        color: #334155;
        vertical-align: middle;
    }

    .rack-table tbody tr:hover {
        background: #fafcff;
    }

    .rack-code {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 29px;
        padding: 5px 9px;
        border-radius: 20px;
        background: #e8efff;
        color: #3269d6;
        font-size: 10px;
        font-weight: 650;
    }

    .rack-area {
        display: inline-flex;
        padding: 5px 9px;
        border-radius: 20px;
        background: #eff6ff;
        color: #315eaa;
        font-size: 10px;
        white-space: nowrap;
    }

    .rack-connected {
        font-weight: 600;
        color: #334155;
    }

    .rack-description {
        color: #8490a0;
        max-width: 280px;
        line-height: 1.5;
    }

    /* AKSI */

    .rack-action-group {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .rack-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 62px;
        padding: 9px 12px;
        border: 1px solid #dce3ed;
        border-radius: 8px;
        background: white;
        color: #1e293b;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .rack-action-btn:hover {
        background: #f8fafc;
    }

    .rack-action-delete {
        background: #cf3948;
        border-color: #cf3948;
        color: white;
    }

    .rack-action-delete:hover {
        background: #b92e3d;
        color: white;
    }

    .rack-empty {
        padding: 45px 20px !important;
        text-align: center;
        color: #8490a0 !important;
    }

    .rack-footer {
        padding: 14px 20px;
        border-top: 1px solid #edf0f4;
        font-size: 11px;
        color: #8490a0;
    }

    .rack-pagination {
        padding: 12px 20px;
    }

    /* MODAL */

    .rack-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(15, 35, 60, .58);
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .rack-modal.open {
        display: flex;
    }

    .rack-modal-card {
        width: 100%;
        max-width: 760px;
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,.18);
        max-height: 90vh;
        display: flex;
        flex-direction: column;
    }

    .rack-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 18px 20px;
        border-bottom: 1px solid #e9edf2;
        flex-shrink: 0;
    }

    .rack-modal-header h2 {
        margin: 0;
        font-size: 14px;
        font-weight: 750;
        color: #1e293b;
    }

    .rack-modal-close {
        width: 38px;
        height: 38px;
        border: 1px solid #dce3ed;
        border-radius: 9px;
        background: white;
        color: #334155;
        font-size: 23px;
        cursor: pointer;
    }

    .rack-modal-body {
        padding: 22px;
        overflow-y: auto;
    }

    .rack-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px 14px;
    }

    .rack-form-field {
        min-width: 0;
    }

    .rack-form-field.full {
        grid-column: 1 / -1;
    }

    .rack-form-field label {
        display: block;
        font-size: 11px;
        font-weight: 650;
        color: #334155;
        margin-bottom: 8px;
    }

    .rack-form-field input,
    .rack-form-field select,
    .rack-form-field textarea {
        width: 100%;
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid #dce3ed;
        border-radius: 8px;
        background: white;
        color: #334155;
        font-family: inherit;
        font-size: 12px;
        outline: none;
    }

    .rack-form-field textarea {
        resize: vertical;
        min-height: 85px;
    }

    .rack-form-field input:focus,
    .rack-form-field select:focus,
    .rack-form-field textarea:focus {
        border-color: #3269d6;
    }

    .rack-field-error {
        color: #dc3545;
        font-size: 10px;
        margin-top: 6px;
    }

    .rack-modal-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 9px;
        padding: 16px 20px;
        border-top: 1px solid #e9edf2;
        flex-shrink: 0;
    }

    .rack-btn-cancel {
        padding: 10px 17px;
        border: 1px solid #dce3ed;
        border-radius: 8px;
        background: white;
        color: #334155;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .rack-btn-save {
        padding: 10px 19px;
        border: 0;
        border-radius: 8px;
        background: #3269d6;
        color: white;
        font-size: 12px;
        font-weight: 650;
        cursor: pointer;
    }

    /* RESPONSIVE */

    @media(max-width: 900px) {
        .rack-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 600px) {
        .rack-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .rack-stats {
            grid-template-columns: 1fr;
        }

        .rack-form-grid {
            grid-template-columns: 1fr;
        }

        .rack-form-field.full {
            grid-column: auto;
        }

        .rack-filter input,
        .rack-filter select {
            width: 100%;
        }

        .rack-modal {
            padding: 10px;
        }
    }
</style>


<div class="rack-page">

    {{-- HEADER --}}
    <div class="rack-header">

        <div>
            <h1>Master Rak</h1>

            <p>
                Kelola daftar rak penyimpanan Gudang dan Area Bengkel.
                Setiap rak memiliki kode dan lokasi penyimpanan masing-masing.
            </p>
        </div>

        <a href="{{ route('gudang.rak.create') }}"
           class="rack-btn-primary">

            + Tambah Rak

        </a>

    </div>


    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="rack-alert rack-alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rack-alert rack-alert-error">
            {{ session('error') }}
        </div>
    @endif


    {{-- RINGKASAN --}}
    <div class="rack-stats">

        <div class="rack-stat-card">

            <div class="rack-stat-label">
                Total Rak
            </div>

            <div class="rack-stat-number">
                {{ number_format($totalRacks) }}
            </div>

            <div class="rack-stat-description">
                Seluruh kode rak terdaftar
            </div>

        </div>


        <div class="rack-stat-card">

            <div class="rack-stat-label">
                Rak Terpakai
            </div>

            <div class="rack-stat-number">
                {{ number_format($usedRacks) }}
            </div>

            <div class="rack-stat-description">
                Terhubung dengan data stok barang
            </div>

        </div>


        <div class="rack-stat-card">

            <div class="rack-stat-label">
                Rak Belum Terpakai
            </div>

            <div class="rack-stat-number">
                {{ number_format($unusedRacks) }}
            </div>

            <div class="rack-stat-description">
                Belum terhubung dengan data stok barang
            </div>

        </div>

    </div>


    {{-- DAFTAR RAK --}}
    <div class="rack-panel">

        <div class="rack-panel-heading">

            <span>Daftar Master Rak</span>

            <span class="rack-panel-count">
                Total {{ $totalRacks }} rak
            </span>

        </div>


        {{-- FILTER --}}
        <form method="GET"
              action="{{ route('gudang.rak.index') }}"
              class="rack-filter">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari kode/nama rak...">


            <select name="location_id">

                <option value="">
                    Semua area
                </option>

                @foreach($locations as $location)

                    <option
                        value="{{ $location->id }}"
                        @selected(request('location_id') == $location->id)>

                        {{ $location->name }}

                    </option>

                @endforeach

            </select>


            <select name="status">

                <option value="">
                    Semua status rak
                </option>

                <option
                    value="terpakai"
                    @selected(request('status') == 'terpakai')>

                    Rak Terpakai

                </option>

                <option
                    value="belum_terpakai"
                    @selected(request('status') == 'belum_terpakai')>

                    Belum Terpakai

                </option>

            </select>


            <button type="submit" class="rack-filter-submit">
                Terapkan
            </button>


            <a href="{{ route('gudang.rak.index') }}"
               class="rack-filter-reset">

                Reset

            </a>

        </form>


        {{-- TABEL --}}
        <div class="rack-table-wrapper">

            <table class="rack-table">

                <thead>

                    <tr>
                        <th>Kode Rak</th>
                        <th>Nama Rak</th>
                        <th>Area</th>
                        <th>Barang Terhubung</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>

                </thead>


                <tbody>

                    @forelse($racks as $rack)

                        <tr>

                            <td>
                                <span class="rack-code">
                                    {{ $rack->code }}
                                </span>
                            </td>


                            <td>
                                <strong>
                                    {{ $rack->name }}
                                </strong>
                            </td>


                            <td>
                                <span class="rack-area">
                                    {{ $rack->location?->name ?? '-' }}
                                </span>
                            </td>


                            <td>
                                <span class="rack-connected">
                                    {{ $rack->item_stocks_count }} barang
                                </span>
                            </td>


                            <td>
                                <div class="rack-description">
                                    {{ $rack->description ?: '-' }}
                                </div>
                            </td>


                            <td>

                                <div class="rack-action-group">

                                    <a href="{{ route('gudang.rak.edit', $rack) }}"
                                       class="rack-action-btn">

                                        Ubah

                                    </a>


                                    <form
                                        action="{{ route('gudang.rak.destroy', $rack) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus rak {{ $rack->code }}?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="rack-action-btn rack-action-delete">

                                            Hapus

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="rack-empty">

                                <strong>
                                    Data rak tidak ditemukan
                                </strong>

                                <div style="margin-top:7px">
                                    Silakan ubah pencarian atau filter.
                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- FOOTER --}}
        <div class="rack-footer">

            Menampilkan
            {{ $racks->firstItem() ?? 0 }}
            sampai
            {{ $racks->lastItem() ?? 0 }}
            dari
            {{ $racks->total() }}
            rak

        </div>


        {{-- PAGINATION --}}
        <div class="rack-pagination">

            {{ $racks->links() }}

        </div>

    </div>

</div>


{{-- MODAL TAMBAH / UBAH RAK --}}
<div class="rack-modal {{ $showRackModal ? 'open' : '' }}"
     id="rackModal">

    <div class="rack-modal-card">

        <div class="rack-modal-header">

            <h2>
                {{ $editingRack ? 'Ubah Data Rak' : 'Tambah Rak' }}
            </h2>

            <button type="button"
                    class="rack-modal-close"
                    data-close-rack-modal>

                &times;

            </button>

        </div>


        <div class="rack-modal-body">

            @include('rak.form', [
                'rack' => $editingRack,
                'locations' => $locations
            ])

        </div>

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('rackModal');

    if (!modal) return;

    function closeRackModal() {
        modal.classList.remove('open');
        document.body.style.overflow = '';
    }

    document.querySelectorAll('[data-close-rack-modal]')
        .forEach(button => {
            button.addEventListener('click', closeRackModal);
        });

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeRackModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('open')) {
            closeRackModal();
        }
    });

    if (modal.classList.contains('open')) {
        document.body.style.overflow = 'hidden';
    }

});
</script>

@endsection
