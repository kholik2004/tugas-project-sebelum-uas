<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = User::find($request->session()->get('admin_user_id'));

        if (! $admin) {
            $request->session()->forget('admin_user_id');
            return redirect()->route('admin.login')->with('error', 'Silakan login terlebih dahulu.');
        }

        view()->share('currentAdmin', $admin);
        return $next($request);
    }
}
