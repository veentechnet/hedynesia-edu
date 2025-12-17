<?php

namespace App\Exports\Excel;

use App\Models\Exam;
use Maatwebsite\Excel\Concerns\FromCollection;

class ExamGroupExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Exam::where('school_id', schoolID())->get();
    }
}
