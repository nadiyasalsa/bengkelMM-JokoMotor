@extends('layouts.gudang')

@section('title', 'Dashboard Gudang - MM Joko Motor')

@section('content')

    <!-- PAGE HEADER -->
    <div class="page-heading">

        <div>
            <h1>Ringkasan Gudang</h1>

            <p>
                Pantau persediaan terpusat MM Joko Motor,
                termasuk kode rak dari data Excel.
                Stok Bengkel pada contoh belum diisi.
            </p>
        </div>

        <a href="#"
           class="primary-btn"
           onclick="return false;"
           title="Fitur Barang Masuk akan dibuat pada tahap berikutnya">

            <span>+</span>
            Catat Barang Masuk

        </a>

    </div>


    <!-- SUMMARY CARDS -->
    <section class="stat-grid">

        <div class="stat-card">

            <div class="stat-label">Jenis Barang</div>

            <div class="stat-value">8</div>

            <div class="stat-description">Master barang</div>

            <span class="stat-detail">
                Klik untuk melihat rincian →
            </span>

        </div>


        <div class="stat-card">

            <div class="stat-label">Stok Gudang</div>

            <div class="stat-value">23</div>

            <div class="stat-description">Unit di Gudang</div>

            <span class="stat-detail">
                Klik untuk melihat rincian →
            </span>

        </div>


        <div class="stat-card">

            <div class="stat-label">Calon pembelian</div>

            <div class="stat-value">5</div>

            <div class="stat-description">Stok total ≤ minimum</div>

            <span class="stat-detail">
                Klik untuk melihat rincian →
            </span>

        </div>


        <div class="stat-card">

            <div class="stat-label">Usulan menunggu</div>

            <div class="stat-value">1</div>

            <div class="stat-description">Tinjauan Owner</div>

            <span class="stat-detail">
                Klik untuk melihat rincian →
            </span>

        </div>

    </section>


    <!-- TABLE SECTION -->
    <section class="panel-grid">

        <!-- STOCK ATTENTION -->
        <div class="panel">

            <div class="panel-header">

                <h3>Stok yang perlu diperhatikan</h3>

            </div>

            <div class="table-wrapper">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Gudang</th>
                            <th>Area Bengkel</th>
                            <th>Minimum</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>
                                SUPPORT SHOCK RH
                                <span class="part-code">SAM-2104</span>
                            </td>

                            <td>0</td>
                            <td>0</td>
                            <td>4</td>

                            <td>
                                <span class="status status-empty">
                                    Stok kosong
                                </span>
                            </td>
                        </tr>


                        <tr>
                            <td>
                                SUPPORT SHOCK LH
                                <span class="part-code">SAM-2105</span>
                            </td>

                            <td>3</td>
                            <td>0</td>
                            <td>4</td>

                            <td>
                                <span class="status status-empty">
                                    Stok kosong
                                </span>
                            </td>
                        </tr>


                        <tr>
                            <td>
                                SUPPORT SHOCK RH
                                <span class="part-code">SAM-2115</span>
                            </td>

                            <td>3</td>
                            <td>0</td>
                            <td>2</td>

                            <td>
                                <span class="status status-empty">
                                    Stok kosong
                                </span>
                            </td>
                        </tr>


                        <tr>
                            <td>
                                SUPPORT SHOCK RH
                                <span class="part-code">SAM-2110</span>
                            </td>

                            <td>1</td>
                            <td>0</td>
                            <td>2</td>

                            <td>
                                <span class="status status-empty">
                                    Stok kosong
                                </span>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>


        <!-- LATEST REQUESTS -->
        <div class="panel">

            <div class="panel-header">

                <h3>Permintaan terbaru</h3>

                <a href="#"
                   class="panel-link"
                   onclick="return false;">
                    Lihat semua →
                </a>

            </div>

            <div class="table-wrapper">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>Nomor</th>
                            <th>Barang</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>REQ-032</td>
                            <td>SUPPORT SHOCK LH</td>
                            <td>7</td>
                            <td>
                                <span class="status status-process">
                                    Diproses
                                </span>
                            </td>
                        </tr>


                        <tr>
                            <td>REQ-026</td>
                            <td>Filter Oli Mesin</td>
                            <td>5</td>
                            <td>
                                <span class="status status-submitted">
                                    Diajukan
                                </span>
                            </td>
                        </tr>


                        <tr>
                            <td>REQ-025</td>
                            <td>Busi</td>
                            <td>10</td>
                            <td>
                                <span class="status status-process">
                                    Diproses
                                </span>
                            </td>
                        </tr>


                        <tr>
                            <td>REQ-024</td>
                            <td>Filter Udara</td>
                            <td>2</td>
                            <td>
                                <span class="status status-done">
                                    Selesai
                                </span>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </section>

@endsection
