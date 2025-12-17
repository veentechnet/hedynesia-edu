<?php

namespace App\Exports\Excel;

use App\Models\Teacher;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class TeacherExcel implements FromView
{
    public function view(): View
    {
        return view('exports.teacher', [
            'items' => Teacher::where('school_id', schoolID())->get(['nip', 'name'])
        ]);
    }
}