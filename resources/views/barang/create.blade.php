@extends('layouts.gudang')

@section('title', 'Tambah Barang - MM Joko Motor')
@section('breadcrumb', 'Master Data Barang / Tambah Barang')

@section('content')

<style>
    .create-heading {
        margin-bottom:22px;
    }

    .create-heading h1 {
        font-size:24px;
        font-weight:750;
        margin-bottom:7px;
    }

    .create-heading p {
        font-size:13px;
        color:#8490a0;
    }

    .create-panel {
        background:white;
        border:1px solid #e5eaf0;
        border-radius:14px;
        padding:24px;
        margin-bottom:18px;
    }

    .create-panel h3 {
        font-size:14px;
        font-weight:700;
        margin-bottom:5px;
    }

    .create-description {
        font-size:11px;
        color:#8490a0;
        margin-bottom:20px;
    }

    .create-grid {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:18px;
    }

    .create-field label {
        display:block;
        font-size:12px;
        font-weight:600;
        margin-bottom:8px;
    }

    .create-field input,
    .create-field select,
    .create-field textarea {
        width:100%;
        padding:11px 13px;
        border:1px solid #dce3ed;
        border-radius:9px;
        font-size:12px;
        outline:none;
        background:white;
    }

    .create-field input:focus,
    .create-field select:focus,
    .create-field textarea:focus {
        border-color:#3269d6;
    }

    .create-field small {
        display:block;
        margin-top:6px;
        font-size:10px;
        color:#8490a0;
    }

    .create-error {
        font-size:11px;
        color:#dc2626;
        margin-top:5px;
    }

    .vehicle-grid {
        display:grid;
        grid-template-columns:repeat(4,minmax(0,1fr));
        gap:10px;
    }

    .vehicle-option {
        display:flex;
        align-items:center;
        gap:9px;
        padding:12px;
        border:1px solid #e1e7ef;
        border-radius:9px;
        font-size:12px;
        cursor:pointer;
    }

    .vehicle-option input {
        accent-color:#3269d6;
    }

    .location-grid {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:16px;
    }

    .location-box {
        border:1px solid #e1e7ef;
        border-radius:11px;
        padding:17px;
    }

    .location-box h4 {
        font-size:13px;
        font-weight:700;
        margin-bottom:16px;
    }

    .stock-info {
        padding:13px 15px;
        background:#eff6ff;
        color:#3565b3;
        border-radius:9px;
        font-size:11px;
        margin-bottom:18px;
    }

    .create-actions {
        display:flex;
        justify-content:flex-end;
        gap:10px;
        margin-top:20px;
    }

    .create-save {
        background:#3269d6;
        color:white;
        padding:12px 20px;
        border-radius:9px;
        border:0;
        font-size:12px;
        font-weight:600;
        cursor:pointer;
    }

    .create-cancel {
        border:1px solid #dce3ed;
        padding:12px 20px;
        border-radius:9px;
        font-size:12px;
        color:#475569;
    }

    @media(max-width:700px) {
        .create-grid,
        .location-grid {
            grid-template-columns:1fr;
        }

        .vehicle-grid {
            grid-template-columns:repeat(2,minmax(0,1fr));
        }
    }
</style>

@php
    $gudangLocation = $locations->get('GUDANG');
    $bengkelLocation = $locations->get('BENGKEL');
@endphp

<div class="create-heading">
    <h1>Tambah Barang</h1>
    <p>
        Masukkan identitas spare part dan pengaturan penyimpanannya.
    </p>
</div>

@if($errors->any())
    <div style="background:#fee2e2;color:#991b1b;padding:14px;border-radius:9px;margin-bottom:18px;font-size:12px">
        Terdapat kesalahan pada pengisian data. Periksa kembali form.
    </div>
@endif

@if(!$gudangLocation || !$bengkelLocation)
    <div style="background:#fee2e2;color:#991b1b;padding:15px;border-radius:9px">
        Data lokasi Gudang atau Area Bengkel belum tersedia.
        Periksa tabel locations terlebih dahulu.
    </div>
@else

<form method="POST" action="{{ route('gudang.barang.store') }}">

    @csrf

    <!-- IDENTITAS BARANG -->
    <div class="create-panel">

        <h3>Informasi Barang</h3>
        <p class="create-description">
            Identitas utama spare part MM Joko Motor.
        </p>

        <div class="create-grid">

            <div class="create-field">
                <label>Kode Barang *</label>

                <input type="text"
                    name="code"
                    value="{{ old('code') }}"
                    placeholder="Contoh: BRG001"
                    maxlength="50"
                    required>

                @error('code')
                    <div class="create-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="create-field">
                <label>Nomor Part</label>

                <input type="text"
                    name="part_number"
                    value="{{ old('part_number') }}"
                    placeholder="Contoh: SAM-2104"
                    maxlength="100">

                <small>Nomor part boleh kosong jika belum teridentifikasi.</small>

                @error('part_number')
                    <div class="create-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="create-field">
                <label>Nama Barang *</label>

                <input type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: SUPPORT SHOCK RH"
                    maxlength="150"
                    required>

                @error('name')
                    <div class="create-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="create-field">
                <label>Satuan *</label>

                <select name="unit" required>
                    <option value="">Pilih satuan</option>

                    @foreach(['Pcs','Unit','Set','Botol','Liter','Box'] as $unit)
                        <option value="{{ $unit }}"
                            @selected(old('unit', 'Pcs') == $unit)>
                            {{ $unit }}
                        </option>
                    @endforeach

                </select>

                @error('unit')
                    <div class="create-error">{{ $message }}</div>
                @enderror
            </div>

        </div>

    </div>


    <!-- TIPE KENDARAAN -->
    <div class="create-panel">

        <h3>Kesesuaian Kendaraan</h3>

        <p class="create-description">
            Pilih satu atau beberapa tipe kendaraan yang menggunakan spare part ini.
        </p>

        <div class="vehicle-grid">

            @forelse($vehicleTypes as $type)

                <label class="vehicle-option">

                    <input
                        type="checkbox"
                        name="vehicle_types[]"
                        value="{{ $type->id }}"
                        @checked(in_array($type->id, old('vehicle_types', [])))>

                    {{ $type->name }}

                </label>

            @empty

                <p>Belum ada data tipe kendaraan.</p>

            @endforelse

        </div>

        @error('vehicle_types')
            <div class="create-error">{{ $message }}</div>
        @enderror

    </div>


    <!-- LOKASI PENYIMPANAN -->
    <div class="create-panel">

        <h3>Pengaturan Lokasi Penyimpanan</h3>

        <p class="create-description">
            Tentukan rak dan batas minimum stok pada masing-masing lokasi.
        </p>

        <div class="location-grid">

            <!-- GUDANG -->
            <div class="location-box">

                <h4>Gudang</h4>

                <div class="create-field" style="margin-bottom:17px">

                    <label>Kode Rak Gudang</label>

                    <select name="rack_gudang_id">

                        <option value="">Belum ditentukan</option>

                        @foreach($racks->where('location_id', $gudangLocation->id) as $rack)

                            <option value="{{ $rack->id }}"
                                @selected(old('rack_gudang_id') == $rack->id)>

                                {{ $rack->code }} - {{ $rack->name }}

                            </option>

                        @endforeach

                    </select>

                    @error('rack_gudang_id')
                        <div class="create-error">{{ $message }}</div>
                    @enderror

                </div>

                <div class="create-field">

                    <label>Minimum Stok Gudang *</label>

                    <input
                        type="number"
                        name="minimum_stock_gudang"
                        value="{{ old('minimum_stock_gudang', 0) }}"
                        min="0"
                        required>

                    @error('minimum_stock_gudang')
                        <div class="create-error">{{ $message }}</div>
                    @enderror

                </div>

            </div>


            <!-- BENGKEL -->
            <div class="location-box">

                <h4>Area Bengkel</h4>

                <div class="create-field" style="margin-bottom:17px">

                    <label>Kode Rak Bengkel</label>

                    <select name="rack_bengkel_id">

                        <option value="">Belum ditentukan</option>

                        @foreach($racks->where('location_id', $bengkelLocation->id) as $rack)

                            <option value="{{ $rack->id }}"
                                @selected(old('rack_bengkel_id') == $rack->id)>

                                {{ $rack->code }} - {{ $rack->name }}

                            </option>

                        @endforeach

                    </select>

                    @error('rack_bengkel_id')
                        <div class="create-error">{{ $message }}</div>
                    @enderror

                </div>

                <div class="create-field">

                    <label>Minimum Stok Bengkel *</label>

                    <input
                        type="number"
                        name="minimum_stock_bengkel"
                        value="{{ old('minimum_stock_bengkel', 0) }}"
                        min="0"
                        required>

                    @error('minimum_stock_bengkel')
                        <div class="create-error">{{ $message }}</div>
                    @enderror

                </div>

            </div>

        </div>

    </div>


    <!-- KETERANGAN -->
    <div class="create-panel">

        <h3>Keterangan Tambahan</h3>

        <div class="create-field">

            <label>Deskripsi Barang</label>

            <textarea
                name="description"
                rows="4"
                placeholder="Masukkan keterangan spare part...">{{ old('description') }}</textarea>

            @error('description')
                <div class="create-error">{{ $message }}</div>
            @enderror

        </div>

    </div>


    <div class="stock-info">
        Informasi: barang yang baru ditambahkan akan memiliki stok awal
        0 di Gudang dan Area Bengkel. Jumlah stok aktual dicatat melalui
        transaksi Barang Masuk.
    </div>


    <!-- BUTTON -->
    <div class="create-actions">

        <a href="{{ route('gudang.barang.index') }}"
           class="create-cancel">
            Batal
        </a>

        <button type="submit" class="create-save">
            Simpan Barang
        </button>

    </div>

</form>

@endif

@endsection
