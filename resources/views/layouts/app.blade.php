<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title')</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="/lte/plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="/lte/dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
      <!-- Brand Logo -->
      <a href="/admin/dashboard" class="brand-link">
          <img src="/lte/dist/img/logo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
          <span class="brand-text font-weight-light">LSP ALKINDO</span>
      </a>

      <!-- Sidebar -->
      <div class="sidebar">
          <!-- Sidebar user panel -->
          <div class="user-panel mt-3 pb-3 mb-3 d-flex">
              <div class="image">
                  <img src="/lte/dist/img/AdminLTELogo.png" class="img-circle elevation-2" alt="User Image">
              </div>
              <div class="info">
                  <a href="/admin/dashboard" class="d-block">{{ Auth::user()->email }}</a>
              </div>
          </div>

          <!-- Sidebar Menu -->
          <nav class="mt-2">
              <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                  <!-- Dashboard -->
                  <li class="nav-item">
                      <a href="/admin/dashboard" class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-tachometer-alt"></i>
                          <p>Dashboard</p>
                      </a>
                  </li>

                  <!-- Lihat Website -->
                  <li class="nav-item">
                      <a href="/" target="_blank" class="nav-link">
                          <i class="nav-icon fas fa-link"></i>
                          <p>Lihat Website</p>
                      </a>
                  </li>

                  <!-- Beranda -->
                  <li class="nav-item {{ Request::is('admin/sliders', 'admin/tabels', 'admin/services', 'admin/agendas', 'admin/galeris', 'admin/clients') ? 'menu-open' : '' }}">
                      <a href="#" class="nav-link {{ Request::is('admin/sliders', 'admin/tabels', 'admin/services', 'admin/agendas', 'admin/galeris', 'admin/clients') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-th"></i>
                          <p>Beranda<i class="right fas fa-angle-left"></i></p>
                      </a>
                      <ul class="nav nav-treeview">
                          <li class="nav-item"><a href="/admin/sliders" class="nav-link {{ Request::is('admin/sliders') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Data Sliders</p></a></li>
                          <li class="nav-item"><a href="/admin/tabels" class="nav-link {{ Request::is('admin/tabels') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Data Tabel</p></a></li>
                          <li class="nav-item"><a href="/admin/services" class="nav-link {{ Request::is('admin/services') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Data Perhargaan</p></a></li>
                          <li class="nav-item"><a href="/admin/agendas" class="nav-link {{ Request::is('admin/agendas') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Data Agenda</p></a></li>
                          <li class="nav-item"><a href="/admin/galeris" class="nav-link {{ Request::is('admin/galeris') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Data Gallery</p></a></li>
                          <li class="nav-item"><a href="/admin/clients" class="nav-link {{ Request::is('admin/clients') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Data Bekerja Sama</p></a></li>
                      </ul>
                  </li>

                  <!-- Tentang Kami -->
                  <li class="nav-item {{ Request::is('admin/abouts', 'admin/visis', 'admin/budayas', 'admin/perusahaans', 'admin/organisasis', 'admin/teams') ? 'menu-open' : '' }}">
                      <a href="#" class="nav-link {{ Request::is('admin/abouts', 'admin/visis', 'admin/budayas', 'admin/perusahaans', 'admin/organisasis', 'admin/teams') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-user"></i>
                          <p>Tentang Kami<i class="right fas fa-angle-left"></i></p>
                      </a>
                      <ul class="nav nav-treeview">
                          <li class="nav-item"><a href="/admin/abouts" class="nav-link {{ Request::is('admin/abouts') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Sekilas LSP ALKINDO</p></a></li>
                          <li class="nav-item"><a href="/admin/visis" class="nav-link {{ Request::is('admin/visis') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Visi, Misi & Sasaran Mutu</p></a></li>
                          <li class="nav-item"><a href="/admin/budayas" class="nav-link {{ Request::is('admin/budayas') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Nilai Kebudayaan</p></a></li>
                          <li class="nav-item"><a href="/admin/perusahaans" class="nav-link {{ Request::is('admin/perusahaans') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Perusahaan Berdiri</p></a></li>
                          <li class="nav-item"><a href="/admin/organisasis" class="nav-link {{ Request::is('admin/organisasis') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Struktur Organisasi</p></a></li>
                          <li class="nav-item"><a href="/admin/teams" class="nav-link {{ Request::is('admin/teams') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Data Pengurus</p></a></li>
                      </ul>
                  </li>

                  <!-- Tata Kelola -->
                  <li class="nav-item {{ Request::is('admin/wbss', 'admin/sops', 'admin/sks') ? 'menu-open' : '' }}">
                      <a href="#" class="nav-link {{ Request::is('admin/wbss', 'admin/sops', 'admin/sks') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-user"></i>
                          <p>Tata Kelola<i class="right fas fa-angle-left"></i></p>
                      </a>
                      <ul class="nav nav-treeview">
                          <li class="nav-item"><a href="/admin/wbss" class="nav-link {{ Request::is('admin/wbss') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Whistle Blowing System</p></a></li>
                          <li class="nav-item"><a href="/admin/sops" class="nav-link {{ Request::is('admin/sops') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Standard Operating Procedure (SOP)</p></a></li>
                          <li class="nav-item"><a href="/admin/sks" class="nav-link {{ Request::is('admin/sks') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Surat Keputusan (SK)</p></a></li>
                      </ul>
                  </li>

                  <!-- Ruang Informasi -->
                  <li class="nav-item {{ Request::is('admin/undangans') ? 'menu-open' : '' }}">
                      <a href="#" class="nav-link {{ Request::is('admin/undangans') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-info-circle"></i>
                          <p>Ruang Informasi<i class="right fas fa-angle-left"></i></p>
                      </a>
                      <ul class="nav nav-treeview">
                          <li class="nav-item"><a href="/admin/undangans" class="nav-link {{ Request::is('admin/undangans') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Perundangan - Undangan</p></a></li>
                      </ul>
                  </li>

                  <!-- Sertifikasi -->
                  <li class="nav-item {{ Request::is('admin/prosedurs') ? 'menu-open' : '' }}">
                      <a href="#" class="nav-link {{ Request::is('admin/prosedurs') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-certificate"></i>
                          <p>Sertifikasi<i class="right fas fa-angle-left"></i></p>
                      </a>
                      <ul class="nav nav-treeview">
                          <li class="nav-item"><a href="/admin/prosedurs" class="nav-link {{ Request::is('admin/prosedurs') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Prosedur Sertifikasi</p></a></li>
                      </ul>
                      <ul class="nav nav-treeview">
                          <li class="nav-item">
                            <a href="{{ route('asesi.index') }}" class="nav-link {{ Request::is('admin/data-asesi*') ? 'active' : '' }}">
                              <i class="far fa-circle nav-icon"></i><p>Data Asesi Sertifikasi</p>
                            </a>
                          </li>
                      </ul>
                  </li>

                  <!-- Kontak Kami -->
                  <li class="nav-item">
                      <a href="/admin/contacts" class="nav-link {{ Request::is('admin/contacts') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-phone"></i>
                          <p>Kontak Kami</p>
                      </a>
                  </li>

                  <!-- News -->
                  <li class="nav-item">
                      <a href="/admin/newss" class="nav-link {{ Request::is('admin/newss') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-newspaper"></i>
                          <p>News</p>
                      </a>
                  </li>

                  <!-- Logout -->
                  <li class="nav-item">
                      <a href="/login" class="nav-link">
                          <i class="nav-icon fas fa-arrow-left"></i>
                          <p>Logout</p>
                      </a>
                  </li>

              </ul>
          </nav>
          <!-- /.sidebar-menu -->
      </div>
      <!-- /.sidebar -->
  </aside>


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">@yield('title')</h1>
          </div>
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- /.col-md-6 -->
          <div class="col-lg-12">

            <div class="card card-primary card-outline">
              <div class="card-header">
                <h5 class="m-0">@yield('title')</h5>
              </div>
              <div class="card-body">

              @yield('content')


              </div>
            </div>
          </div>
          <!-- /.col-md-6 -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
    <div class="p-3">
      <h5>Title</h5>
      <p>Sidebar content</p>
    </div>
  </aside>
  <!-- /.control-sidebar -->

  <!-- Main Footer -->
  <footer class="main-footer">
    <!-- To the right -->
    <div class="float-right d-none d-sm-inline">
      Anything you want
    </div>
    <!-- Default to the left -->
    <strong>Copyright &copy; {{ date('Y') }} <a href="https://adminlte.io">LSP ALKINDO</a>.</strong> All rights reserved.
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->

<!-- jQuery -->
<script src="/lte/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="/lte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="/lte/dist/js/adminlte.min.js"></script>
</body>
</html>
