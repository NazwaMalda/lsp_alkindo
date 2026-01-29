<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    HomeController,
    AboutController,
    AgendaController,
    ContactController,
    AuthController,
    ClientController,
    DashboardController,
    ServiceController,
    SliderController,
    TeamController,
    VisiController,
    BudayaController,
    PerusahaanController,
    OrganisasiController,
    ProsedurController,
    NewsController,
    WbsController,
    UndanganController,
    SopController,
    SkController,
    PeraturanController,
    BisnisController,
    KerjaController,
    TabelController,
    GaleriController,
    DataAsesiController
};

// PUBLIC ROUTES (USER)
Route::get('/', [HomeController::class, 'index']);
Route::get('/about', [HomeController::class, 'about']);
Route::get('/agenda', [HomeController::class, 'agenda']);
Route::get('/budaya', [HomeController::class, 'budaya']);
Route::get('/contact', [HomeController::class, 'contact']);
Route::get('/galeri', [HomeController::class, 'galeri']);
Route::get('/news', [HomeController::class, 'news']);
Route::get('/wbs', [HomeController::class, 'wbs']);
Route::get('/peraturan', [HomeController::class, 'peraturan']);
Route::get('/bisnis', [HomeController::class, 'bisnis']);
Route::get('/kerja', [HomeController::class, 'kerja']);
Route::get('/organisasi', [HomeController::class, 'organisasi']);
Route::get('/perusahaan', [HomeController::class, 'perusahaan']);
Route::get('/prosedur', [HomeController::class, 'prosedur']);
Route::get('/slider', [HomeController::class, 'slider']);
Route::get('/services', [HomeController::class, 'services']);
Route::get('/team', [HomeController::class, 'team']);
Route::get('/tabel', [HomeController::class, 'tabel']);
Route::get('/visi', [HomeController::class, 'visi']);

// Route Baru: Data Asesi Sertifikasi (Tampilan Publik di Website)
Route::get('/data_asesi', [HomeController::class, 'data_asesi'])->name('website.data_asesi');

// Static Pages / Under Development
Route::get('/under-construction', fn() => view('under-construction'));
Route::get('/dewan', fn() => view('dewan'));
Route::get('/pengurus', fn() => view('pengurus'));
Route::get('/asesor', fn() => view('asesor'));
Route::get('/tempat', fn() => view('tempat'));
Route::get('/persyaratan', fn() => view('persyaratan'));
Route::get('/institusi', fn() => view('institusi'));
Route::get('/kalender', fn() => view('kalender'));
Route::get('/laporan', fn() => view('laporan'));
Route::get('/download', fn() => view('download'));
Route::get('/search', fn() => view('search'));

// Public Functional Data
Route::get('/sop', [SopController::class, 'publicIndex'])->name('sop.public');
Route::get('/sk', [SkController::class, 'publicIndex'])->name('sk.public');
Route::get('/undangan', [UndanganController::class, 'publicIndex'])->name('undangan.index');

// AUTH ROUTES
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticated']);
Route::get('/logout', [AuthController::class, 'logout']);

// ADMIN ROUTES
Route::prefix('/admin')->middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Route Resource: Mengotomatisasi Index, Create, Store, Edit, Update, Destroy
    Route::resource('abouts', AboutController::class);
    Route::resource('agendas', AgendaController::class);
    Route::resource('budayas', BudayaController::class);
    Route::resource('contacts', ContactController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('newss', NewsController::class);
    Route::resource('wbss', WbsController::class);
    Route::resource('undangans', UndanganController::class);
    Route::resource('sops', SopController::class);
    Route::resource('sks', SkController::class);
    Route::resource('peraturans', PeraturanController::class);
    Route::resource('bisniss', BisnisController::class);
    Route::resource('kerjas', KerjaController::class);
    Route::resource('organisasis', OrganisasiController::class);
    Route::resource('perusahaans', PerusahaanController::class);
    Route::resource('prosedurs', ProsedurController::class);
    Route::resource('sliders', SliderController::class);
    Route::resource('services', ServiceController::class);
    Route::resource('tabels', TabelController::class);
    Route::resource('teams', TeamController::class);
    Route::resource('visis', VisiController::class);
    Route::resource('galeris', GaleriController::class);

    // Khusus CRUD Data Asesi untuk Admin
    Route::resource('data_asesi', DataAsesiController::class)->names('asesi');
});
