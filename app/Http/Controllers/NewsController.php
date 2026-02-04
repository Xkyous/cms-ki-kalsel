<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Gallery;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::with('category');

        // SEARCH JUDUL
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // FILTER TANGGAL
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // FILTER BULAN
        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }

        // FILTER TAHUN
        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        $news = $query->latest()->paginate(10)->withQueryString();

        return view('admin.news.index', compact('news'));
    }


    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.news.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required',
            'category_id'  => 'required|exists:categories,id',
            'image'        => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'attachment'   => 'nullable|mimes:pdf,doc,docx,xls,xlsx,zip|max:10240',
        ]);

        // Upload gambar berita
        $imagePath = $request->file('image')->store('news_images', 'public');

        // Upload lampiran
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')
                ->store('news_attachments', 'public');
        }

        // Simpan berita
        $news = News::create([
            'title'            => $request->title,
            'slug'             => Str::slug($request->title),
            'content'          => $request->content,
            'category_id'      => $request->category_id,
            'image_path'       => $imagePath,
            'attachment_path'  => $attachmentPath,
        ]);

        // === OTOMATIS MASUK GALERI ===
        $galleryPath = 'galleries/' . basename($imagePath);
        Storage::disk('public')->copy($imagePath, $galleryPath);

        Gallery::create([
            'title'       => $news->title,
            'category_id' => $news->category_id,
            'description' => 'Dokumentasi dari Berita: ' . $news->title,
            'image_path'  => $galleryPath,
        ]);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil diterbitkan!');
    }

    public function edit(News $news)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.news.edit', compact('news', 'categories'));
    }

    public function update(Request $request, News $news)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required',
            'category_id'  => 'required|exists:categories,id',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'attachment'   => 'nullable|mimes:pdf,doc,docx,xls,xlsx,zip|max:10240',
        ]);

        $dataToUpdate = [
            'title'       => $request->title,
            'slug'        => Str::slug($request->title),
            'content'     => $request->content,
            'category_id' => $request->category_id,
        ];

        // Update gambar berita
        if ($request->hasFile('image')) {
            if ($news->image_path) {
                Storage::disk('public')->delete($news->image_path);
            }
            $dataToUpdate['image_path'] =
                $request->file('image')->store('news_images', 'public');
        }

        // Update lampiran
        if ($request->hasFile('attachment')) {
            if ($news->attachment_path) {
                Storage::disk('public')->delete($news->attachment_path);
            }
            $dataToUpdate['attachment_path'] =
                $request->file('attachment')->store('news_attachments', 'public');
        }

        $news->update($dataToUpdate);

        // 🔥 Sinkron kategori galeri
        Gallery::where('title', $news->title)
            ->update([
                'category_id' => $request->category_id
            ]);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil diperbarui!');
    }

    public function destroy(News $news)
    {
        if ($news->image_path) {
            Storage::disk('public')->delete($news->image_path);
        }

        if ($news->attachment_path) {
            Storage::disk('public')->delete($news->attachment_path);
        }

        // Hapus galeri terkait
        Gallery::where('title', $news->title)->delete();

        $news->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    public function exportPdf(Request $request)
    {
        $query = News::with('category');

        // SEARCH JUDUL
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // FILTER TANGGAL
        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        }

        // FILTER BULAN
        if ($request->filled('bulan')) {
            $query->whereMonth('created_at', $request->bulan);
        }

        // FILTER TAHUN
        if ($request->filled('tahun')) {
            $query->whereYear('created_at', $request->tahun);
        }

        $news = $query->orderBy('created_at', 'desc')->get();

        // ⬇️ INI YANG KURANG
        $filterInfo = [
            'tanggal' => $request->tanggal,
            'bulan'   => $request->bulan,
            'tahun'   => $request->tahun,
            'cetak'   => now()->translatedFormat('d F Y'),
        ];

        $pdf = Pdf::loadView(
            'admin.news.export_pdf',
            compact('news', 'filterInfo')
        )->setPaper('A4', 'landscape');

        // ⬇️ DOWNLOAD
        if ($request->has('download')) {
            return $pdf->download('laporan-berita.pdf');
        }

        // 👁️ PREVIEW (DEFAULT)
        return $pdf->stream('laporan-berita.pdf');
    }


}
