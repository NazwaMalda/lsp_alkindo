<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\About;
use App\Models\Agenda;
use App\Models\Contact;
use App\Models\Slider;
use App\Models\Service;
use App\Models\Client;
use App\Models\Team;
use App\Models\Visi;
use App\Models\Budaya;
use App\Models\Perusahaan;
use App\Models\Organisasi;
use App\Models\Prosedur;
use App\Models\News;
use App\Models\Wbs;
use App\Models\Peraturan;
use App\Models\Bisnis;
use App\Models\Kerja;
use App\Models\Tabel;
use App\Models\Galeri;
use App\Models\DataAsesi;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = Slider::all();
        $abouts = About::first();
        $agendas = Agenda::first();
        $visis = Visi::first();
        $budayas = Budaya::first();
        $perusahaans = Perusahaan::first();
        $organisasis = Organisasi::first();
        $prosedurs = Prosedur::first();
        $newss = News::all();
        $wbss = Wbs::all();
        $peraturans = Peraturan::all();
        $bisniss = Bisnis::all();
        $kerjas = Kerja::all();
        $services = Service::all();
        $tabels = Tabel::all();
        $galeris = Galeri::all();
        $clients = Client::all();
        $contacts = Contact::first();

        return view('home.index', compact(
            'sliders',
            'abouts',
            'agendas',
            'visis',
            'budayas',
            'perusahaans',
            'organisasis',
            'prosedurs',
            'newss',
            'wbss',
            'peraturans',
            'bisniss',
            'kerjas',
            'services',
            'tabels',
            'galeris',
            'clients',
            'contacts',
        ));
    }

    public function slider()
    {
        $sliders = Slider::all();
        $abouts = About::first();
        $agendas = Agenda::first();
        $visis = Visi::first();
        $budayas = Budaya::first();
        $perusahaans = Perusahaan::first();
        $organisasis = Organisasi::first();
        $prosedurs = Prosedur::first();
        $newss = News::all();
        $wbss = Wbs::all();
        $peraturans = Peraturan::all();
        $bisniss = Bisnis::all();
        $kerjas = Kerja::all();
        $services = Service::all();
        $tabels = Tabel::all();
        $galeris = Galeri::all();
        $clients = Client::all();
        $contacts = Contact::first();

        return view('home.slider', compact(
            'sliders',
            'abouts',
            'agendas',
            'visis',
            'budayas',
            'perusahaans',
            'organisasis',
            'prosedurs',
            'newss',
            'wbss',
            'peraturans',
            'bisniss',
            'kerjas',
            'services',
            'tabels',
            'galeris',
            'clients',
            'contacts',
        ));
    }

    public function about()
    {
        $sliders = Slider::all();
        $abouts = About::first();
        $agendas = Agenda::first();
        $visis = Visi::first();
        $budayas = Budaya::first();
        $perusahaans = Perusahaan::first();
        $organisasis = Organisasi::first();
        $prosedurs = Prosedur::first();
        $newss = News::all();
        $wbss = Wbs::all();
        $peraturans = Peraturan::all();
        $bisniss = Bisnis::all();
        $kerjas = Kerja::all();
        $services = Service::all();
        $tabels = Tabel::all();
        $galeris = Galeri::all();
        $clients = Client::all();
        $contacts = Contact::first();

        return view('home.about', compact(
            'sliders',
            'abouts',
            'agendas',
            'visis',
            'budayas',
            'perusahaans',
            'organisasis',
            'prosedurs',
            'newss',
            'wbss',
            'peraturans',
            'bisniss',
            'kerjas',
            'services',
            'tabels',
            'galeris',
            'clients',
            'contacts',
        ));
    }

    public function visi()
    {
        $sliders = Slider::all();
        $abouts = About::first();
        $agendas = Agenda::first();
        $visis = Visi::first();
        $budayas = Budaya::first();
        $perusahaans = Perusahaan::first();
        $organisasis = Organisasi::first();
        $prosedurs = Prosedur::first();
        $newss = News::all();
        $wbss = Wbs::all();
        $peraturans = Peraturan::all();
        $bisniss = Bisnis::all();
        $kerjas = Kerja::all();
        $services = Service::all();
        $tabels = Tabel::all();
        $galeris = Galeri::all();
        $clients = Client::all();
        $contacts = Contact::first();

        return view('home.visi', compact(
            'sliders',
            'abouts',
            'agendas',
            'visis',
            'budayas',
            'perusahaans',
            'organisasis',
            'prosedurs',
            'newss',
            'wbss',
            'peraturans',
            'bisniss',
            'kerjas',
            'services',
            'tabels',
            'galeris',
            'clients',
            'contacts',
        ));
    }

    public function wbs()
    {
        $sliders = Slider::all();
        $abouts = About::first();
        $agendas = Agenda::first();
        $visis = Visi::first();
        $budayas = Budaya::first();
        $perusahaans = Perusahaan::first();
        $organisasis = Organisasi::first();
        $prosedurs = Prosedur::first();
        $newss = News::all();
        $wbss = Wbs::all();
        $peraturans = Peraturan::all();
        $bisniss = Bisnis::all();
        $kerjas = Kerja::all();
        $services = Service::all();
        $tabels = Tabel::all();
        $galeris = Galeri::all();
        $clients = Client::all();
        $contacts = Contact::first();

        return view('home.wbs', compact(
            'sliders',
            'abouts',
            'agendas',
            'visis',
            'budayas',
            'perusahaans',
            'organisasis',
            'prosedurs',
            'newss',
            'wbss',
            'peraturans',
            'bisniss',
            'kerjas',
            'services',
            'tabels',
            'galeris',
            'clients',
            'contacts',
        ));
    }

    public function peraturan()
    {
        $sliders = Slider::all();
        $abouts = About::first();
        $agendas = Agenda::first();
        $visis = Visi::first();
        $budayas = Budaya::first();
        $perusahaans = Perusahaan::first();
        $organisasis = Organisasi::first();
        $prosedurs = Prosedur::first();
        $newss = News::all();
        $wbss = Wbs::all();
        $peraturans = Peraturan::all();
        $bisniss = Bisnis::all();
        $kerjas = Kerja::all();
        $services = Service::all();
        $tabels = Tabel::all();
        $galeris = Galeri::all();
        $clients = Client::all();
        $contacts = Contact::first();

        return view('home.peraturan', compact(
            'sliders',
            'abouts',
            'agendas',
            'visis',
            'budayas',
            'perusahaans',
            'organisasis',
            'prosedurs',
            'newss',
            'wbss',
            'peraturans',
            'bisniss',
            'kerjas',
            'services',
            'tabels',
            'galeris',
            'clients',
            'contacts',
        ));
    }

    public function bisnis()
    {
        $sliders = Slider::all();
        $abouts = About::first();
        $agendas = Agenda::first();
        $visis = Visi::first();
        $budayas = Budaya::first();
        $perusahaans = Perusahaan::first();
        $organisasis = Organisasi::first();
        $prosedurs = Prosedur::first();
        $newss = News::all();
        $wbss = Wbs::all();
        $peraturans = Peraturan::all();
        $bisniss = Bisnis::all();
        $kerjas = Kerja::all();
        $services = Service::all();
        $tabels = Tabel::all();
        $galeris = Galeri::all();
        $clients = Client::all();
        $contacts = Contact::first();

        return view('home.bisnis', compact(
            'sliders',
            'abouts',
            'agendas',
            'visis',
            'budayas',
            'perusahaans',
            'organisasis',
            'prosedurs',
            'newss',
            'wbss',
            'peraturans',
            'bisniss',
            'kerjas',
            'services',
            'tabels',
            'galeris',
            'clients',
            'contacts',
        ));
    }

    public function kerja()
    {
        $sliders = Slider::all();
        $abouts = About::first();
        $agendas = Agenda::first();
        $visis = Visi::first();
        $budayas = Budaya::first();
        $perusahaans = Perusahaan::first();
        $organisasis = Organisasi::first();
        $prosedurs = Prosedur::first();
        $newss = News::all();
        $wbss = Wbs::all();
        $peraturans = Peraturan::all();
        $bisniss = Bisnis::all();
        $kerjas = Kerja::all();
        $services = Service::all();
        $tabels = Tabel::all();
        $galeris = Galeri::all();
        $clients = Client::all();
        $contacts = Contact::first();

        return view('home.kerja', compact(
            'sliders',
            'abouts',
            'agendas',
            'visis',
            'budayas',
            'perusahaans',
            'organisasis',
            'prosedurs',
            'newss',
            'wbss',
            'peraturans',
            'bisniss',
            'kerjas',
            'services',
            'tabels',
            'galeris',
            'clients',
            'contacts',
        ));
    }

    public function news()
    {
        $abouts = About::first();
        $agendas = Agenda::first();
        $visis = Visi::first();
        $budayas = Budaya::first();
        $perusahaans = Perusahaan::first();
        $organisasis = Organisasi::first();
        $prosedurs = Prosedur::first();
        $newss = News::first();
        $clients = Client::all();
        $teams = Team::all();
        $contacts = Contact::first();
        $services = Service::all();
        $tabels = Tabel::all();
        $galeris = Galeri::all();

        return view('home.news', compact(
            'abouts',
            'agendas',
            'visis',
            'budayas',
            'perusahaans',
            'organisasis',
            'prosedurs',
            'newss',
            'clients',
            'teams',
            'contacts',
            'services',
            'tabels',
            'galeris',
        ));
    }

    public function organisasi()
    {
        $abouts = About::first();
        $agendas = Agenda::first();
        $visis = Visi::first();
        $budayas = Budaya::first();
        $perusahaans = Perusahaan::first();
        $organisasis = Organisasi::first();
        $prosedurs = Prosedur::first();
        $newss = News::first();
        $clients = Client::all();
        $teams = Team::all();
        $contacts = Contact::first();
        $services = Service::all();
        $tabels = Tabel::all();
        $galeris = Galeri::all();

        return view('home.organisasi', compact(
            'abouts',
            'agendas',
            'visis',
            'budayas',
            'perusahaans',
            'organisasis',
            'prosedurs',
            'newss',
            'clients',
            'teams',
            'contacts',
            'services',
            'tabels',
            'galeris',
        ));
    }

    public function prosedur()
    {
        $abouts = About::first();
        $agendas = Agenda::first();
        $visis = Visi::first();
        $budayas = Budaya::first();
        $perusahaans = Perusahaan::first();
        $organisasis = Organisasi::first();
        $prosedurs = Prosedur::first();
        $newss = News::first();
        $clients = Client::all();
        $teams = Team::all();
        $contacts = Contact::first();
        $services = Service::all();
        $tabels = Tabel::all();
        $galeris = Galeri::all();

        return view('home.prosedur', compact(
            'abouts',
            'agendas',
            'visis',
            'budayas',
            'perusahaans',
            'organisasis',
            'prosedurs',
            'newss',
            'clients',
            'teams',
            'contacts',
            'services',
            'tabels',
            'galeris',
        ));
    }

    public function agenda()
    {
        $abouts = About::first();
        $agendas = Agenda::first();
        $visis = Visi::first();
        $budayas = Budaya::first();
        $perusahaans = Perusahaan::first();
        $organisasis = Organisasi::first();
        $prosedurs = Prosedur::first();
        $newss = News::first();
        $clients = Client::all();
        $teams = Team::all();
        $contacts = Contact::first();
        $services = Service::all();
        $tabels = Tabel::all();
        $galeris = Galeri::all();

        return view('home.agenda', compact(
            'abouts',
            'agendas',
            'visis',
            'budayas',
            'perusahaans',
            'organisasis',
            'prosedurs',
            'newss',
            'clients',
            'teams',
            'contacts',
            'services',
            'tabels',
            'galeris',
        ));
    }

    public function tabel()
    {
        $abouts = About::first();
        $agendas = Agenda::first();
        $visis = Visi::first();
        $budayas = Budaya::first();
        $perusahaans = Perusahaan::first();
        $organisasis = Organisasi::first();
        $prosedurs = Prosedur::first();
        $newss = News::first();
        $clients = Client::all();
        $teams = Team::all();
        $contacts = Contact::first();
        $services = Service::all();
        $tabels = Tabel::all();
        $galeris = Galeri::all();

        return view('home.tabel', compact(
            'abouts',
            'agendas',
            'visis',
            'budayas',
            'perusahaans',
            'organisasis',
            'prosedurs',
            'newss',
            'clients',
            'teams',
            'contacts',
            'services',
            'tabels',
            'galeris',
        ));
    }

    public function galeri()
    {
        $abouts = About::first();
        $agendas = Agenda::first();
        $visis = Visi::first();
        $budayas = Budaya::first();
        $perusahaans = Perusahaan::first();
        $organisasis = Organisasi::first();
        $prosedurs = Prosedur::first();
        $newss = News::first();
        $clients = Client::all();
        $teams = Team::all();
        $contacts = Contact::first();
        $services = Service::all();
        $tabels = Tabel::all();
        $galeris = Galeri::all();

        return view('home.galeri', compact(
            'abouts',
            'agendas',
            'visis',
            'budayas',
            'perusahaans',
            'organisasis',
            'prosedurs',
            'newss',
            'clients',
            'teams',
            'contacts',
            'services',
            'tabels',
            'galeris',
        ));
    }

    public function budaya()
    {
        $abouts = About::first();
        $visis = Visi::first();
        $budayas = Budaya::first();
        $clients = Client::all();
        $teams = Team::all();
        $contacts = Contact::first();
        $services = Service::all();
        $tabels = Tabel::all();
        $galeris = Galeri::all();

        return view('home.budaya', compact(
            'abouts',
            'visis',
            'budayas',
            'clients',
            'teams',
            'contacts',
            'services',
            'tabels',
            'galeris',
        ));
    }

    public function perusahaan()
    {
        $abouts = About::first();
        $visis = Visi::first();
        $budayas = Budaya::first();
        $perusahaans = Perusahaan::first();
        $clients = Client::all();
        $teams = Team::all();
        $contacts = Contact::first();
        $services = Service::all();
        $tabels = Tabel::all();
        $galeris = Galeri::all();

        return view('home.perusahaan', compact(
            'abouts',
            'visis',
            'budayas',
            'perusahaans',
            'clients',
            'teams',
            'contacts',
            'services',
            'tabels',
            'galeris',
        ));
    }

    public function team()
    {
        $teams = Team::all();
        $contacts = Contact::first();
        $services = Service::all();

        return view('home.team', compact(
            'teams',
            'contacts',
            'services',
        ));
    }

    public function contact()
    {
        $contacts = Contact::first();
        $services = Service::all();

        return view('home.contact', compact(
            'contacts',
            'services',
        ));
    }

    public function services()
    {
        $services = Service::all();
        $contacts = Contact::first();

        return view('home.services', compact(
            'services',
            'contacts',
        ));
    }

    public function data_asesi()
    {
        $abouts = \App\Models\About::first();
        $contacts = \App\Models\Contact::first();
        $services = \App\Models\Service::all(); 
        $dataAsesis = \App\Models\DataAsesi::all();

        return view('home.data_asesi', compact('abouts', 'contacts', 'services', 'dataAsesis'));
    }

}
