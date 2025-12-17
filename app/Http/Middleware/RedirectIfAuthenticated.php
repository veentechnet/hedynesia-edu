<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string...$guards): Response
    {
        $schoolGuard = Auth::guard('school');
        $teacherGuard = Auth::guard('teacher');
        $studentGuard = Auth::guard('student');

        if (in_array(true, [$schoolGuard->check(), $teacherGuard->check(), $studentGuard->check()])) {
            return redirect('dashboard');
        }

        return $next($request);
    }
}