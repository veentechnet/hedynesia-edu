<?php

namespace App\Exports\Excel;

use App\Models\ExamTest;
use App\Models\ExamTestDetail;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ExamDetailExport implements FromView
{
    protected $id;
    protected $exam_id;
    public function __construct($id, $exam_id)
    {
        $this->id = $id;
        $this->exam_id = $exam_id;
    }
    public function view(): View
    {
        date_default_timezone_set('Asia/Jakarta');
        
        return view('exports.exam_detail', [
            'items' => ExamTestDetail::with([
                'student',
                'exam' => function ($query) {
                    $query->with('question_group');
                },
                'exam_test' => function ($query) {
                    $query->with('teacher');
                }
            ])->where('school_id', schoolID())->where('exam_test_id', $this->id)->where(
                    'exam_id',
                    $this->exam_id
                )->lazy(),
            'exam' => ExamTest::with([
                'exam' => function ($query) {
                    $query->with('question_group');
                },
                'teacher',
                'classroom'
            ])->where('school_id', schoolID())->find($this->id),
            'totalPassed' => ExamTestDetail::where('school_id', schoolID())->where('exam_test_id', $this->id)->where('exam_id', $this->exam_id)->where('status', 'passed')->count(),
            'totalFailed' => ExamTestDetail::where('school_id', schoolID())->where('exam_test_id', $this->id)->where('exam_id', $this->exam_id)->where('status', 'failed')->count(),
            'totalNull' => ExamTestDetail::where('school_id', schoolID())->where('exam_test_id', $this->id)->where('exam_id', $this->exam_id)->whereNull('status')->count(),
            'currentTime' => date('Y-m-d H:i:s')
        ]);
    }
}