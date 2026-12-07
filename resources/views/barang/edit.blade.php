@extends('layouts.gudang')

@section('title', 'Ubah Barang')
@section('breadcrumb', 'Master Data Barang / Ubah Barang')

@section('content')

@php
    $gudang = $item->stocks->first(
        fn($s) => $s->location?->code === 'GUDANG'
    );

    $bengkel = $item->stocks->first(
        fn($s) => $s->location?->code === 'BENGKEL'
    );

    $selectedVehicles = old(
        'vehicle_types',
        $item->vehicleTypes->pluck('id')->all()
    );
@endphp

<style>
    .edit-page {
        color:#263449;
    }

    .edit-heading {
        margin-bottom:22px;
    }

    .edit-heading h1 {
        font-size:24px;
        font-weight:750;
        margin-bottom:7px;
    }

    .edit-heading p {
        font-size:12px;
        color:#8490a0;
    }

    .edit-card {
        background:white;
        border:1px solid #e5eaf0;
        border-radius:12px;
        padding:23px;
        margin-bottom:18px;
    }

    .edit-card h3 {
        font-size:14px;
        font-weight:700;
        margin-bottom:18px;
    }

    .edit-grid {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:17px;
    }

    .edit-field label {
        display:block;
        font-size:11px;
        font-weight:650;
        margin-bottom:8px;
    }

    .edit-field input,
    .edit-field select,
    .edit-field textarea {
        width:100%;
        padding:11px;
        border:1px solid #dce3ed;
        border-radius:8px;
        font-size:12px;
        background:white;
        outline:none;
    }

    .edit-field input:focus,
    .edit-field select:focus,
    .edit-field textarea:focus {
        border-color:#3269d6;
    }

    .edit-full {
        grid-column:1/-1;
    }

    .edit-error {
        color:#dc2626;
        font-size:10px;
        margin-top:5px;
    }

    .edit-location {
        display:grid;
        grid-template-columns:140px 1fr 150px;
        align-items:center;
        gap:13px;
        padding:13px;
        border-bottom:1px solid #edf0f4;
    }

    .edit-location:last-child {
        border-bottom:0;
    }

    .edit-location strong {
        font-size:12px;
    }

    .edit-location select,
    .edit-location input {
        width:100%;
        height:39px;
        border:1px solid #dce3ed;
        border-radius:8px;
        padding:0 9px;
        font-size:11px;
        background:white;
    }

    .edit-location-header {
        background:#f8fafc;
        color:#8490a0;
        font-size:10px;
        font-weight:650;
    }

    .edit-vehicle-grid {
        display:grid;
        grid-template-columns:repeat(4,minmax(0,1fr));
        gap:9px;
    }

    .edit-vehicle {
        display:flex;
        align-items:center;
        gap:8px;
        padding:11px;
        border:1px solid #e5eaf0;
        border-radius:8px;
        font-size:11px;
        cursor:pointer;
    }

    .edit-vehicle input {
        accent-color:#3269d6;
    }

    .edit-info {
        padding:13px;
        border-radius:9px;
        background:#eff6ff;
        color:#3565b3;
        font-size:11px;
        line-height:1.6;
        margin-top:17px;
    }

    .edit-actions {
        display:flex;
        justify-content:flex-end;
        gap:9px;
        margin-top:20px;
    }

    .edit-cancel {
        padding:12px 18px;
        border:1px solid #dce3ed;
        border-radius:8px;
        font-size:12px;
        color:#475569;
    }

    .edit-save {
        padding:12px 19px;
        border:0;
        border-radius:8px;
        background:#3269d6;
        color:white;
        font-size:12px;
        font-weight:650;
        cursor:pointer;
    }

    @media(max-width:650px) {
        .edit-grid {
            grid-template-columns:1fr;
        }

        .edit-full {
            grid-column:auto;
        }

        .edit-location {
            grid-template-columns:1fr;
        }

        .edit-location-header {
            display:none;
        }

        .edit-vehicle-grid {
            grid-template-columns:repeat(2,minmax(0,1fr));
        }
    }
</style>

<div class="edit-page">

    <div class="edit-heading">
        <h1>Ubah Data Barang</h1>
        <p>
            Perbarui identitas dan pengaturan persediaan spare part.
        </p>
    </div>

    @if($errors->any())
        <div style="background:#fee2e2;color:#991b1b;padding:13px;border-radius:8px;margin-bottom:17px;font-size:12px">
            Periksa kembali data yang kamu masukkan.
        </div>
    @endif

    <form method="POST"
        action="{{ route('gudang.barang.update', $item->id) }}">

        @csrf
        @method('PUT')

        <!-- IDENTITAS -->
        <div class="edit-card">

            <h3>Informasi Barang</h3>

            <div class="edit-grid">

                <div class="edit-field">
                    <label>Kode Barang *</label>

                    <input type="text"
                        name="code"
                        value="{{ old('code', $item->code) }}"
                        required>

                    @error('code')
                        <div class="edit-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="edit-field">
                    <label>Nomor Part</label>

                    <input type="text"
                        name="part_number"
                        value="{{ old('part_number', $item->part_number) }}"
                        placeholder="Nomor part jika tersedia">

                    @error('part_number')
                        <div class="edit-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="edit-field">
                    <label>Nama Barang *</label>

                    <input type="text"
                        name="name"
                        value="{{ old('name', $item->name) }}"
                        required>

                    @error('name')
                        <div class="edit-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="edit-field">
                    <label>Satuan *</label>

                    <select name="unit" required>

                        @foreach(['Pcs','Unit','Set','Botol','Liter','Box'] as $unit)

                            <option value="{{ $unit }}"
                                @selected(old('unit', $item->unit) == $unit)>
                                {{ $unit }}
                            </option>

                        @endforeach

                    </select>

                    @error('unit')
                        <div class="edit-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="edit-field edit-full">
                    <label>Deskripsi</label>

                    <textarea name="description"
                        rows="3">{{ old('description', $item->description) }}</textarea>

                    @error('description')
                        <div class="edit-error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

        </div>


        <!-- LOKASI -->
        <div class="edit-card">

            <h3>Pengaturan Lokasi Penyimpanan</h3>

            <div style="border:1px solid #e5eaf0;border-radius:9px;overflow:hidden">

                <div class="edit-location edit-location-header">
                    <span>Lokasi</span>
                    <span>Kode Rak</span>
                    <span>Minimum Stok</span>
                </div>

                <!-- GUDANG -->
                <div class="edit-location">

                    <strong>Gudang</strong>

                    <select name="rack_gudang_id">

                        <option value="">Belum ditentukan</option>

                        @foreach($racks->where('location_id', $locations['GUDANG']->id) as $rack)

                            <option value="{{ $rack->id }}"
                                @selected(old('rack_gudang_id', $gudang?->rack_id) == $rack->id)>

                                {{ $rack->code }} - {{ $rack->name }}

                            </option>

                        @endforeach

                    </select>

                    <input type="number"
                        name="minimum_stock_gudang"
                        min="0"
                        value="{{ old('minimum_stock_gudang', $gudang?->minimum_stock ?? 0) }}"
                        required>

                </div>

                @error('rack_gudang_id')
                    <div class="edit-error">{{ $message }}</div>
                @enderror

                @error('minimum_stock_gudang')
                    <div class="edit-error">{{ $message }}</div>
                @enderror

                <!-- BENGKEL -->
                <div class="edit-location">

                    <strong>Area Bengkel</strong>

                    <select name="rack_bengkel_id">

                        <option value="">Belum ditentukan</option>

                        @foreach($racks->where('location_id', $locations['BENGKEL']->id) as $rack)

                            <option value="{{ $rack->id }}"
                                @selected(old('rack_bengkel_id', $bengkel?->rack_id) == $rack->id)>

                                {{ $rack->code }} - {{ $rack->name }}

                            </option>

                        @endforeach

                    </select>

                    <input type="number"
                        name="minimum_stock_bengkel"
                        min="0"
                        value="{{ old('minimum_stock_bengkel', $bengkel?->minimum_stock ?? 0) }}"
                        required>

                </div>

                @error('rack_bengkel_id')
                    <div class="edit-error">{{ $message }}</div>
                @enderror

                @error('minimum_stock_bengkel')
                    <div class="edit-error">{{ $message }}</div>
                @enderror

            </div>

            <div class="edit-info">
                Jumlah stok aktual Gudang dan Area Bengkel tidak diubah
                melalui halaman ini. Perubahan jumlah stok hanya dilakukan
                melalui transaksi persediaan.
            </div>

        </div>


        <!-- KENDARAAN -->
        <div class="edit-card">

            <h3>Kesesuaian Kendaraan</h3>

            <div class="edit-vehicle-grid">

                @foreach($vehicleTypes as $type)

                    <label class="edit-vehicle">

                        <input type="checkbox"
                            name="vehicle_types[]"
                            value="{{ $type->id }}"
                            @checked(in_array($type->id, $selectedVehicles))>

                        {{ $type->name }}

                    </label>

                @endforeach

            </div>

            @error('vehicle_types')
                <div class="edit-error">{{ $message }}</div>
            @enderror

        </div>


        <div class="edit-actions">

            <a href="{{ route('gudang.barang.show', $item->id) }}"
               class="edit-cancel">
                Batal
            </a>

            <button type="submit" class="edit-save">
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

@endsection
