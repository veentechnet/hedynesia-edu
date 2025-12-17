<?php

namespace App\Exports\Excel;

use App\Models\Student;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class StudentExcel implements FromView
{
    public function view(): View
    {
        return view('exports.student', [
            'items' => Student::where('school_id', schoolID())->get(['nis', 'name'])
        ]);
    }
}