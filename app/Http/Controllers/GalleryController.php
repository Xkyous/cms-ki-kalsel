<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::with('category')
            ->latest()
            ->paginate(12);

        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        // Ambil MASTER kategori (dipakai juga oleh berita)
        $categories = Category::orderBy('name')->get();

        return view('admin.galleries.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'image'       => 'required|file|mimes:jpeg,png,jpg,gif,webp,mp4,webm,ogg|max:20480',
            'description' => 'nullable|string',
        ]);

        $imagePath = $request->file('image')->store('galleries', 'public');

        Gallery::create([
            'title'       => $request->title,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'image_path'  => $imagePath,
        ]);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Media berhasil ditambahkan ke galeri.');
    }

    public function edit(Gallery $gallery)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.galleries.edit', compact('gallery', 'categories'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'image'       => 'nullable|file|mimes:jpeg,png,jpg,gif,webp,mp4,webm,ogg|max:20480',
            'description' => 'nullable|string',
        ]);

        $data = [
            'title'       => $request->title,
            'category_id' => $request->category_id,
            'description' => $request->description,
        ];

        if ($request->hasFile('image')) {
            if ($gallery->image_path) {
                Storage::disk('public')->delete($gallery->image_path);
            }

            $data['image_path'] = $request->file('image')
                                          ->store('galleries', 'public');
        }

        $gallery->update($data);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        if ($gallery->image_path) {
            Storage::disk('public')->delete($gallery->image_path);
        }

        $gallery->delete();

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Media berhasil dihapus.');
    }
}
