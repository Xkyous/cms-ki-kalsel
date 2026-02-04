<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class AgendaController extends Controller
{
    /**
     * ===============================
     * HALAMAN INDEX (ADMIN)
     * ===============================
     */
    public function index(Request $request)
    {
        $query = Agenda::query();
        
        // ================= CARI JUDUL =================
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('start_time', $request->tanggal);
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('start_time', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('start_time', $request->tahun);
        }

        // DATA
        $agendaKomisioner = (clone $query)
            ->where('category', 'Agenda Komisioner')
            ->orderBy('start_time', 'desc')
            ->get();

        $jadwalSidang = (clone $query)
            ->where('category', 'Jadwal Sidang')
            ->orderBy('start_time', 'desc')
            ->get();

        // STATISTIK
        $totalAgenda = (clone $query)->count();

        $totalAgendaKomisioner = (clone $query)
            ->where('category', 'Agenda Komisioner')
            ->count();

        $totalJadwalSidang = (clone $query)
            ->where('category', 'Jadwal Sidang')
            ->count();

        $agendaHariIni = Agenda::whereDate('start_time', now()->toDateString())->count();

        return view('admin.agendas.index', compact(
            'agendaKomisioner',
            'jadwalSidang',
            'totalAgenda',
            'totalAgendaKomisioner',
            'totalJadwalSidang',
            'agendaHariIni'
        ));
    }

    /**
     * ===============================
     * FORM TAMBAH
     * ===============================
     */
    public function create()
    {
        return view('admin.agendas.create');
    }

    /**
     * ===============================
     * SIMPAN DATA
     * ===============================
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'category'    => 'required|string',
            'location'    => 'required|string|max:255',
            'start_time'  => 'required|date',
            'end_time'    => 'nullable|date|after_or_equal:start_time',
            'description' => 'nullable|string',
            'file'        => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $data = $request->only([
            'title',
            'category',
            'location',
            'start_time',
            'end_time',
            'description',
        ]);

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('agendas', 'public');
        }

        Agenda::create($data);

        return redirect()
            ->route('admin.agendas.index')
            ->with('success', 'Agenda berhasil ditambahkan.');
    }

    /**
     * ===============================
     * FORM EDIT
     * ===============================
     */
    public function edit(Agenda $agenda)
    {
        return view('admin.agendas.edit', compact('agenda'));
    }

    /**
     * ===============================
     * UPDATE DATA
     * ===============================
     */
    public function update(Request $request, Agenda $agenda)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'category'    => 'required|string',
            'location'    => 'required|string|max:255',
            'start_time'  => 'required|date',
            'end_time'    => 'nullable|date|after_or_equal:start_time',
            'description' => 'nullable|string',
            'file'        => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $data = $request->only([
            'title',
            'category',
            'location',
            'start_time',
            'end_time',
            'description',
        ]);

        if ($request->hasFile('file')) {
            if ($agenda->file_path) {
                Storage::disk('public')->delete($agenda->file_path);
            }

            $data['file_path'] = $request->file('file')->store('agendas', 'public');
        }

        $agenda->update($data);

        return redirect()
            ->route('admin.agendas.index')
            ->with('success', 'Agenda berhasil diperbarui.');
    }

    /**
     * ===============================
     * HAPUS DATA
     * ===============================
     */
    public function destroy(Agenda $agenda)
    {
        if ($agenda->file_path) {
            Storage::disk('public')->delete($agenda->file_path);
        }

        $agenda->delete();

        return redirect()
            ->route('admin.agendas.index')
            ->with('success', 'Agenda berhasil dihapus.');
    }

    /**
     * ===============================
     * EXPORT PDF (PREVIEW / DOWNLOAD)
     * ===============================
     */
    public function exportPdf(Request $request)
    {
        $query = Agenda::query();

        // ================= CARI JUDUL =================
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('start_time', $request->tanggal);
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('start_time', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('start_time', $request->tahun);
        }

        $agendaKomisioner = (clone $query)
            ->where('category', 'Agenda Komisioner')
            ->orderBy('start_time', 'asc')
            ->get();

        $jadwalSidang = (clone $query)
            ->where('category', 'Jadwal Sidang')
            ->orderBy('start_time', 'asc')
            ->get();

        // INFO FILTER UNTUK HEADER PDF
        $filterInfo = [
            'tanggal' => $request->tanggal,
            'bulan'   => $request->bulan,
            'tahun'   => $request->tahun,
            'cetak'   => now()->translatedFormat('d F Y'),
        ];

        $pdf = Pdf::loadView(
            'admin.agendas.export_pdf',
            compact('agendaKomisioner', 'jadwalSidang', 'filterInfo')
        )->setPaper('A4', 'landscape');

        // 👉 JIKA DOWNLOAD
        if ($request->has('download')) {
            return $pdf->download('laporan-agenda.pdf');
        }

        // 👉 DEFAULT: PREVIEW
        return $pdf->stream('laporan-agenda.pdf');
    }
}
