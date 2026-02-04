<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\Document;
use App\Models\Agenda;
use App\Models\Commissioner;
use App\Models\News;
use App\Models\Gallery;
use App\Models\Category;


class HalamanController extends Controller
{
    // --- METHOD PENDUKUNG ---
    private function showPage(string $slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();
        return view('frontend.page', compact('page'));
    }

    private function showDocumentList(string $category, string $title)
    {
        $documents = Document::where('category', $category)->orderBy('created_at', 'desc')->get();
        return view('frontend.document_list', ['documents' => $documents, 'page_title' => $title]);
    }

    // --- METHOD UTAMA ---

    public function beranda()
    {
        $heroPage = Page::where('slug', 'beranda')->first();
        $latestAgendas = Agenda::orderBy('start_time', 'desc')->take(3)->get();
        $latestDocuments = Document::orderBy('created_at', 'desc')->take(3)->get();

        $allNews = News::with('category')
        ->latest()
        ->take(6)
        ->get();

        $kegiatanNews = News::with('category')
            ->whereHas('category', function ($q) {
                $q->where('slug', 'berita-kegiatan');
            })
            ->latest()
            ->take(6)
            ->get();

        $sidangNews = News::with('category')
            ->whereHas('category', function ($q) {
                $q->where('slug', 'berita-sidang');
            })
            ->latest()
            ->take(6)
            ->get();

        return view('frontend.beranda', [
            'heroPage' => $heroPage,
            'latestAgendas' => $latestAgendas,
            'latestDocuments' => $latestDocuments,
            'allNews' => $allNews,
            'kegiatanNews' => $kegiatanNews,
            'sidangNews' => $sidangNews,
            'page_title' => 'Beranda',
        ]);
    }

    public function beritaIndex(Request $request)
    {
        $categories = Category::orderBy('name')->get(); // ⬅️ WAJIB

        $query = News::with('category')->latest();

        if ($request->filled('kategori')) {
            $query->where('category_id', $request->kategori);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('created_at', $request->tahun);
        }

        if ($request->filled('search')) {
            $query->where('title', 'LIKE', '%' . $request->search . '%');
        }

        $allNews = $query->paginate(9);

        return view('frontend.news_index', [
            'allNews' => $allNews,
            'categories' => $categories, // ⬅️ INI KUNCI
            'page_title' => 'Berita & Kegiatan'
        ]);
    }



    // Tambahkan di dalam HalamanController
    public function renderDinamis($slug)
    {
        // Menggunakan method private showPage yang sudah kamu punya di Controller tersebut
        return $this->showPage($slug);
    }
    
    public function detailBerita($slug)
    {
        $news = News::where('slug', $slug)->firstOrFail();
        return view('frontend.news_detail', ['news' => $news, 'page_title' => $news->title]);
    }

    public function pencarian(Request $request)
    {
        $keyword = $request->input('q');
        if (!$keyword) return redirect()->route('beranda');

        $newsResults = News::where('title', 'LIKE', "%{$keyword}%")->orWhere('content', 'LIKE', "%{$keyword}%")->latest()->get();
        $docResults = Document::where('title', 'LIKE', "%{$keyword}%")->latest()->get();
        $pageResults = Page::where('title', 'LIKE', "%{$keyword}%")->orWhere('content', 'LIKE', "%{$keyword}%")->get();

        return view('frontend.search_results', [
            'keyword' => $keyword,
            'newsResults' => $newsResults,
            'docResults' => $docResults,
            'pageResults' => $pageResults,
            'page_title' => 'Hasil Pencarian: ' . $keyword
        ]);
    }

    public function galeri()
    {
        $galleries = Gallery::latest()->get();
        return view('frontend.galeri_list', ['galleries' => $galleries, 'page_title' => 'Galeri Kegiatan']);
    }

    // === PROFIL ===

    public function tentang() { return $this->showPage('tentang'); }
    public function visiMisi() { return $this->showPage('visi-misi'); }
    public function strukturSekretariat() { return $this->showPage('struktur-sekretariat'); }
    public function tugasFungsi() { return $this->showPage('tugas-fungsi'); }
    public function daftarPejabat() { return $this->showPage('daftar-pejabat'); }

    // PERBAIKAN: Profil Komisioner (Hanya ambil dari Kelola Komisioner)
    public function profilKomisioner()
    {
        // Kita tidak lagi mengambil 'Page', langsung ambil data orangnya saja
        $commissioners = Commissioner::orderBy('order', 'asc')->get();

        return view('frontend.commissioner_list', [
            'commissioners' => $commissioners,
            'page_title' => 'Profil Komisioner', // Judul langsung di sini
        ]);
    }

    public function strukturKomisioner()
    {
        // Struktur Komisioner tetap mengambil dari Page (karena biasanya berisi gambar bagan)
        return $this->showPage('struktur-komisioner');
    }

    // === AGENDA ===
    public function agendaKomisioner(Request $request)
    {
        $agendas = Agenda::where('category', 'Agenda Komisioner')
            ->when($request->tanggal, fn ($q) =>
                $q->whereDate('start_time', $request->tanggal)
            )
            ->when($request->bulan, fn ($q) =>
                $q->whereMonth('start_time', $request->bulan)
            )
            ->orderBy('start_time', 'desc')
            ->paginate(5)
            ->withQueryString(); // ← PENTING

        return view('frontend.agenda_komisioner', [
            'page_title' => 'Agenda Komisioner',
            'agendas' => $agendas
        ]);
    }


    public function jadwalSidang(Request $request)
    {
        $agendas = Agenda::where('category', 'Jadwal Sidang')
            ->when($request->tanggal, fn ($q) =>
                $q->whereDate('start_time', $request->tanggal)
            )
            ->when($request->bulan, fn ($q) =>
                $q->whereMonth('start_time', $request->bulan)
            )
            ->orderBy('start_time', 'desc')
            ->paginate(5)
            ->withQueryString();

        return view('frontend.jadwal_sidang', [
            'page_title' => 'Jadwal Sidang',
            'agendas' => $agendas
        ]);
    }



    // === LAPORAN & REGULASI & INFO PUBLIK ===
    public function laporanKinerja() { return $this->showDocumentList('laporan-kinerja', 'Laporan Perkembangan Kinerja'); }
    public function laporanEvaluasiKIP() { return $this->showDocumentList('laporan-evaluasi-kip', 'Laporan Hasil Evaluasi KIP'); }
    public function laporanKIP() { return $this->showDocumentList('laporan-kip', 'Laporan KIP'); }
    public function undangUndang() { return $this->showDocumentList('undang-undang', 'Undang-Undang'); }
    public function peraturanPemerintahan() { return $this->showDocumentList('peraturan-pemerintah', 'Peraturan Pemerintah'); }
    public function peraturanDaerah() { return $this->showDocumentList('peraturan-daerah', 'Peraturan Daerah'); }
    public function peraturanPresiden() { return $this->showDocumentList('peraturan-presiden', 'Peraturan Presiden'); }
    public function peraturanMA() { return $this->showDocumentList('peraturan-mahkamah-agung', 'Peraturan Mahkamah Agung'); }
    public function peraturanMenteri() { return $this->showDocumentList('peraturan-menteri', 'Peraturan Menteri'); }
    public function pengaturanKI() { return $this->showDocumentList('pengaturan-komisi-informasi', 'Pengaturan Komisi Informasi'); }
    public function suratKeputusan() { return $this->showDocumentList('surat-keputusan', 'Surat Keputusan'); }
    public function suratEdaran() { return $this->showDocumentList('surat-edaran', 'Surat Edaran'); }
    public function mou() { return $this->showDocumentList('mou', 'MOU'); }
    public function putusan() { return $this->showDocumentList('putusan', 'Putusan'); }
    public function informasiBerkala() { return $this->showDocumentList('informasi-berkala', 'Informasi Berkala'); }
    public function informasiSetiapSaat() { return $this->showDocumentList('informasi-setiap-saat', 'Informasi Setiap Saat'); }
    public function informasiSertaMerta() { return $this->showDocumentList('informasi-serta-merta', 'Informasi Serta Merta'); }
    public function dipa() { return $this->showDocumentList('dipa', 'DIPA'); }
    public function formPermohonanPsi() { return $this->showDocumentList('form-permohonan-psi', 'Form Permohonan PSI'); }
}
