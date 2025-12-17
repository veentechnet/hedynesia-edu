<?php

namespace App\Exports\Excel;

use App\Models\ExamTest;
use Maatwebsite\Excel\Concerns\FromCollection;

class ExamExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return ExamTest::where('school_id', schoolID())->get();
    }
}
