<?php

namespace App\Exports\Excel;

use App\Models\QuestionGroup;
use Maatwebsite\Excel\Concerns\FromCollection;

class QuestionGroupExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return QuestionGroup::where('school_id', schoolID())->get();
    }
}
