@extends('layouts.gudang')

@section('title', 'Master Rak - MM Joko Motor')
@section('breadcrumb', 'Master Rak')

@section('content')

<style>
    .rack-heading {
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:20px;
        margin-bottom:23px;
    }

    .rack-heading h1 {
        font-size:24px;
        font-weight:750;
        margin:0 0 8px;
    }

    .rack-heading p {
        color:#8793a3;
        font-size:13px;
        line-height:1.6;
        margin:0;
    }

    .rack-add {
        background:#3269d6;
        color:white;
        padding:12px 17px;
        border-radius:9px;
        font-size:12px;
        font-weight:600;
        white-space:nowrap;
    }

    .rack-stats {
        display:grid;
        grid-template-columns:repeat(3,minmax(0,1fr));
        gap:15px;
        margin-bottom:20px;
    }

    .rack-stat {
        background:white;
        border:1px solid #e7ecf2;
        border-radius:14px;
        padding:20px;
    }

    .rack-stat small {
        color:#8793a3;
        font-size:12px;
    }

    .rack-stat h2 {
        font-size:27px;
        margin:16px 0 7px;
        color:#1e293b;
    }

    .rack-stat p {
        font-size:11px;
        color:#8793a3;
        margin:0;
    }

    .rack-panel {
        background:white;
        border:1px solid #e3e9f0;
        border-radius:14px;
        overflow:hidden;
    }

    .rack-panel-title {
        padding:18px 20px;
        border-bottom:1px solid #e8edf3;
        font-size:13px;
        font-weight:700;
    }

    .rack-toolbar {
        display:flex;
        flex-wrap:wrap;
        gap:9px;
        padding:17px 20px;
        border-bottom:1px solid #edf0f4;
    }

    .rack-toolbar input,
    .rack-toolbar select {
        height:38px;
        padding:0 12px;
        border:1px solid #dce3ed;
        border-radius:9px;
        background:white;
        font-size:12px;
    }

    .rack-toolbar input {
        width:220px;
    }

    .rack-search-btn {
        border:0;
        background:#3269d6;
        color:white;
        padding:0 16px;
        border-radius:8px;
        cursor:pointer;
    }

    .rack-table-wrap {
        overflow-x:auto;
    }

    .rack-table {
        width:100%;
        border-collapse:collapse;
        text-align:left;
        white-space:nowrap;
    }

    .rack-table th {
        background:#f8fafc;
        color:#8490a0;
        font-size:10px;
        padding:14px 15px;
        border-bottom:1px solid #e8edf3;
    }

    .rack-table td {
        padding:14px 15px;
        font-size:11px;
        border-bottom:1px solid #edf0f4;
        color:#344054;
    }

    .rack-table tr:hover {
        background:#fafcff;
    }

    .rack-code {
        background:#eaf1ff;
        color:#3565b3;
        padding:6px 10px;
        border-radius:20px;
        font-size:10px;
        font-weight:600;
    }

    .rack-name {
        font-weight:600;
    }

    .rack-location {
        color:#475569;
    }

    .rack-note {
        color:#8793a3 !important;
        white-space:normal !important;
        min-width:200px;
    }

    .rack-actions {
        display:flex;
        gap:5px;
    }

    .rack-btn {
        padding:9px 12px;
        border:1px solid #dce3ed;
        border-radius:8px;
        background:white;
        color:#263449;
        font-size:11px;
        font-weight:600;
    }

    .rack-btn-delete {
        color:#c83b42;
        border-color:#efcaca;
        cursor:pointer;
    }

    .rack-alert {
        padding:13px 16px;
        border-radius:9px;
        margin-bottom:17px;
        font-size:13px;
    }

    .rack-success {
        background:#e1f6ec;
        color:#21845c;
    }

    .rack-error {
        background:#fee2e2;
        color:#b91c1c;
    }

    .rack-empty {
        text-align:center;
        padding:35px !important;
        color:#8793a3 !important;
    }

    .rack-footer {
        padding:15px 18px;
        border-top:1px solid #edf0f4;
        font-size:11px;
        color:#8793a3;
    }

    .rack-pagination {
        padding:12px 18px;
    }

    @media(max-width:750px) {
        .rack-heading {
            flex-direction:column;
        }

        .rack-stats {
            grid-template-columns:1fr;
        }

        .rack-toolbar input {
            width:100%;
        }
    }
</style>


<!-- HEADER -->
<div class="rack-heading">

    <div>
        <h1>Master Rak</h1>

        <p>
            Kelola daftar rak fisik Gudang dan Area Bengkel.
            Setiap rak terhubung dengan lokasi penyimpanannya.
        </p>
    </div>

    <a href="{{ route('gudang.rak.create') }}"
       class="rack-add">
        + Tambah Rak
    </a>

</div>


<!-- ALERT -->
@if(session('success'))
    <div class="rack-alert rack-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="rack-alert rack-error">
        {{ session('error') }}
    </div>
@endif


<!-- SUMMARY -->
<section class="rack-stats">

    <div class="rack-stat">
        <small>Total Rak</small>
        <h2>{{ $totalRacks }}</h2>
        <p>Seluruh rak terdaftar</p>
    </div>

    <div class="rack-stat">
        <small>Rak Gudang</small>
        <h2>{{ $rackGudangCount }}</h2>
        <p>Rak pada lokasi Gudang</p>
    </div>

    <div class="rack-stat">
        <small>Rak Area Bengkel</small>
        <h2>{{ $rackBengkelCount }}</h2>
        <p>Rak pada lokasi Area Bengkel</p>
    </div>

</section>


<!-- TABLE -->
<section class="rack-panel">

    <div class="rack-panel-title">
        Daftar Master Rak
    </div>


    <!-- SEARCH -->
    <form method="GET"
          action="{{ route('gudang.rak.index') }}"
          class="rack-toolbar">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari kode/nama rak..."
        >

        <select name="location_id">

            <option value="">Semua area</option>

            @foreach($locations as $location)

                <option value="{{ $location->id }}"
                    @selected(request('location_id') == $location->id)>

                    {{ $location->name }}

                </option>

            @endforeach

        </select>

        <button type="submit" class="rack-search-btn">
            Cari
        </button>

        <a href="{{ route('gudang.rak.index') }}"
           style="padding:10px;color:#64748b;font-size:12px">
            Reset
        </a>

    </form>


    <!-- TABLE -->
    <div class="rack-table-wrap">

        <table class="rack-table">

            <thead>
                <tr>
                    <th>Kode Rak</th>
                    <th>Nama Rak</th>
                    <th>Area</th>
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
                            <span class="rack-name">
                                {{ $rack->name }}
                            </span>
                        </td>

                        <td>
                            <span class="rack-location">
                                {{ $rack->location->name }}
                            </span>
                        </td>

                        <td class="rack-note">
                            {{ $rack->description ?: '-' }}
                        </td>

                        <td>

                            <div class="rack-actions">

                                <a href="{{ route('gudang.rak.show', $rack) }}"
                                   class="rack-btn">
                                    Detail
                                </a>

                                <a href="{{ route('gudang.rak.edit', $rack) }}"
                                   class="rack-btn">
                                    Ubah
                                </a>

                                <form
                                    action="{{ route('gudang.rak.destroy', $rack) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus rak ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="rack-btn rack-btn-delete">
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="rack-empty">
                            Belum ada data rak. Silakan tambahkan rak baru.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    <div class="rack-footer">
        Menampilkan {{ $racks->firstItem() ?? 0 }}
        sampai {{ $racks->lastItem() ?? 0 }}
        dari {{ $racks->total() }} data rak
    </div>

    <div class="rack-pagination">
        {{ $racks->links() }}
    </div>

</section>

@endsection
