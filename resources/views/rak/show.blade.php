@extends('layouts.gudang')

@section('title', 'Detail Rak - MM Joko Motor')
@section('breadcrumb', 'Master Rak / Detail Rak')

@section('content')

<div class="page-heading">
    <div>
        <h1>Detail Rak</h1>
        <p>Informasi lengkap rak penyimpanan.</p>
    </div>

    <a href="{{ route('gudang.rak.edit', $rack) }}"
       class="primary-btn">
        Ubah Rak
    </a>
</div>

<div class="panel" style="padding:25px;max-width:750px">

    <table style="width:100%;border-collapse:collapse">

        <tr>
            <td style="padding:15px;border-bottom:1px solid #eee;color:#8793a3">
                Kode Rak
            </td>
            <td style="padding:15px;border-bottom:1px solid #eee;font-weight:600">
                {{ $rack->code }}
            </td>
        </tr>

        <tr>
            <td style="padding:15px;border-bottom:1px solid #eee;color:#8793a3">
                Nama Rak
            </td>
            <td style="padding:15px;border-bottom:1px solid #eee">
                {{ $rack->name }}
            </td>
        </tr>

        <tr>
            <td style="padding:15px;border-bottom:1px solid #eee;color:#8793a3">
                Lokasi
            </td>
            <td style="padding:15px;border-bottom:1px solid #eee">
                {{ $rack->location->name }}
            </td>
        </tr>

        <tr>
            <td style="padding:15px;color:#8793a3">
                Keterangan
            </td>
            <td style="padding:15px">
                {{ $rack->description ?: '-' }}
            </td>
        </tr>

    </table>

    <a href="{{ route('gudang.rak.index') }}"
       style="display:inline-block;margin-top:20px;color:#3269d6">
        ← Kembali ke Master Rak
    </a>

</div>

@endsection
