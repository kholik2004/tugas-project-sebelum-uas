<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mobil;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FleetController extends Controller
{
    use MediaUpload;

    public function index(): View
    {
        $mobils = Mobil::query()->orderByDesc('created_at')->paginate(10);
        return view('admin.fleet.index', compact('mobils'));
    }

    public function create(): View
    {
        return view('admin.fleet.form', ['mobil' => new Mobil(), 'editing' => false]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_mobil' => ['required', 'string', 'max:255'], 'merk' => ['required', 'string', 'max:100'],
            'tahun' => ['required', 'integer', 'between:1990,2100'], 'transmisi' => ['required', 'in:Manual,Automatic'],
            'harga_per_hari' => ['required', 'numeric', 'min:0', 'max:999999999'], 'status' => ['required', 'in:Tersedia,Disewa'],
            'gambar' => ['required_without:foto', 'nullable', 'string', 'max:255'], 'foto' => ['required_without:gambar', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'deskripsi' => ['required', 'string', 'max:3000'],
        ]);
        if ($request->hasFile('foto')) { $data['gambar'] = $this->saveImage($request->file('foto'), 'armada'); }
        unset($data['foto']);
        Mobil::create($data);
        return redirect()->route('admin.armada.index')->with('success', 'Data armada berhasil ditambahkan.');
    }

    public function edit(Mobil $mobil): View
    {
        return view('admin.fleet.form', ['mobil' => $mobil, 'editing' => true]);
    }

    public function update(Request $request, Mobil $mobil): RedirectResponse
    {
        $data = $request->validate([
            'nama_mobil' => ['required', 'string', 'max:255'], 'merk' => ['required', 'string', 'max:100'],
            'tahun' => ['required', 'integer', 'between:1990,2100'], 'transmisi' => ['required', 'in:Manual,Automatic'],
            'harga_per_hari' => ['required', 'numeric', 'min:0', 'max:999999999'], 'status' => ['required', 'in:Tersedia,Disewa'],
            'gambar' => ['required', 'string', 'max:255'], 'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'deskripsi' => ['required', 'string', 'max:3000'],
        ]);
        if ($request->hasFile('foto')) {
            $this->deleteImage($mobil->gambar);
            $data['gambar'] = $this->saveImage($request->file('foto'), 'armada');
        }
        unset($data['foto']);
        $mobil->update($data);
        return redirect()->route('admin.armada.index')->with('success', 'Data armada berhasil diperbarui.');
    }

    public function destroy(Mobil $mobil): RedirectResponse
    {
        $this->deleteImage($mobil->gambar);
        $mobil->delete();
        return back()->with('success', 'Data armada berhasil dihapus.');
    }
}
