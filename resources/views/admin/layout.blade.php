<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>@yield('title', 'Admin') · Kholik Rent Car</title>@vite(['resources/css/app.css','resources/js/app.js'])
<style>
.admin-shell{min-height:100vh;background:#f4f6fa}.admin-top{background:#111827;color:#fff}.admin-top a{color:#fff;text-decoration:none}.admin-brand{font-weight:800;letter-spacing:.03em}.admin-side{background:#fff;border-right:1px solid #e5e7eb;min-height:calc(100vh - 62px)}.admin-side a{display:block;padding:.7rem 1rem;color:#334155;text-decoration:none;border-radius:.55rem}.admin-side a:hover,.admin-side a.active{background:#fff1f2;color:#be123c;font-weight:700}.admin-content{padding:1.5rem}.admin-card{border:0;border-radius:1rem;box-shadow:0 4px 18px #0f172a0a}.admin-table img{width:70px;height:48px;object-fit:cover;border-radius:.5rem}.admin-thumb{width:160px;height:110px;object-fit:cover;border-radius:.75rem}.admin-main{max-width:1500px;margin:auto}.stat-card{border-left:4px solid #e50919}
</style></head><body class="admin-shell">
<header class="admin-top"><div class="container-fluid admin-main d-flex align-items-center justify-content-between py-3"><a class="admin-brand" href="{{ route('admin.dashboard') }}">KHOLIK RENT CAR <span class="text-white-50 fw-normal">/ ADMIN</span></a><div class="d-flex align-items-center gap-3"><span class="small">{{ $currentAdmin->name ?? '' }}</span><form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="btn btn-sm btn-outline-light">Logout</button></form></div></div></header>
<div class="container-fluid admin-main"><div class="row"><aside class="col-md-3 col-lg-2 admin-side py-4"><nav class="d-grid gap-1">
<a class="{{ request()->routeIs('admin.dashboard')?'active':'' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
<a class="{{ request()->routeIs('admin.armada.*')?'active':'' }}" href="{{ route('admin.armada.index') }}">Data Armada</a>
<a class="{{ request()->routeIs('admin.artikel.*')?'active':'' }}" href="{{ route('admin.artikel.index') }}">Artikel / Berita</a>
<a class="{{ request()->routeIs('admin.profil.*')?'active':'' }}" href="{{ route('admin.profil.index') }}">Profil Perusahaan</a>
<a class="{{ request()->routeIs('admin.galeri.*')?'active':'' }}" href="{{ route('admin.galeri.index') }}">Galeri</a>
<a href="{{ route('admin.laporan.armada') }}">Cetak Laporan PDF</a>
<a href="{{ route('home') }}" target="_blank">Lihat Website ↗</a>
</nav></aside><main class="col-md-9 col-lg-10 admin-content">
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
@if($errors->any())<div class="alert alert-danger"><strong>Periksa kembali input:</strong><ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')
</main></div></div></body></html>
