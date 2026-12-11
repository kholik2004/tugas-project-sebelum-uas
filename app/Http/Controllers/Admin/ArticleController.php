<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    use MediaUpload;

    public function index(): View
    {
        $articles = Article::latest()->paginate(10);
        return view('admin.articles.index', compact('articles'));
    }

    public function create(): View
    {
        return view('admin.articles.form', ['article' => new Article(), 'editing' => false]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'], 'ringkasan' => ['nullable', 'string', 'max:500'],
            'konten' => ['required', 'string'], 'status' => ['required', 'in:draft,terbit'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $data['slug'] = $this->uniqueSlug($data['judul']);
        $data['published_at'] = $data['status'] === 'terbit' ? now() : null;
        if ($request->hasFile('foto')) { $data['gambar'] = $this->saveImage($request->file('foto'), 'artikel'); }
        unset($data['foto']);
        Article::create($data);
        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $artikel): View
    {
        return view('admin.articles.form', ['article' => $artikel, 'editing' => true]);
    }

    public function update(Request $request, Article $artikel): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'], 'ringkasan' => ['nullable', 'string', 'max:500'],
            'konten' => ['required', 'string'], 'status' => ['required', 'in:draft,terbit'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $data['slug'] = $this->uniqueSlug($data['judul'], $artikel->id);
        $data['published_at'] = $data['status'] === 'terbit' ? ($artikel->published_at ?? now()) : null;
        if ($request->hasFile('foto')) {
            $this->deleteImage($artikel->gambar);
            $data['gambar'] = $this->saveImage($request->file('foto'), 'artikel');
        }
        unset($data['foto']);
        $artikel->update($data);
        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $artikel): RedirectResponse
    {
        $this->deleteImage($artikel->gambar);
        $artikel->delete();
        return back()->with('success', 'Artikel berhasil dihapus.');
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'artikel';
        $slug = $base;
        $number = 2;
        while (Article::where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$number++;
        }
        return $slug;
    }
}
