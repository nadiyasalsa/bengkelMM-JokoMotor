@extends('layouts.gudang')

@section('title', 'Edit Rak - MM Joko Motor')
@section('breadcrumb', 'Master Rak / Edit Rak')

@section('content')

<div class="page-heading">
    <div>
        <h1>Edit Rak</h1>
        <p>Perbarui informasi rak penyimpanan.</p>
    </div>
</div>

<div class="panel" style="padding:25px">

    @if($errors->any())
        <div style="background:#fee2e2;color:#991b1b;padding:12px;border-radius:8px;margin-bottom:18px">
            Periksa kembali data yang kamu masukkan.
        </div>
    @endif

    @include('rak.form')

</div>

@endsection
