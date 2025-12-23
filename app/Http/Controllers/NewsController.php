<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::orderBy('created_at', 'desc')->get();
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'category' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'attachment' => 'nullable|mimes:pdf,doc,docx,xls,xlsx,zip|max:10240', // Maks 10MB
        ]);

        // 1. Upload Gambar Berita
        $imagePath = $request->file('image')->store('news_images', 'public');

        // 2. Upload Lampiran (Jika ada)
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('news_attachments', 'public');
        }

        $slug = Str::slug($request->input('title'));

        // 3. Simpan Berita
        News::create([
            'title' => $request->input('title'),
            'slug' => $slug,
            'content' => $request->input('content'),
            'category' => $request->input('category'),
            'image_path' => $imagePath,
            'attachment_path' => $attachmentPath, // Simpan path file
        ]);

        // FITUR OTOMATIS KE GALERI
        $galleryFilename = 'copy_' . basename($imagePath);
        $galleryPath = 'galleries/' . $galleryFilename;
        Storage::disk('public')->copy($imagePath, $galleryPath);

        Gallery::create([
            'title' => $request->input('title'),
            'description' => 'Dokumentasi dari Berita: ' . $request->input('title'),
            'image_path' => $galleryPath,
        ]);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diterbitkan!');
    }

    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'category' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'attachment' => 'nullable|mimes:pdf,doc,docx,xls,xlsx,zip|max:10240',
        ]);

        $dataToUpdate = [
            'title' => $request->input('title'),
            'slug' => Str::slug($request->input('title')),
            'content' => $request->input('content'),
            'category' => $request->input('category'),
        ];

        // Update Gambar
        if ($request->hasFile('image')) {
            if ($news->image_path) {
                Storage::disk('public')->delete($news->image_path);
            }
            $dataToUpdate['image_path'] = $request->file('image')->store('news_images', 'public');
        }

        // Update Lampiran
        if ($request->hasFile('attachment')) {
            // Hapus lampiran lama jika ada
            if ($news->attachment_path) {
                Storage::disk('public')->delete($news->attachment_path);
            }
            $dataToUpdate['attachment_path'] = $request->file('attachment')->store('news_attachments', 'public');
        }

        $news->update($dataToUpdate);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui!');
    }

    public function destroy(News $news)
    {
        // Hapus Gambar
        if ($news->image_path) {
            Storage::disk('public')->delete($news->image_path);
        }
        
        // Hapus Lampiran
        if ($news->attachment_path) {
            Storage::disk('public')->delete($news->attachment_path);
        }

        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus.');
    }
}