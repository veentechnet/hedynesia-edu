<?php

namespace App\Exports\Excel;

use App\Models\Classroom;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ClassroomExcel implements FromView
{
    public function view(): View
    {
        return view('exports.classroom', [
            'items' => Classroom::where('school_id', schoolID())->get(['name'])
        ]);
    }
}