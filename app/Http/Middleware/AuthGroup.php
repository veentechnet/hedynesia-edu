<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AuthGroup
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $schoolGuard = Auth::guard('school');
        $teacherGuard = Auth::guard('teacher');
        $studentGuard = Auth::guard('student');

        if (in_array(true, [$schoolGuard->check(), $teacherGuard->check(), $studentGuard->check()])) {
            return $next($request);
        }
        return redirect('/');
    }
}