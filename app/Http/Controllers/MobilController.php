<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\View\View;

class MobilController extends Controller
{
    public function index(): View
    {
        $mobils = Mobil::query()->orderBy('nama_mobil')->paginate(6)->withQueryString();

        return view('mobil.index', compact('mobils'));
    }

    public function show(Mobil $mobil): View
    {
        return view('mobil.show', compact('mobil'));
    }
}
