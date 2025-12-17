<?php

namespace App\Http\Middleware;

use Closure;
use Auth;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use RealRashid\SweetAlert\Facades\Alert;

class MustVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (isAdmin()) {
            if (!is_null(Auth::guard('school')->user()->email_verified_at) && is_null(Auth::guard('school')->user()->token_email)) {
                return $next($request);
            } else {
                Alert::toast('Silahkan verifikasi akun terlebih dahulu!', 'error');
                return redirect()->to('/must_verified');
            }
        }
        return $next($request);

    }
}