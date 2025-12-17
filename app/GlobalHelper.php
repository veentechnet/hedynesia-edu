<?php

use Illuminate\Support\Facades\Auth;

function schoolID()
{
    if (Auth::guard('school')->check()) {
        return Auth::guard('school')->id();
    }
    if (Auth::guard('teacher')->check()) {
        return Auth::guard('teacher')->user()->school_id;
    }
    if (Auth::guard('student')->check()) {
        return Auth::guard('student')->user()->school_id;
    }
}

function isAdmin()
{
    if (Auth::guard('school')->check()) {
        return true;
    }
    return false;
}

function isTeacher()
{
    if (Auth::guard('teacher')->check()) {
        return true;
    }
    return false;
}

function isStudent()
{
    if (Auth::guard('student')->check()) {
        return true;
    }
    return false;
}