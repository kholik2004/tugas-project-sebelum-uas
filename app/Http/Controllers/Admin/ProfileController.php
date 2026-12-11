<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    use MediaUpload;

    public function index(): View
    {
        $profiles = CompanyProfile::query()->orderBy('nama_perusahaan')->paginate(10);

        return view('admin.profile.index', compact('profiles'));
    }

    public function create(): View
    {
        return view('admin.profile.edit', ['profile' => new CompanyProfile(), 'editing' => false]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('foto')) {
            $data['logo'] = $this->saveImage($request->file('foto'), 'profil');
        }
        unset($data['foto']);

        CompanyProfile::create($data);

        return redirect()->route('admin.profil.index')->with('success', 'Profil perusahaan berhasil ditambahkan.');
    }

    public function edit(CompanyProfile $profil): View
    {
        return view('admin.profile.edit', ['profile' => $profil, 'editing' => true]);
    }

    public function update(Request $request, CompanyProfile $profil): RedirectResponse
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('foto')) {
            $this->deleteImage($profil->logo);
            $data['logo'] = $this->saveImage($request->file('foto'), 'profil');
        }
        unset($data['foto']);

        $profil->update($data);

        return redirect()->route('admin.profil.index')->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function destroy(CompanyProfile $profil): RedirectResponse
    {
        $this->deleteImage($profil->logo);
        $profil->delete();

        return redirect()->route('admin.profil.index')->with('success', 'Profil perusahaan berhasil dihapus.');
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function rules(): array
    {
        return [
            'nama_perusahaan' => ['required', 'string', 'max:255'],
            'tagline' => ['required', 'string', 'max:255'],
            'tentang' => ['required', 'string', 'max:10000'],
            'alamat' => ['required', 'string', 'max:1000'],
            'telepon' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
