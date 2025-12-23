<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str; // Impor untuk membuat slug
use Illuminate\Support\Facades\Storage;

class PageController extends Controller
{
    /**
     * Menampilkan daftar semua halaman.
     */
    public function index()
    {
        $pages = Page::all();
        return view('admin.pages.index', compact('pages'));
    }

    /**
     * Menampilkan form untuk membuat halaman baru.
     */
    public function create()
    {
        return view('admin.pages.create');
    }

    /**
     * Menyimpan halaman baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $slug = Str::slug($request->title);
        
        // Cek jika slug sudah ada, tambahkan angka di belakangnya
        $originalSlug = $slug;
        $count = 1;
        while (Page::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        $heroPath = null;
        if ($request->hasFile('hero_image')) {
            $heroPath = $request->file('hero_image')->store('hero_images', 'public');
        }

        Page::create([
            'title' => $request->title,
            'slug' => $slug,
            'content' => $request->content,
            'hero_image' => $heroPath,
        ]);

        return redirect()->route('admin.pages.index')->with('success', 'Halaman baru berhasil ditambahkan!');
    }

    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $dataToUpdate = [
            'title' => $request->input('title'),
            'content' => $request->input('content'),
        ];

        // Jika judul berubah, slug bisa diupdate (opsional), 
        // tapi biasanya slug tetap agar link tidak mati.
        // Jika ingin slug berubah: $dataToUpdate['slug'] = Str::slug($request->title);

        if ($request->hasFile('hero_image')) {
            if ($page->hero_image) {
                Storage::disk('public')->delete($page->hero_image);
            }
            $dataToUpdate['hero_image'] = $request->file('hero_image')->store('hero_images', 'public');
        }

        $page->update($dataToUpdate);

        return redirect()->route('admin.pages.index')->with('success', 'Halaman berhasil diperbarui.');
    }

    /**
     * Menghapus halaman.
     */
    public function destroy(Page $page)
    {
        // Proteksi: Jangan hapus halaman utama/beranda
        if ($page->slug === 'beranda') {
            return redirect()->route('admin.pages.index')->with('error', 'Halaman Beranda tidak boleh dihapus.');
        }

        // Hapus gambar jika ada
        if ($page->hero_image) {
            Storage::disk('public')->delete($page->hero_image);
        }

        $page->delete();

        return redirect()->route('admin.pages.index')->with('success', 'Halaman berhasil dihapus.');
    }
}