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

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<title>Download</title>
<style>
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

</head>

<body>  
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
            <a class="nav-link fw-bolder fs-6 dropdown-toggle " href="#" id="navbarDropdownMenuLink" role="button"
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
            <a class="nav-link fw-bolder fs-6 dropdown-toggle " href="#" id="navbarDropdownMenuLink" role="button"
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
            <a class="nav-link fw-bolder fs-6" href="contact">Kontak Kami</a>
        </li>
        <li class="nav-item">
            <a class="nav-link fw-bolder fs-6 active" href="download">Download</a>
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

<!-- Table -->
<div class="container mt-5">
    <h6 class="fw-bold mb-4">LSP ALKINDO memiliki skema sertifikasi mekanik dan operator dengan total jumlah 17 skema sertifikasi, sebagai berikut :</h6>
    
    <!-- Bagian Skema Terakreditasi KAN -->
    <h6 class="fw-bold mt-5 mb-3">A. Skema Terakreditasi KAN</h6>
    <table class="table table-striped table-bordered mb-5">
        <thead class="thead-dark text-center">
            <tr>
                <th>No</th>
                <th>KLASIFIKASI</th>
                <th>SUBKLASIFIKASI</th>
                <th>KUALIFIKASI</th>
                <th>JABATAN KERJA</th>
                <th>JENJANG</th>
                <th>ACUAN</th>
                <th>FILE</th>
            </tr>
        </thead>
        <tbody class="text-center">
            <tr>
                <td>1</td>
                <td>Mekanikal</td>
                <td>Alat Berat</td>
                <td>Operator</td>
                <td class="text-start">Mekanik Engine Tingkat Dasar</td>
                <td>3</td>
                <td>SKKNI 382-2015</td>
                <td>
                    <a href="pdf/03.Skema Sertifikasi Mekanik Engine Tingkat Dasar.pdf" class="text-danger fw-bold text-decoration-none" target="_blank">
                        Download
                    </a>
                </td>
            </tr>
            <tr>
                <td>2</td>
                <td>Mekanikal</td>
                <td>Alat Berat</td>
                <td>Operator</td>
                <td class="text-start">Mekanik Engine Tingkat Dasar Level 2</td>
                <td>2</td>
                <td>SKKNI 382-2015</td>
                <td>
                    <a href="pdf/02.Skema Sertifikasi Mekanik Engine Tingkat Dasar Level 2.pdf" class="text-danger fw-bold text-decoration-none" target="_blank">
                        Download
                    </a>
                </td>
            </tr>
            <tr>
                <td>3</td>
                <td>Mekanikal</td>
                <td>Alat Berat</td>
                <td>Operator</td>
                <td class="text-start">Mekanik Hidrolik Alat Berat Yunior</td>
                <td>2</td>
                <td>SKKNI 088-2010</td>
                <td>
                    <a href="pdf/04.Skema Sertifikasi Mekanik Hidrolik Alat Berat Yunior.pdf" class="text-danger fw-bold text-decoration-none" target="_blank">
                        Download
                    </a>
                </td>
            </tr>
        </tbody>
    </table>
    
    <!-- Bagian Skema Belum Terakreditasi KAN -->
    <h6 class="fw-bold mt-5 mb-3">B. Skema Belum Terakreditasi KAN</h6>
    <table class="table table-striped table-bordered">
        <thead class="thead-dark text-center">
            <tr>
                <th>No</th>
                <th>KLASIFIKASI</th>
                <th>SUBKLASIFIKASI</th>
                <th>KUALIFIKASI</th>
                <th>JABATAN KERJA</th>
                <th>JENJANG</th>
                <th>ACUAN</th>
                <th>FILE</th>
            </tr>
        </thead>
        <tbody class="text-center">
            <tr>
                <td>1</td>
                <td>Mekanikal</td>
                <td>Alat Berat</td>
                <td>Ahli</td>
                <td class="text-start">Manajer Alat Berat</td>
                <td>8</td>
                <td>SKKNI 206-2013</td>
                <td>
                    <a href="pdf/01.Skema sertifikasi Manajer Alat Berat.pdf" class="text-danger fw-bold text-decoration-none" target="_blank">
                        Download
                    </a>
                </td>
            </tr>
            <tr>
                <td>2</td>
                <td>Mekanikal</td>
                <td>Alat Berat</td>
                <td>Operator</td>
                <td class="text-start">Operator Backhoe Loader</td>
                <td>2</td>
                <td>SKKNI 089-2010</td>
                <td>
                    <a href="pdf/06.Skema Sertifikasi Operator Backhoe Loader.pdf" class="text-danger fw-bold text-decoration-none" target="_blank">
                        Download
                    </a>
                </td>
            </tr>
            <tr>
                <td>3</td>
                <td>Mekanikal</td>
                <td>Alat Berat</td>
                <td>Operator</td>
                <td class="text-start">Operator Bore Pile</td>
                <td>2</td>
                <td>SKKNI 111-2015</td>
                <td>
                    <a href="pdf/16.Skema Sertifikasi Operator Bore Pile.pdf" class="text-danger fw-bold text-decoration-none" target="_blank">
                        Download
                    </a>
                </td>
            </tr>
            <tr>
                <td>4</td>
                <td>Mekanikal</td>
                <td>Alat Berat</td>
                <td>Operator</td>
                <td class="text-start">Operator Bore Pile Level 3</td>
                <td>3</td>
                <td>SKKNI 111-2015</td>
                <td>
                    <a href="pdf/17.Skema Sertifikasi Operator Bore Pile Level 3.pdf" class="text-danger fw-bold text-decoration-none" target="_blank">
                        Download
                    </a>
                </td>
            </tr>
            <tr>
                <td>5</td>
                <td>Mekanikal</td>
                <td>Alat Berat</td>
                <td>Operator</td>
                <td class="text-start">Operator Bulldozer Level 2</td>
                <td>2</td>
                <td>SKKK 27-2022</td>
                <td>
                    <a href="pdf/11.Skema Sertifikasi Operator Bulldozer Level 2.pdf" class="text-danger fw-bold text-decoration-none" target="_blank">
                        Download
                    </a>
                </td>
            </tr>
            <tr>
                <td>6</td>
                <td>Mekanikal</td>
                <td>Alat Berat</td>
                <td>Operator</td>
                <td class="text-start">Operator Crane Jembatan</td>
                <td>2</td>
                <td>SKKNI 135-2015</td>
                <td>
                    <a href="pdf/10.Skema Sertifikasi Operator Crane Jembatan.pdf" class="text-danger fw-bold text-decoration-none" target="_blank">
                        Download
                    </a>
                </td>
            </tr>
            <tr>
                <td>7</td>
                <td>Mekanikal</td>
                <td>Alat Berat</td>
                <td>Operator</td>
                <td class="text-start">Operator Crane Mobil</td>
                <td>2</td>
                <td>SKKNI 135-2015</td>
                <td>
                    <a href="pdf/09.Skema Sertifikasi Operator Crane Mobil.pdf" class="text-danger fw-bold text-decoration-none" target="_blank">
                        Download
                    </a>
                </td>
            </tr>
            <tr>
                <td>8</td>
                <td>Mekanikal</td>
                <td>Alat Berat</td>
                <td>Operator</td>
                <td class="text-start">Operator Dump Truck</td>
                <td>2</td>
                <td>SKKNI 132-2015</td>
                <td>
                    <a href="pdf/05.Skema Sertifikasi Operator Dump Truck.pdf" class="text-danger fw-bold text-decoration-none" target="_blank">
                        Download
                    </a>
                </td>
            </tr>
            <tr>
                <td>9</td>
                <td>Mekanikal</td>
                <td>Alat Berat</td>
                <td>Operator</td>
                <td class="text-start">Operator Motor Grader Level 2</td>
                <td>2</td>
                <td>SKKK 30-2022</td>
                <td>
                    <a href="pdf/12.Skema Sertifikasi Operator Motor Grader Level 2.pdf" class="text-danger fw-bold text-decoration-none" target="_blank">
                        Download
                    </a>
                </td>
            </tr>
            <tr>
                <td>10</td>
                <td>Mekanikal</td>
                <td>Alat Berat</td>
                <td>Operator</td>
                <td class="text-start">Operator Ripper Tractor</td>
                <td>2</td>
                <td>SKKNI 165-2019</td>
                <td>
                    <a href="pdf/08.Skema Sertifikasi Operator Ripper Tractor.pdf" class="text-danger fw-bold text-decoration-none" target="_blank">
                        Download
                    </a>
                </td>
            </tr>
            <tr>
                <td>11</td>
                <td>Mekanikal</td>
                <td>Alat Berat</td>
                <td>Operator</td>
                <td class="text-start">Operator Wheel Excavator Yunior</td>
                <td>2</td>
                <td>SKKNI 091-2010</td>
                <td>
                    <a href="pdf/07.Skema Sertifikasi Operator Wheel Excavator Yunior.pdf" class="text-danger fw-bold text-decoration-none" target="_blank">
                        Download
                    </a>
                </td>
            </tr>
            <tr>
                <td>12</td>
                <td>Mekanikal</td>
                <td>Alat Berat</td>
                <td>Operator</td>
                <td class="text-start">Operator Wheel Loader Level 2</td>
                <td>2</td>
                <td>SKKK 33-2022</td>
                <td>
                    <a href="pdf/13.Skema Sertifikasi Operator Wheel Loader Level 2.pdf" class="text-danger fw-bold text-decoration-none" target="_blank">
                        Download
                    </a>
                </td>
            </tr>
            <tr>
                <td>13</td>
                <td>Mekanikal</td>
                <td>Teknik Lifting</td>
                <td>Operator</td>
                <td class="text-start">Operator Forklift</td>
                <td>2</td>
                <td>SKKNI 135-2015</td>
                <td>
                    <a href="pdf/14.Skema Sertifikasi Operator Forklift.pdf" class="text-danger fw-bold text-decoration-none" target="_blank">
                        Download
                    </a>
                </td>
            </tr>
            <tr>
                <td>14</td>
                <td>Mekanikal</td>
                <td>Teknik Lifting</td>
                <td>Operator</td>
                <td class="text-start">Operator Slinging and Rigging</td>
                <td>2</td>
                <td>SKKNI 135-2015</td>
                <td>
                    <a href="pdf/15.Skema Sertifikasi Operator Slinging and Rigging.pdf" class="text-danger fw-bold text-decoration-none" target="_blank">
                        Download
                    </a>
                </td>
            </tr>
        </tbody>
    </table>
</div>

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
                                    Jl. Raya Bekasi No.KM. 22, Cakung Bar., Kec. Cakung, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13910
                            </a>
                        </div>
                    </div>
                    <div class="d-flex align-items-start mb-3">
                        <i class="fa fa-phone-alt fa-sm danger me-2" style="font-size: 1.25rem; line-height: 1.4;"></i>
                        <div>
                            <strong>Phone :</strong> 
                            <a href="" class="text-decoration-none text-white"> 021 461 9657</a>
                        </div>
                    </div>
                    <div class="d-flex align-items-start mb-4">
                        <i class="fa fa-envelope fa-sm danger me-2" style="font-size: 1.25rem; line-height: 1.4;"></i>
                        <div>
                            <strong>Email :</strong> 
                            <a href="" class="text-decoration-none text-white">customercare@lspalkindo.co.id</a>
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

<!-- Bootstrap Bundle with Popper -->
<script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<!-- aos -->
<script src="assets/vendor/aos/dist/aos.js"></script>
<!-- custom js -->
<script src="assets/js/main.js"></script>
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
