<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Mobil;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'mobilCount' => Mobil::count(),
            'articleCount' => Article::count(),
            'galleryCount' => Gallery::count(),
            'profileCount' => CompanyProfile::count(),
            'recentMobils' => Mobil::latest()->take(5)->get(),
        ]);
    }
}
