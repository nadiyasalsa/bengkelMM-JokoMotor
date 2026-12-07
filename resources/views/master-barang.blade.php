@extends('layouts.gudang')

@section('title', 'Master Data Barang - MM Joko Motor')
@section('breadcrumb', 'Master Data Barang')

@section('content')

@php
    // DATA CONTOH SESUAI PROTOTYPE
    $items = [
        [
            'name' => 'SUPPORT SHOCK RH',
            'part' => 'SAM-2104',
            'rack' => 'B2',
            'warehouse' => 0,
            'workshop' => 0,
            'minimum' => 4,
        ],
        [
            'name' => 'SUPPORT SHOCK LH',
            'part' => 'SAM-2105',
            'rack' => 'B2',
            'warehouse' => 3,
            'workshop' => 0,
            'minimum' => 4,
        ],
        [
            'name' => 'SUPPORT SHOCK RH',
            'part' => 'SAM-2115',
            'rack' => 'C2',
            'warehouse' => 3,
            'workshop' => 0,
            'minimum' => 2,
        ],
        [
            'name' => 'SUPPORT SHOCK RH',
            'part' => 'SAM-2110',
            'rack' => 'C2',
            'warehouse' => 1,
            'workshop' => 0,
            'minimum' => 2,
        ],
        [
            'name' => 'SUPPORT SHOCK RH=LH',
            'part' => 'SAM-2120',
            'rack' => 'B2',
            'warehouse' => 5,
            'workshop' => 0,
            'minimum' => 2,
        ],
    ];

    foreach ($items as &$item) {
        $total = $item['warehouse'] + $item['workshop'];

        if ($total == 0) {
            $item['status'] = 'Stok habis';
            $item['condition'] = 'empty';
        } elseif ($total <= $item['minimum']) {
            $item['status'] = 'Stok total di bawah/minimum';
            $item['condition'] = 'below';
        } elseif ($item['warehouse'] == 0 || $item['workshop'] == 0) {
            $item['status'] = 'Salah satu lokasi kosong';
            $item['condition'] = 'location';
        } else {
            $item['status'] = 'Aman';
            $item['condition'] = 'normal';
        }
    }
    unset($item);
@endphp

<style>
    .master-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 22px;
    }

    .master-heading h1 {
        font-size: 24px;
        font-weight: 750;
        margin: 0 0 7px;
        color: #1e293b;
    }

    .master-heading p {
        color: #8793a3;
        font-size: 13px;
        margin: 0;
        line-height: 1.6;
    }

    .add-button {
        background: #3269d6;
        color: white;
        border: 0;
        border-radius: 9px;
        padding: 12px 17px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        cursor: not-allowed;
        opacity: .8;
    }

    .master-panel {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        overflow: hidden;
    }

    .master-panel-title {
        padding: 18px 20px;
        border-bottom: 1px solid #e5eaf0;
        font-size: 13px;
        font-weight: 700;
    }

    .master-toolbar {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        padding: 18px 20px;
        border-bottom: 1px solid #e5eaf0;
    }

    .master-toolbar input,
    .master-toolbar select {
        height: 38px;
        padding: 0 12px;
        border: 1px solid #dce3ed;
        border-radius: 9px;
        outline: none;
        background: white;
        color: #334155;
        font-family: inherit;
        font-size: 12px;
    }

    .master-toolbar input {
        width: 193px;
    }

    .master-toolbar select {
        min-width: 108px;
    }

    .master-toolbar input:focus,
    .master-toolbar select:focus {
        border-color: #3269d6;
    }

    .master-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .master-table {
        width: 100%;
        border-collapse: collapse;
        white-space: nowrap;
        text-align: left;
    }

    .master-table th {
        background: #f8fafc;
        color: #8490a0;
        font-size: 10px;
        font-weight: 600;
        padding: 13px 15px;
        border-bottom: 1px solid #e8edf3;
    }

    .master-table td {
        padding: 13px 15px;
        font-size: 11px;
        border-bottom: 1px solid #e8edf3;
        color: #263449;
    }

    .master-table tbody tr:hover {
        background: #fafcff;
    }

    .master-table tbody tr:last-child td {
        border-bottom: none;
    }

    .part-name {
        font-weight: 600;
        font-size: 11px;
    }

    .part-number {
        display: block;
        color: #8793a3;
        font-size: 10px;
        margin-top: 6px;
    }

    .rack-badge {
        display: inline-block;
        background: #e9f0ff;
        color: #3565b3;
        border-radius: 20px;
        padding: 6px 10px;
        font-size: 9px;
    }

    .condition-badge {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 9px;
    }

    .condition-empty {
        color: #c83b42;
        background: #fee7e7;
    }

    .condition-below,
    .condition-location {
        color: #a36c13;
        background: #fff0ce;
    }

    .condition-normal {
        color: #21845c;
        background: #e1f6ec;
    }

    .action-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .action-button {
        padding: 9px 13px;
        border: 1px solid #dce3ed;
        border-radius: 8px;
        background: white;
        color: #253449;
        font-size: 11px;
        font-weight: 600;
        cursor: not-allowed;
        opacity: .8;
    }

    .action-delete {
        background: #d13c49;
        border-color: #d13c49;
        color: white;
    }

    .empty-row {
        text-align: center;
        padding: 35px !important;
        color: #8793a3 !important;
    }

    .table-footer {
        padding: 14px 18px;
        border-top: 1px solid #e8edf3;
        color: #8793a3;
        font-size: 11px;
    }

    @media(max-width: 700px) {
        .master-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .master-toolbar input {
            width: 100%;
        }
    }
</style>


<!-- HEADER -->
<div class="master-heading">

    <div>
        <h1>Master Data Barang</h1>

        <p>
            Kelola data spare part: tambah, lihat detail,
            ubah, dan hapus data yang memenuhi syarat.
        </p>
    </div>

    <button type="button"
            class="add-button"
            disabled
            title="Fitur tambah barang akan dihubungkan ke database pada tahap CRUD">
        + Tambah Barang
    </button>

</div>


<!-- MASTER TABLE -->
<div class="master-panel">

    <div class="master-panel-title">
        Daftar barang
    </div>


    <!-- SEARCH AND FILTER -->
    <div class="master-toolbar">

        <input
            type="text"
            id="searchBarang"
            placeholder="Cari kode, nama, nomor part"
        >

        <select id="filterRak">
            <option value="all">Semua rak</option>
            <option value="B2">B2</option>
            <option value="C2">C2</option>
        </select>

        <select id="filterKondisi">
            <option value="all">Semua kondisi</option>
            <option value="empty">Stok habis</option>
            <option value="below">Di bawah minimum</option>
            <option value="location">Lokasi kosong</option>
            <option value="normal">Aman</option>
        </select>

    </div>


    <!-- TABLE -->
    <div class="master-table-wrapper">

        <table class="master-table">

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

            <tbody id="barangTable">

                @foreach ($items as $item)

                    <tr
                        data-name="{{ strtolower($item['name']) }}"
                        data-part="{{ strtolower($item['part']) }}"
                        data-rack="{{ $item['rack'] }}"
                        data-condition="{{ $item['condition'] }}"
                    >

                        <td>
                            <span class="part-name">
                                {{ $item['name'] }}
                            </span>

                            <span class="part-number">
                                {{ $item['part'] }}
                            </span>
                        </td>

                        <td>
                            <span class="rack-badge">
                                {{ $item['rack'] }}
                            </span>
                        </td>

                        <td>{{ $item['warehouse'] }}</td>

                        <td>{{ $item['workshop'] }}</td>

                        <td>{{ $item['minimum'] }}</td>

                        <td>
                            <span class="condition-badge condition-{{ $item['condition'] }}">
                                {{ $item['status'] }}
                            </span>
                        </td>

                        <td>
                            <div class="action-group">

                                <button type="button"
                                        class="action-button"
                                        disabled
                                        title="Detail akan dibuat pada tahap CRUD">
                                    Detail
                                </button>

                                <button type="button"
                                        class="action-button"
                                        disabled
                                        title="Edit akan dibuat pada tahap CRUD">
                                    Ubah
                                </button>

                                <button type="button"
                                        class="action-button action-delete"
                                        disabled
                                        title="Hapus akan dibuat pada tahap CRUD">
                                    Hapus
                                </button>

                            </div>
                        </td>

                    </tr>

                @endforeach

                <tr id="noResults" style="display:none">
                    <td colspan="7" class="empty-row">
                        Data barang tidak ditemukan.
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

    <div class="table-footer">
        Menampilkan {{ count($items) }} data contoh barang
    </div>

</div>


<!-- FILTER SCRIPT -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const search = document.getElementById('searchBarang');
        const rack = document.getElementById('filterRak');
        const condition = document.getElementById('filterKondisi');

        const rows = document.querySelectorAll(
            '#barangTable tr[data-name]'
        );

        const noResults = document.getElementById('noResults');

        function filterBarang() {

            const keyword = search.value.toLowerCase();
            const selectedRack = rack.value;
            const selectedCondition = condition.value;

            let visible = 0;

            rows.forEach(function (row) {

                const name = row.dataset.name;
                const part = row.dataset.part;
                const rowRack = row.dataset.rack;
                const rowCondition = row.dataset.condition;

                const matchSearch =
                    name.includes(keyword) ||
                    part.includes(keyword);

                const matchRack =
                    selectedRack === 'all' ||
                    rowRack === selectedRack;

                const matchCondition =
                    selectedCondition === 'all' ||
                    rowCondition === selectedCondition;

                const show =
                    matchSearch &&
                    matchRack &&
                    matchCondition;

                row.style.display = show ? '' : 'none';

                if (show) visible++;

            });

            noResults.style.display =
                visible === 0 ? '' : 'none';
        }

        search.addEventListener('input', filterBarang);
        rack.addEventListener('change', filterBarang);
        condition.addEventListener('change', filterBarang);

    });
</script>

@endsection
