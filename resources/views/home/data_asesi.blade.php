<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" href="{{ asset('favicon/favicon.ico') }}">

    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/dist/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/aos/dist/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />

    <title>Data Asesi Sertifikasi | LSP ALKINDO</title>
    <style>
        /* Mengatur agar footer selalu di bawah (Sticky Footer) */
        html, body {
            height: 100%;
            margin: 0;
        }
        body {
            display: flex;
            flex-direction: column;
        }
        main {
            flex: 1 0 auto; /* Mendorong footer ke bawah layar */
        }
        footer {
            flex-shrink: 0;
        }

        .top-info-bar {
            background-color: #2e5496;
            color: #fff;
            padding: 10px 0;
            font-size: 14px;
        }

        .top-info-bar a {
            color: #fff;
            text-decoration: none;
            transition: color 0.3s;
        }

        .top-info-bar a:hover {
            color: #fff;
        }

        .top-info-bar .social-links a {
            margin-left: 15px;
            font-size: 16px;
        }

        .top-info-bar i {
            margin-right: 5px;
        }

        /* Responsif */
        @media (max-width: 768px) {
            .top-info-bar { text-align: center; }
            .top-info-bar .row { flex-direction: column; align-items: center; }
            .top-info-bar .col-md-6 { width: 100%; text-align: center !important; margin-bottom: 5px; }
            .top-info-bar .social-links { margin-top: 8px; }
            .top-info-bar .social-links a { margin: 0 10px; font-size: 20px; }
        }

        nav.navbar {
            margin-bottom: 0 !important;
        }

        .breadcumbs {
            background-color: #2e5496;
            padding: 8px 0;
            margin-top: 0 !important;
        }

        .breadcumbs h2 {
            margin: 0;
            font-size: 30px;
            font-weight: bold;
            color: #fff;
        }

        /* Style Tabel Publik Sesuai Gambar Referensi */
        .table-custom thead { background-color: #2c5da7; color: white; text-align: center; }
        .table-custom th { vertical-align: middle; text-transform: uppercase; font-size: 14px; }
        .table-custom td { vertical-align: middle; }
        .download-link { color: #dc3545; font-weight: bold; text-decoration: none; }

        @media (max-width: 768px) {
            .breadcumbs { padding: 10px 0; text-align: center; }
            .breadcumbs h2 { font-size: 24px; }
        }
    </style>

</head>

<body>  
    <div class="top-info-bar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <span class="me-4">
                        <i class="fa fa-phone-alt"></i>
                        <a href="tel:0214619657">021 461 9657</a>
                    </span>
                    <span>
                        <i class="fa fa-clock"></i>
                        Senin - Jumat 07:30 - 16:30
                    </span>
                </div>
                <div class="col-md-6 text-end">
                    <div class="social-links">
                        <a href="https://www.instagram.com/lspalkindo/" target="_blank" title="Instagram"><i class="fab fa-instagram text-white"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow shadow-sm fy-3">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="/">
                <img src="{{ asset('assets/img/logo.png') }}" alt="Company Logo" style="width: 65px; height: 60px; margin-right: 10px;">
                <span style="font-size: 20px; margin-right: 5px;" class="primary">LSP ALKINDO</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link fw-bolder fs-6" href="/">Beranda</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link fw-bolder fs-6 dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-bs-toggle="dropdown">Tentang Kami</a> 
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item fs-6" href="about">Sekilas LSP ALKINDO</a></li>
                            <li><a class="dropdown-item fs-6" href="visi">Visi, Misi & Sasaran Mutu</a></li>
                            <li><a class="dropdown-item fs-6" href="budaya">Nilai Kebudayaan</a></li>
                            <li><a class="dropdown-item fs-6" href="perusahaan">Perusahaan Pendiri</a></li>
                            <li><a class="dropdown-item fs-6" href="dewan">Dewan Pembina dan Pengawas LSP ALKINDO</a></li>
                            <li><a class="dropdown-item fs-6" href="pengurus">Executive</a></li>
                            <li><a class="dropdown-item fs-6" href="organisasi">Struktur Organisasi</a></li>
                            <li><a class="dropdown-item fs-6" href="team">Pengurus</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link fw-bolder fs-6 dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-bs-toggle="dropdown">Tata Kelola</a> 
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item fs-6" href="peraturan">Peraturan Perusahaan</a></li>
                            <li><a class="dropdown-item fs-6" href="bisnis">Etika Bisnis</a></li>
                            <li><a class="dropdown-item fs-6" href="kerja">Etika Kerja</a></li>
                            <li><a class="dropdown-item fs-6" href="wbs">Whistle Blowing System</a></li>
                            <li><a class="dropdown-item fs-6" href="sop">Standard Operating Procedure (SOP) </a></li>
                            <li><a class="dropdown-item fs-6" href="sk">Surat Keputusan (SK)</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link fw-bolder fs-6 dropdown-toggle active" href="#" id="navbarDropdownMenuLink" data-bs-toggle="dropdown">Sertifikasi</a> 
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item fs-6" href="services">Skema Sertifikasi</a></li>
                            <li><a class="dropdown-item fs-6" href="asesor">Asesor Kompetensi</a></li>
                            <li><a class="dropdown-item fs-6" href="{{ route('website.data_asesi') }}">Data Asesi Sertifikasi</a></li>
                            <li><a class="dropdown-item fs-6" href="tempat">Tempat Uji Kompetensi</a></li>
                            <li><a class="dropdown-item fs-6" href="persyaratan">Persyaratan Sertifikasi</a></li>
                            <li><a class="dropdown-item fs-6" href="prosedur">Prosedur Sertifikasi</a></li>
                            <li><a class="dropdown-item fs-6" href="institusi">Institusi yang Berpartisipasi</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link fw-bolder fs-6 dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-bs-toggle="dropdown">Ruang Informasi</a> 
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item fs-6" href="kalender">Kalender Kerja</a></li>
                            <li><a class="dropdown-item fs-6" href="laporan">Laporan Tahunan</a></li>
                            <li><a class="dropdown-item fs-6" href="undangan">Perundang - Undangan</a></li>
                            <li><a class="dropdown-item fs-6" href="asesi">Recognion Current Competency Asesi</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link fw-bolder fs-6 dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-bs-toggle="dropdown">Ruang Media</a> 
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item fs-6" href="galeri">Gallery</a></li>
                            <li><a class="dropdown-item fs-6" href="testimoni">Testimoni Pelanggan</a></li>
                            <li><a class="dropdown-item fs-6" href="publikasi">Sosialisasi dan Publikasi</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link fw-bolder fs-6" href="contact">Kontak Kami</a></li>
                    <li class="nav-item"><a class="nav-link fw-bolder fs-6" href="download">Download</a></li>
                    <li class="nav-item"><a class="nav-link fw-bolder fs-6" href="search">Search</a></li>
                    <li class="nav-item"><a class="nav-link fw-bolder fs-6" href="news">Berita</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link fw-bolder fs-6 dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-bs-toggle="dropdown">Daftar</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item fs-6" href="https://simpan.pu.go.id/client-e-pengalaman/epengalaman/auth/login_simpan">Simpan</a></li>
                            <li><a class="dropdown-item fs-6" href="https://perizinan.pu.go.id/portal/">Portal Perizinan</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="breadcumbs py-2">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center text-white">
                <h2>Data Asesi Sertifikasi</h2>
            </div>
        </div>
    </div>
    <main>
        <div class="container mt-5 mb-5" data-aos="fade-up">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-custom">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NAMA</th>
                                    <th>KLASIFIKASI</th>
                                    <th>SUBKLASIFIKASI</th>
                                    <th>SKEMA (JABKER)</th>
                                    <th>JENJANG</th>
                                    <th>MASA BERLAKU</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dataAsesis as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->klasifikasi }}</td>
                                    <td>{{ $item->subklasifikasi }}</td>
                                    <td>{{ $item->skema_jabker }}</td>
                                    <td class="text-center">{{ $item->jenjang }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->masa_berlaku)->format('d-m-Y') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">Data Asesi belum tersedia.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-top bg-dark text-white p-4">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-lg-3 mb-4 mb-lg-0">
                        <h4 class="fw-bold">LSP ALKINDO</h4>
                        <p>LSP ALKINDO - Komitmen Kami untuk Sertifikasi Profesional dan Pengembangan Kompetensi. Hak Cipta Dilindungi.</p>
                    </div>
                    <div class="col-md-12 col-lg-2 mb-4 mb-lg-0">
                        <h4 class="fw-bold">Link Terkait</h4>
                        <p class="related-link"><a href="https://bnsp.go.id/" class="text-white text-decoration-none" target="_blank">BNSP</a></p>
                        <p class="related-link"><a href="https://www.kemnaker.go.id/" class="text-white text-decoration-none" target="_blank">KEMNAKER</a></p>
                        <p class="related-link"><a href="https://pu.go.id/" class="text-white text-decoration-none" target="_blank">PUPR</a></p>
                        <p class="related-link"><a href="https://petakindo.org/" class="text-white text-decoration-none" target="_blank">PETAKINDO</a></p>
                    </div>
                    <div class="col-md-12 col-lg-3 mb-4 mb-lg-0">
                        <h4 class="fw-bold">Statistik Pengunjung</h4>
                        <div><strong>Hari ini :</strong> <span id="visits-today">1</span></div>
                        <div><strong>Total :</strong> <span id="total-visits">14</span></div>
                    </div>
                    <div class="col-md-12 col-lg-4 mb-4 mb-lg-0">
                        <h4 class="fw-bold">Contact Us</h4>
                        <p><i class="fa fa-map-marker-alt me-2"></i> {{ $contacts->alamat ?? '-' }}</p>
                        <p><i class="fa fa-phone-alt me-2"></i> {{ $contacts->telepon ?? '-' }}</p>
                        <p><i class="fa fa-envelope me-2"></i> {{ $contacts->email ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom bg-darker text-white py-3 text-center">
            <div class="container">
                © 2024 <strong>LSP ALKINDO</strong>. All Rights Reserved.
            </div>
        </div>
    </footer>

    <script src="{{ asset('assets/vendor/jquery/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/aos/dist/aos.js') }}"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
    <script>
        AOS.init();
    </script>
</body>

</html>