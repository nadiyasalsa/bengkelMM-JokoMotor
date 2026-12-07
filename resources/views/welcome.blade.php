
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MM Joko Motor - Sistem Inventaris</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #1d3657;
            color: white;
        }

        .landing {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 24px;
        }

        .container {
            width: 100%;
            max-width: 668px;
            margin: auto;
        }

        /* HEADER */

        .hero-icon {
            width: 76px;
            height: 76px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.20);
            border-radius: 24px;
            margin-bottom: 44px;
        }

        .hero h1 {
            font-size: 42px;
            line-height: 1.2;
            font-weight: 800;
            margin: 0 0 14px;
            letter-spacing: -1px;
        }

        .subtitle,
        .description {
            font-size: 16px;
            color: #dbeafe;
            line-height: 1.8;
            margin: 0;
        }

        /* ROLE CARDS */

        .role-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-top: 46px;
        }

        .role-card {
            display: flex;
            align-items: center;
            gap: 18px;
            min-height: 88px;
            padding: 15px 19px;

            background: rgba(255,255,255,.055);
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 17px;

            text-decoration: none;
            color: white;

            transition: background .2s, border-color .2s,
                        transform .2s;
        }

        .role-card:hover {
            background: rgba(255,255,255,.13);
            border-color: rgba(255,255,255,.30);
            transform: translateY(-2px);
        }

        .role-card:focus-visible {
            outline: 3px solid #93c5fd;
            outline-offset: 3px;
        }

        .role-icon {
            width: 52px;
            height: 52px;
            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            background: rgba(255,255,255,.08);
            border-radius: 15px;
        }

        .role-info h3 {
            font-size: 15px;
            font-weight: 700;
            margin: 0 0 7px;
        }

        .role-info p {
            font-size: 13px;
            color: #dbeafe;
            line-height: 1.6;
            margin: 0;
        }

        /* FOOTER */

        .footer {
            margin-top: 32px;
            font-size: 12px;
            color: #a9c5e9;
        }

        /* RESPONSIVE */

        @media (max-width: 600px) {

            .landing {
                padding: 35px 20px;
                align-items: flex-start;
            }

            .hero-icon {
                width: 64px;
                height: 64px;
                margin-bottom: 30px;
            }

            .hero h1 {
                font-size: 34px;
            }

            .subtitle,
            .description {
                font-size: 14px;
            }

            .role-list {
                margin-top: 32px;
            }

            .role-card {
                min-height: 82px;
                padding: 13px;
                gap: 13px;
            }

            .role-icon {
                width: 46px;
                height: 46px;
            }

            .role-info p {
                font-size: 12px;
            }

            .footer {
                line-height: 1.7;
            }
        }
    </style>
</head>

<body>

<main class="landing">

    <div class="container">

        <!-- HEADER -->
        <section class="hero">

            <div class="hero-icon">

                <svg width="29" height="29"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="white"
                     stroke-width="1.8">

                    <rect x="4" y="3" width="16" height="18"
                          rx="1"/>

                    <path d="M8 3v18 M12 3v18 M16 3v18"/>
                    <path d="M4 8h16 M4 12h16 M4 16h16"/>

                </svg>

            </div>

            <h1>MM Joko Motor</h1>

            <p class="subtitle">
                Sistem Inventaris Spare Part
            </p>

            <p class="description">
                Kelola persediaan Gudang dan Area Bengkel dalam satu sistem.
            </p>

        </section>


        <!-- ROLE SELECTION -->
        <section class="role-list">

            <!-- ADMIN GUDANG -->
            <a href="{{ route('login', ['role' => 'admin_gudang']) }}"
               class="role-card">

                <div class="role-icon">

                    <svg width="23" height="23"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="white"
                         stroke-width="1.8">

                        <rect x="5" y="3" width="14" height="18"
                              rx="1"/>

                        <path d="M8 8h8 M8 12h8 M8 16h8"/>

                    </svg>

                </div>

                <div class="role-info">
                    <h3>Admin Gudang</h3>

                    <p>
                        Data barang, rak, barang masuk,
                        transfer, dan usulan pembelian.
                    </p>
                </div>

            </a>


            <!-- ADMIN BENGKEL -->
            <a href="{{ route('login', ['role' => 'admin_bengkel']) }}"
               class="role-card">

                <div class="role-icon">

                    <svg width="25" height="25"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="white"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M14.7 6.3a5 5 0 0 0-6.9 6.9L3 18l3 3 4.8-4.8a5 5 0 0 0 6.9-6.9l-3.1 3.1-3-3z"/>

                    </svg>

                </div>

                <div class="role-info">
                    <h3>Admin Bengkel</h3>

                    <p>
                        Permintaan stok, konfirmasi penerimaan,
                        serta servis dan penggunaan part.
                    </p>
                </div>

            </a>


            <!-- OWNER -->
            <a href="{{ route('login', ['role' => 'owner']) }}"
               class="role-card">

                <div class="role-icon">

                    <svg width="24" height="24"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="white"
                         stroke-width="1.8">

                        <circle cx="12" cy="12" r="8"/>
                        <circle cx="12" cy="12" r="4"/>

                    </svg>

                </div>

                <div class="role-info">
                    <h3>Pemilik / Owner</h3>

                    <p>
                        Monitoring persediaan, riwayat aktivitas,
                        dan persetujuan pembelian.
                    </p>
                </div>

            </a>

        </section>


        <!-- FOOTER -->
        <footer class="footer">

            Akses berdasarkan peran · Akun tetap MM Joko Motor
            · Tidak tersedia pendaftaran umum.

        </footer>

    </div>

</main>

</body>
</html>
