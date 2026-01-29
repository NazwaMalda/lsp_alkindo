<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" href="favicon/favicon.ico">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/vendor/bootstrap/dist/css/bootstrap.min.css" />
    <!-- fontawesome -->
    <link rel="stylesheet" href="assets/vendor/fontawesome/css/all.min.css">
    <!-- aos -->
    <link rel="stylesheet" href="assets/vendor/aos/dist/aos.css">
    <!-- custom css -->
    <link rel="stylesheet" href="assets/css/style.css" />

    <style>
        /* Responsive Contact Section */

        /* Container utama contact */
        .contact {
            padding: 20px 0;
        }

        .container-form {
            width: 100%;
            padding: 0 15px;
        }

        /* Card info kontak */
        .contact .card {
            margin-bottom: 20px;
        }

        .contact .card-body {
            padding: 1.5rem;
        }

        /* Info kontak (alamat, phone, email) */
        .contact .col-md-4,
        .contact .col-md-6 {
            margin-bottom: 20px;
        }

        .contact i {
            margin-top: 5px;
        }

        /* Form kontak */
        .contact .form-label {
            font-weight: 600;
            margin-bottom: 8px;
        }

        .contact .form-control {
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .contact .btn-submit {
            background-color: #dc3545;
            color: white;
            padding: 12px 40px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .contact .btn-submit:hover {
            background-color: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }

        /* Maps container */
        .maps-agenda-container {
            width: 100%;
            margin-top: 30px;
        }

        .maps {
            width: 100%;
            overflow: hidden;
        }

        .maps iframe {
            width: 100%;
            height: 450px;
            border: 0;
        }

        /* Responsive untuk tablet (768px ke bawah) */
        @media (max-width: 768px) {
            .contact .container-form {
                padding: 0 10px;
            }
            
            .contact .card-body {
                padding: 1rem;
            }
            
            /* Stack info kontak secara vertikal */
            .contact .col-md-4,
            .contact .col-md-6 {
                flex: 0 0 100%;
                max-width: 100%;
            }
            
            /* Adjust icon size */
            .contact i.fa-2x {
                font-size: 1.5rem;
            }
            
            .contact h4 {
                font-size: 1.1rem;
            }
            
            .contact p {
                font-size: 0.9rem;
                margin-left: 0 !important;
            }
            
            /* Form adjustments */
            .contact .row.mt-4 .col-md-6 {
                margin-bottom: 15px;
            }
            
            .contact .btn-submit {
                width: 100%;
                padding: 12px 20px;
            }
            
            /* Maps height untuk tablet */
            .maps iframe {
                height: 350px;
            }
        }

        /* Responsive untuk mobile (576px ke bawah) */
        @media (max-width: 576px) {
            /* Breadcrumbs */
            .breadcumbs {
                padding: 1rem 0;
            }
            
            .breadcumbs h2 {
                font-size: 1.5rem;
            }
            
            /* Contact section spacing */
            .contact {
                padding: 15px 0;
            }
            
            .contact .mt-5 {
                margin-top: 2rem !important;
            }
            
            /* Card adjustments */
            .contact .card {
                border-radius: 10px;
            }
            
            .contact .card-body {
                padding: 1rem 0.75rem;
            }
            
            /* Info kontak - stack dengan spacing lebih kecil */
            .contact .col-md-4,
            .contact .col-md-6 {
                margin-bottom: 15px;
                padding-left: 10px;
                padding-right: 10px;
            }
            
            /* Icon dan text alignment */
            .contact .float-start {
                float: none !important;
                display: block;
                margin-bottom: 10px;
            }
            
            .contact i.fa-2x {
                font-size: 1.3rem;
            }
            
            .contact h4.fw-bolder {
                font-size: 1rem;
                margin-bottom: 5px;
            }
            
            .contact p {
                font-size: 0.85rem;
                word-wrap: break-word;
            }
            
            .contact .ms-5 {
                margin-left: 0 !important;
            }
            
            /* Form title */
            .contact h4.fw-bold {
                font-size: 1rem;
                line-height: 1.4;
            }
            
            .contact .text-secondary {
                display: block;
                margin-top: 5px;
            }
            
            /* Form inputs */
            .contact .form-control {
                font-size: 0.9rem;
                padding: 10px;
            }
            
            .contact textarea.form-control {
                min-height: 120px;
            }
            
            /* Submit button full width */
            .contact .btn-submit {
                width: 100%;
                padding: 12px;
                font-size: 1rem;
            }
            
            /* Maps height untuk mobile */
            .maps iframe {
                height: 300px;
                border-radius: 10px;
            }
            
            .maps-agenda-container {
                margin-top: 20px;
                padding: 0 10px;
            }
        }

        /* Responsive untuk mobile kecil (400px ke bawah) */
        @media (max-width: 400px) {
            .contact .card-body {
                padding: 0.75rem 0.5rem;
            }
            
            .contact h4 {
                font-size: 0.95rem;
            }
            
            .contact p {
                font-size: 0.8rem;
            }
            
            .maps iframe {
                height: 250px;
            }
        }

        /* Fix untuk icon alignment di semua ukuran */
        .contact a.text-decoration-none {
            display: block;
            padding: 10px 0;
        }

        .contact .fa-map-marker-alt,
        .contact .fa-phone-alt,
        .contact .fa-envelope {
            color: #2e5496;
        }

        /* Hover effect untuk contact info links */
        .contact a.text-decoration-none:hover {
            opacity: 0.8;
        }

        /* Spacing adjustments */
        .contact .row {
            margin-left: -10px;
            margin-right: -10px;
        }

        .contact .row > [class*='col-'] {
            padding-left: 10px;
            padding-right: 10px;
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
            .top-info-bar {
                text-align: center;
            }

            .top-info-bar .row {
                flex-direction: column;
                align-items: center;
            }

            .top-info-bar .col-md-6 {
                width: 100%;
                text-align: center !important;
                margin-bottom: 5px;
            }

            .top-info-bar .social-links {
                margin-top: 8px;
            }

            .top-info-bar .social-links a {
                margin: 0 10px;
                font-size: 20px; /* sedikit lebih besar agar mudah diklik di HP */
            }
        }

        nav.navbar {
            margin-bottom: 0 !important; /* Hilangkan jarak bawah default navbar */
        }

        .breadcumbs {
            background-color: #2e5496;
            padding: 8px 0; /* lebih kecil dari default 2rem */
            margin-top: 0 !important; /* pastikan tidak ada jarak di atas */
        }

        .breadcumbs h2 {
            margin: 0; /* hilangkan jarak atas-bawah di judul */
            font-size: 30px;
            font-weight: bold;
        }

        /* Responsif: agar tetap proporsional di HP */
        @media (max-width: 768px) {
            .breadcumbs {
                padding: 10px 0;
                text-align: center;
            }

            .breadcumbs h2 {
                font-size: 24px;
            }
        }
    </style>

    <title>Kontak</title>

        <!-- Top Info Bar -->
        <div class="top-info-bar">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <span class="me-4">
                            <i class="fa fa-phone-alt"></i>
                            <a href="tel:021 461 9657">021 461 9657</a>
                        </span>
                        <span>
                            <i class="fa fa-clock"></i>
                            Senin - Jumat 07:30 - 16:30
                        </span>
                    </div>
                    <div class="col-md-6 text-end">
                        <div class="social-links">
                            <a href="https://www.instagram.com/lspalkindo/" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow shadow-sm fy-3">
            <div class="container">
                <a class="navbar-brand fw-bold d-flex align-items-center" href="/">
                <img src="assets/img/logo.png" alt="Company Logo" style="width: 65px; height: 60px; margin-right: 10px;">
                <span style="font-size: 20px; margin-right: 5px;" class="primary">LSP ALKINDO</span>
                </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link fw-bolder fs-6 " href="/">Beranda</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link fw-bolder fs-6 dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    Tentang Kami
                    </a> 
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                    <li><a class="dropdown-item fs-6 " href="about">Sekilas LSP ALKINDO</a></li>
                    <li><a class="dropdown-item fs-6 " href="visi">Visi, Misi & Sasaran Mutu</a></li>
                    <li><a class="dropdown-item fs-6 " href="budaya">Nilai Kebudayaan</a></li>
                    <li><a class="dropdown-item fs-6 " href="perusahaan">Perusahaan Pendiri</a></li>
                    <li><a class="dropdown-item fs-6 " href="dewan">Dewan Pembina dan Pengawas LSP ALKINDO</a></li>
                    <li><a class="dropdown-item fs-6 " href="pengurus">Executive</a></li>
                    <li><a class="dropdown-item fs-6 " href="organisasi">Struktur Organisasi</a></li>
                    <li><a class="dropdown-item fs-6 " href="team">Pengurus</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link fw-bolder fs-6 dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    Tata Kelola
                    </a> 
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                        <li><a class="dropdown-item fs-6 " href="peraturan">Peraturan Perusahaan</a></li>
                        <li><a class="dropdown-item fs-6 " href="bisnis">Etika Bisnis</a></li>
                        <li><a class="dropdown-item fs-6 " href="kerja">Etika Kerja</a></li>
                        <li><a class="dropdown-item fs-6 " href="wbs">Whistle Blowing System</a></li>
                        <li><a class="dropdown-item fs-6 " href="sop">Standard Operating Procedure (SOP) </a></li>
                        <li><a class="dropdown-item fs-6 " href="sk">Surat Keputusan (SK)</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link fw-bolder fs-6 dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    Sertifikasi
                    </a> 
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                    <li><a class="dropdown-item fs-6 " href="services">Skema Sertifikasi</a></li>
                    <li><a class="dropdown-item fs-6 " href="asesor">Asesor Kompetensi</a></li>
                    <li><a class="dropdown-item fs-6 " href="data_asesi">Data Asesi Sertifikasi</a></li>
                    <li><a class="dropdown-item fs-6 " href="tempat">Tempat Uji Kompetensi</a></li>
                    <li><a class="dropdown-item fs-6 " href="persyaratan">Persyaratan Sertifikasi</a></li>
                    <li><a class="dropdown-item fs-6 " href="prosedur">Prosedur Sertifikasi</a></li>
                    <li><a class="dropdown-item fs-6 " href="institusi">Institusi yang Berpartisipasi</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link fw-bolder fs-6 dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    Ruang Informasi
                    </a> 
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                        <li><a class="dropdown-item fs-6 " href="kalender">Kalender Kerja</a></li>
                        <li><a class="dropdown-item fs-6 " href="laporan">Laporan Tahunan</a></li>
                        <li><a class="dropdown-item fs-6 " href="undangan">Perundang - Undangan</a></li>
                        <li><a class="dropdown-item fs-6 " href="asesi">Recognion Current Competency Asesi</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link fw-bolder fs-6 dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    Ruang Media
                    </a> 
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                        <li><a class="dropdown-item fs-6 " href="galeri">Gallery</a></li>
                        <li><a class="dropdown-item fs-6 " href="testimoni">Testimoni Pelanggan</a></li>
                        <li><a class="dropdown-item fs-6 " href="publikasi">Sosialisasi dan Publikasi</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bolder fs-6 active" href="contact">Kontak Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bolder fs-6 " href="download">Download</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bolder fs-6 " href="search">Search</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bolder fs-6 " href="news">Berita</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link fw-bolder fs-6  dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Daftar
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                        <li><a class="dropdown-item fs-6 " href="https://simpan.pu.go.id/client-e-pengalaman/epengalaman/auth/login_simpan">Simpan</a></li>
                        <li><a class="dropdown-item fs-6 " href="https://perizinan.pu.go.id/portal/">Portal Perizinan</a></li>
                    </ul>
                </li>
                </ul>
            </div>
            </div>
        </nav>
        <!-- end navbar -->

    <!-- breadcumbs  -->
    <div class="breadcumbs py-2">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center text-white">
                <h2>Kontak</h2>
            </div>
        </div>
    </div>
    <!-- end breadcumbs -->

    <!-- contact -->
    <div class="contact mb-5">
        <div class="container-form">
            <!-- Form Kontak -->
            <div class="container mt-5">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card border-0 shadow shadow-sm">
                            <div class="card-body">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <a href="https://www.google.com/maps/place/LSP+ALKINDO/@-6.1837654,106.9310972,17z/data=!4m14!1m7!3m6!1s0x2e69f4a89f8e595f:0x1cea17f70d586889!2sPT+United+Tractors+Tbk!8m2!3d-6.1837654!4d106.9310972!16s%2Fg%2F1vy5djpj!3m5!1s0x2e698b2f48cc2d99:0x5a38e9abd1c91ba8!8m2!3d-6.1841574!4d106.9317244!16s%2Fg%2F11vr3x2g8v?entry=ttu" target="_blank" class="text-decoration-none text-dark">
                                                <i class="fa fa-map-marker-alt fa-2x danger float-start me-4"></i>
                                                <h4 class="fw-bolder">Alamat</h4>
                                                <p class="ms-5">{{$contacts->alamat}}</p>
                                            </a>
                                        </div>
                                        <div class="col-md-4">
                                            <a href="https://wa.me/62214619657" class="text-decoration-none text-dark">
                                                <i class="fa fa-phone-alt fa-2x danger float-start me-3"></i>
                                                <h4 class="fw-bolder">Phone</h4>
                                                <p class="ms-5">{{$contacts->telepon}}</p>
                                            </a>
                                        </div>
                                        <div class="col-md-6">
                                            <a href="mailto:{{$contacts->email}}" class="text-decoration-none text-dark">
                                                <i class="fa fa-envelope fa-2x danger float-start me-3"></i>
                                                <h4 class="fw-bolder">Email</h4>
                                                <p class="ms-5">{{$contacts->email}}</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-5">
                    <div class="col-md-12">
                        <div class="card border-0 shadow">
                            <div class="card-body px-4">
                                <h4 class="fw-bold">Anda memiliki pertanyaan? <span class="text-secondary">Silahkan hubungi kami</span></h4>

                                <div class="row mt-4">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label">Nama *</label>
                                        <input type="text" class="form-control" placeholder="Nama anda">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email *</label>
                                        <input type="email" class="form-control" placeholder="Email anda">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="text" class="form-label">Subject *</label>
                                        <input type="text" class="form-control" placeholder="Tulis subject Anda di sini">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="message" class="form-label">Komentar *</label>
                                    <textarea class="form-control" id="message" rows="4" placeholder="Tulis komentar Anda di sini" required></textarea>
                                </div>
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-submit">Kirim</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="maps-agenda-container">
            <div class="maps">
                <iframe
                    src="https://www.google.com/maps/embed?pb={{$contacts->maps}}"
                    width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy">
                </iframe>
            </div>
        </div>
    </div>
    <!-- end contact -->

    <!-- Footer -->
    <footer class="mt-5">
        <div class="footer-top bg-dark text-white p-4">
            <div class="container">
                <div class="row">
                    <!-- LSP ALKINDO -->
                    <div class="col-md-12 col-lg-3 mb-4 mb-lg-0">
                        <h4 class="fw-bold">LSP ALKINDO</h4>
                        <p>
                            LSP ALKINDO - Komitmen Kami untuk Sertifikasi Profesional dan Pengembangan Kompetensi. Hak Cipta Dilindungi.
                        </p>
                    </div>
                    <!-- Related Links -->
                    <div class="col-md-12 col-lg-2 mb-4 mb-lg-0">
                        <h4 class="fw-bold">Link Terkait</h4>
                        <p class="related-link">
                            <a href="https://bnsp.go.id/" class="text-decoration-none text-white" target="_blank">
                                BNSP
                            </a>
                        </p>
                        <p class="related-link">
                            <a href="https://www.kemnaker.go.id/" class="text-decoration-none text-white" target="_blank">
                                KEMNAKER
                            </a>
                        </p>
                        <p class="related-link">
                            <a href="https://pu.go.id/" class="text-decoration-none text-white" target="_blank">
                                PUPR
                            </a>
                        </p>
                        <p class="related-link">
                            <a href="https://petakindo.org/" class="text-decoration-none text-white" target="_blank">
                                PETAKINDO
                            </a>
                        </p>
                    </div>
                    <!-- Statistik Pengunjung -->
                    <div class="col-md-12 col-lg-3 mb-4 mb-lg-0" id="visitor-stats">
                        <h4 class="fw-bold">Statistik Pengunjung</h4>
                        <div>
                            <strong>Hari ini :</strong> <span id="visits-today">0</span>
                        </div>
                        <div>
                            <strong>Total :</strong> <span id="total-visits">0</span>
                        </div>
                    </div>
                    <!-- Contact Us -->
                    <div class="col-md-12 col-lg-4 mb-4 mb-lg-0">
                        <h4 class="fw-bold">Contact Us</h4>
                        <div class="d-flex align-items-start mb-3">
                            <i class="fa fa-map-marker-alt fa-sm danger me-2" style="font-size: 1.25rem; line-height: 1.4;"></i>
                            <div>
                                <strong>Alamat</strong><br>
                                <a href="https://www.google.com/maps/place/LSP+ALKINDO/@-6.1837654,106.9310972,17z/data=!4m14!1m7!3m6!1s0x2e69f4a89f8e595f:0x1cea17f70d586889!2sPT+United+Tractors+Tbk!8m2!3d-6.1837654!4d106.9310972!16s%2Fg%2F1vy5djpj!3m5!1s0x2e698b2f48cc2d99:0x5a38e9abd1c91ba8!8m2!3d-6.1841574!4d106.9317244!16s%2Fg%2F11vr3x2g8v?entry=ttu" 
                                    target="_blank" 
                                    class="text-decoration-none text-white">
                                    {{$contacts->alamat}}
                                </a>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-3">
                            <i class="fa fa-phone-alt fa-sm danger me-2" style="font-size: 1.25rem; line-height: 1.4;"></i>
                            <div>
                                <strong>Phone :</strong> 
                                <a href="tel:{{$contacts->telepon}}" class="text-decoration-none text-white">{{$contacts->telepon}}</a>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-4">
                            <i class="fa fa-envelope fa-sm danger me-2" style="font-size: 1.25rem; line-height: 1.4;"></i>
                            <div>
                                <strong>Email :</strong> 
                                <a href="mailto:{{$contacts->email}}" class="text-decoration-none text-white">{{$contacts->email}}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom bg-darker text-white py-3">
            <div class="container">
                <div class="row">
                    <!-- Copyright -->
                    <div class="col-12 col-md-6 text-center text-md-start mb-2 mb-md-0">
                        &copy; 2024 <strong>LSP ALKINDO</strong>. All Rights Reserved.
                    </div>
                    <!-- Social Links -->
                    <div class="col-12 col-md-6 text-center text-md-end">
                        <div class="social-links">
                            <a href="under-construction" class="text-white mx-2"><i class="fab fa-facebook fa-2x"></i></a>
                            <a href="under-construction" class="text-white mx-2"><i class="fab fa-twitter fa-2x"></i></a>
                            <a href="https://www.instagram.com/lspalkindo/" class="text-white mx-2"><i class="fab fa-instagram fa-2x"></i></a>
                            <a href="under-construction" class="text-white mx-2"><i class="fab fa-youtube fa-2x"></i></a>
                            <a href="https://id.linkedin.com/in/alyviaamanda?trk=people-guest_people_search-card" class="text-white mx-2"><i class="fab fa-linkedin fa-2x"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- End Footer -->

    <!-- to top -->
    <a href="#" class="btn-to-top p-3">
        <i class="fa fa-chevron-up"></i>
    </a>
    <!-- end to top -->

    <script src="assets/vendor/jquery/jquery-3.6.0.min.js"></script>
    <script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/fontawesome/js/all.min.js"></script>
    <script src="assets/vendor/masonry/masonry.pkgd.min.js"></script>
    <script src="assets/vendor/aos/dist/aos.js"></script>
    <script src="assets/vendor/isotope/isotope.pkgd.min.js"></script>
    <script src="assets/js/app.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
        fetch('update_stats.php') 
            .then(response => response.json())
            .then(data => {
                document.getElementById('visits-today').textContent = data.visits_today;
                document.getElementById('total-visits').textContent = data.total_visits;
            })
            .catch(error => console.error('Error fetching visitor stats:', error));
        });
    </script>
    </body>

</html>