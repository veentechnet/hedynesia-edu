<?php

namespace App\Exports\Excel;

use App\Models\Study;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class StudyExcel implements FromView
{
    public function view(): View
    {
        return view('exports.study', [
            'items' => Study::where('school_id', schoolID())->get(['name'])
        ]);
    }
}