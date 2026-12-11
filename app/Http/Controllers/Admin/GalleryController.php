<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    use MediaUpload;

    public function index(): View
    {
        $items = Gallery::latest()->paginate(12);
        return view('admin.gallery.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.gallery.form', ['item' => new Gallery(), 'editing' => false]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'], 'keterangan' => ['nullable', 'string', 'max:1000'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $data['gambar'] = $this->saveImage($request->file('foto'), 'galeri');
        unset($data['foto']);
        Gallery::create($data);
        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $galeri): View
    {
        return view('admin.gallery.form', ['item' => $galeri, 'editing' => true]);
    }

    public function update(Request $request, Gallery $galeri): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'], 'keterangan' => ['nullable', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        if ($request->hasFile('foto')) {
            $this->deleteImage($galeri->gambar);
            $data['gambar'] = $this->saveImage($request->file('foto'), 'galeri');
        }
        unset($data['foto']);
        $galeri->update($data);
        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $galeri): RedirectResponse
    {
        $this->deleteImage($galeri->gambar);
        $galeri->delete();
        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }
}
