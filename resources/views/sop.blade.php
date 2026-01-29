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

<title>Standard Operating Procedure (SOP)</title>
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
            font-size: 20px;
        }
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
    }

    @media (max-width: 768px) {
        .breadcumbs {
            padding: 10px 0;
            text-align: center;
        }

        .breadcumbs h2 {
            font-size: 24px;
        }
    }

    /* Style untuk detail yang expand */
    .detail-row {
        display: none;
        background-color: #f8f9fa;
    }

    .detail-row.show {
        display: table-row;
        animation: fadeIn 0.3s ease-in;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    .detail-content {
        padding: 10px 0 10px 0; /* hilangkan padding kiri-kanan berlebihan */
        border-left: 4px solid #2e5496;
    }

    .detail-section {
        margin-bottom: 10px; /* jarak antar section */
        padding-left: 5px; /* sedikir indent ke kanan biar rapih */
    }

    .detail-section h6 {
        color: #dc3545;
        font-weight: bold;
        font-size: 14px;
        margin-bottom: 5px;
        text-align: left; /* pastikan selalu kiri */
    }

    .detail-section p {
        margin: 0;
        line-height: 1.4;
        color: #333;
        text-align: left; /* pastikan selalu kiri */
    }

    .btn-toggle {
        transition: all 0.3s ease;
    }

    .btn-toggle.active {
        background-color: #198754 !important;
        border-color: #198754 !important;
        color: #fff !important;
    }

    .btn-toggle i {
        transition: transform 0.3s ease;
    }

    .btn-toggle.active i {
        transform: rotate(180deg);
    }

    tr.table-row-clickable {
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    tr.table-row-clickable:hover {
        background-color: #f0f0f0;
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
            <a class="nav-link fw-bolder fs-6 dropdown-toggle active" href="#" id="navbarDropdownMenuLink" role="button"
            data-bs-toggle="dropdown" aria-expanded="false">
            Tata Kelola
            </a> 
            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                <li><a class="dropdown-item fs-6 " href="peraturan">Peraturan Perusahaan</a></li>
                <li><a class="dropdown-item fs-6 " href="bisnis">Etika Bisnis</a></li>
                <li><a class="dropdown-item fs-6 " href="kerja">Etika Kerja</a></li>
                <li><a class="dropdown-item fs-6 " href="wbs">Whistle Blowing System</a></li>
                <li><a class="dropdown-item fs-6 " href="sop">Standard Operating Procedure (SOP)</a></li>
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
            <a class="nav-link fw-bolder fs-6" href="contact">Kontak Kami</a>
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

<!-- breadcumbs -->
<div class="container py-5">
    <div class="text-center mb-4">
        <h5 class="fw-bold mb-1">STANDAR OPERASIONAL PROSEDURE (SOP)</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered align-middle text-start">
            <thead style="background-color: #f8f9fa;">
                <tr class="text-center">
                    <th style="width: 60px;">NO</th>
                    <th>KETERANGAN</th>
                    <th style="width: 100px;">DESKRIPSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sops as $index => $sop)
                    <tr class="table-row-clickable">
                        <td class="text-center">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $sop->keterangan }}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-danger btn-sm btn-toggle" onclick="toggleDetail({{ $sop->id }})">
                                Detail
                            </button>
                        </td>
                    </tr>
                    <tr class="detail-row" id="detail-{{ $sop->id }}">
                        <td colspan="3">
                            <div class="detail-content">
                                <div class="detail-section">
                                    <p>{{ $sop->keterangan }}</p>
                                </div>
                                <div class="detail-section">
                                    <h6>Tujuan</h6>
                                    <p>{{ $sop->tujuan }}</p>
                                </div>
                                <div class="detail-section">
                                    <h6>Ruang Lingkup</h6>
                                    <p>{{ $sop->ruang_lingkup }}</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Belum ada data SOP.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<!-- end breadcumbs -->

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

    function toggleDetail(id) {
        const detailRow = document.getElementById('detail-' + id);
        const allButtons = document.querySelectorAll('.btn-toggle');
        let currentButton = null;
        
        // Cari button yang diklik
        allButtons.forEach(btn => {
            if (btn.getAttribute('onclick') === `toggleDetail(${id})`) {
                currentButton = btn;
            }
        });
        
        if (!currentButton) return;
        
        const icon = currentButton.querySelector('i');
        
        // Tutup semua detail yang terbuka kecuali yang diklik
        const allDetails = document.querySelectorAll('.detail-row');
        allDetails.forEach(row => {
            if (row.id !== 'detail-' + id && row.classList.contains('show')) {
                row.classList.remove('show');
            }
        });
        
        // Reset semua button kecuali yang diklik
        allButtons.forEach(btn => {
            if (btn !== currentButton && btn.classList.contains('active')) {
                btn.classList.remove('active');
                const btnIcon = btn.querySelector('i');
                btnIcon.classList.remove('fa-chevron-up');
                btnIcon.classList.add('fa-chevron-down');
            }
        });
        
        // Toggle detail yang diklik
        if (detailRow.classList.contains('show')) {
            detailRow.classList.remove('show');
            currentButton.classList.remove('active');
            icon.classList.remove('fa-chevron-up');
            icon.classList.add('fa-chevron-down');
        } else {
            detailRow.classList.add('show');
            currentButton.classList.add('active');
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-up');
            
            // Smooth scroll ke detail
            setTimeout(() => {
                detailRow.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }, 100);
        }
    }
</script>

</body>

</html>