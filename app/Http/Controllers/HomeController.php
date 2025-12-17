<?php

namespace App\Http\Controllers;

use App\Models\QuestionGroup;
use App\Models\QuestionList;
use App\Models\StudentClassroom;
use App\Models\Study;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\Classroom;
use App\Models\Exam;
use App\Models\ExamDetail;
use App\Models\ExamTest;
use App\Models\ExamTestDetail;
use App\Models\ExamTestAnswer;
use App\Models\QuestionListGroup;
use App\Models\School;

use App\Mail\AccountVerification;

use App\Exports\Excel\TeacherExcel;
use App\Exports\Excel\StudentExcel;
use App\Exports\Excel\ClassroomExcel;
use App\Exports\Excel\StudyExcel;
use App\Exports\Excel\ExamDetailExport;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

use RealRashid\SweetAlert\Facades\Alert;
use Excel;

class HomeController extends Controller
{
    public function index()
    {
        $totalTeacher = Teacher::where('school_id', schoolID())->count();
        $totalStudent = Student::where('school_id', schoolID())->count();
        $totalClassroom = Classroom::where('school_id', schoolID())->count();
        $totalStudy = Study::where('school_id', schoolID())->count();
        $totalQuestionList = QuestionList::where('school_id', schoolID())->count();
        $totalQuestionGroup = QuestionGroup::where('school_id', schoolID())->count();
        $totalExam = Exam::where('school_id', schoolID())->count();
        $totalExamTest = isAdmin() ? ExamTest::where('school_id', schoolID())->count() : ExamTest::where('school_id', schoolID())->where('teacher_id', Auth::guard('teacher')->id())->count();

        return view('home.dashboard', compact('totalTeacher', 'totalStudent', 'totalClassroom', 'totalStudy', 'totalQuestionList', 'totalQuestionGroup', 'totalExam', 'totalExamTest'));
    }

    public function resendEmailVerif()
    {
        $school = School::where('id', schoolID())->whereNull('email_verified_at')->first();

        $school->token_email = Str::random(40);
        $school->save();

        Mail::to($school->email)->send(new AccountVerification($school));

        Alert::toast('Berhasil mengirim permintaan! Silahkan Cek Inbox/Spam/Promotion/Social Email anda', 'success');

        return redirect()->back();
    }

    //Teacher
    public function show_teacher()
    {
        $teachers = Teacher::where('school_id', schoolID())->orderBy('id', 'desc')->lazy();

        return view('home.teacher.list', compact('teachers'));
    }
    public function register_teacher(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:100|regex:/^[a-zA-Z0-9 .-]+$/',
            'nip' => 'required|max:50|unique:teachers|regex:/^[a-zA-Z0-9 .-]+$/',
            'password' => [
                'required',
                'confirmed', Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised()
            ],
        ], [
            'name.required' => 'nama harus diisi.',
            'name.max' => 'nama tidak boleh lebih dari 100 karakter.',
            'name.regex' => 'nama hanya boleh mengandung huruf, angka, spasi, titik, dan tanda hubung.',
            'nip.required' => 'NIP harus diisi.',
            'nip.unique' => 'NIP sudah digunakan.',
            'nip.max' => 'NIP tidak boleh lebih dari 50 karakter.',
            'nip.regex' => 'NIP hanya boleh mengandung huruf, angka, spasi, titik, dan tanda hubung.',
            'password.required' => 'password harus diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'password.min' => 'Password harus terdiri dari minimal 8 karakter.',
            'password.letters' => 'Password harus mengandung setidaknya satu huruf.',
            'password.mixed_case' => 'Password harus mengandung setidaknya satu huruf besar dan satu huruf kecil.',
            'password.numbers' => 'Password harus mengandung setidaknya satu angka.',
            'password.symbols' => 'Password harus mengandung setidaknya satu simbol.',
            'password.uncompromised' => 'Password mudah dibaca oleh orang lain, Gunakan password lain',
        ]);

        if ($validator->fails()) {
            $validator->errors()->add(
                'input_error',
                'Something went wrong!'
            );
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::transaction(function () use ($request) {
            Teacher::create([
                'name' => htmlspecialchars(trim($request->name)),
                'nip' => htmlspecialchars(trim($request->nip)),
                'password' => htmlspecialchars(trim(Hash::make($request->password))),
                'school_id' => schoolID(),
            ]);
        });

        Alert::toast('Tambah Guru Berhasil!', 'success');

        return redirect()->to('/list_teacher');
    }

    public function remove_teacher($teacher_id)
    {
        Teacher::destroy($teacher_id);

        Alert::toast('Hapus Guru Berhasil!', 'success');

        return redirect()->back();
    }

    public function show_teacher_edit($teacher_id)
    {
        $teacher = Teacher::where('school_id', schoolID())->find($teacher_id);

        return view('home.teacher.edit', compact('teacher'));
    }

    public function edit_teacher(Request $request, $teacher_id, $type)
    {
        switch ($type) {
            case 'profile':
                $validator = Validator::make($request->all(), [
                    'name' => 'required|max:100|regex:/^[a-zA-Z0-9 .-]+$/',
                    'nip' => 'required|max:50|regex:/^[a-zA-Z0-9 .-]+$/',
                ], [
                    'name.required' => 'nama harus diisi.',
                    'name.max' => 'nama tidak boleh lebih dari 100 karakter.',
                    'name.regex' => 'nama hanya boleh mengandung huruf, angka, spasi, titik, dan tanda hubung.',
                    'nip.required' => 'NIP harus diisi.',
                    'nip.max' => 'NIP tidak boleh lebih dari 50 karakter.',
                    'nip.regex' => 'NIP hanya boleh mengandung huruf, angka, spasi, titik, dan tanda hubung.',
                ]);

                if ($validator->fails()) {
                    Alert::toast('Ganti Profil Guru Gagal!', 'error');
                    return redirect()->back()->withErrors($validator)->withInput();
                }

                DB::transaction(function () use ($request, $teacher_id) {
                    Teacher::where('school_id', schoolID())->where('id', $teacher_id)->update([
                        'name' => htmlspecialchars(trim($request->name)),
                        'nip' => htmlspecialchars(trim($request->nip)),
                    ]);
                });

                Alert::toast('Ganti Profil Guru Berhasil!', 'success');
                break;
            case 'pwd':
                $validator = Validator::make($request->all(), [
                    'password' => [
                        'required',
                        'confirmed', Password::min(8)
                            ->letters()
                            ->mixedCase()
                            ->numbers()
                            ->symbols()
                            ->uncompromised()
                    ],
                ], [
                    'password.required' => 'password harus diisi.',
                    'password.confirmed' => 'Konfirmasi password tidak sesuai.',
                    'password.min' => 'Password harus terdiri dari minimal 8 karakter.',
                    'password.letters' => 'Password harus mengandung setidaknya satu huruf.',
                    'password.mixed_case' => 'Password harus mengandung setidaknya satu huruf besar dan satu huruf kecil.',
                    'password.numbers' => 'Password harus mengandung setidaknya satu angka.',
                    'password.symbols' => 'Password harus mengandung setidaknya satu simbol.',
                    'password.uncompromised' => 'Password mudah dibaca oleh orang lain, Gunakan password lain',
                ]);

                if ($validator->fails()) {
                    Alert::toast('Ganti Password Guru Gagal!', 'error');
                    return redirect()->back()->withErrors($validator)->withInput();
                }

                // Auth::guard('teacher')->logoutOtherDevices($request->password);

                DB::transaction(function () use ($request, $teacher_id) {
                    Teacher::where('school_id', schoolID())->where('id', $teacher_id)->update([
                        'password' => htmlspecialchars(trim(Hash::make($request->password))),
                    ]);
                });


                Alert::toast('Ganti Password Guru Berhasil!', 'success');
                break;
            default:
                # code...
                break;
        }

        return redirect()->back();
    }

    //Students
    public function show_student()
    {
        $students = Student::where('school_id', schoolID())->orderBy('id', 'desc')->lazy();

        return view('home.student.list', compact('students'));
    }

    public function register_student(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:100|regex:/^[a-zA-Z0-9 .-]+$/',
            'nis' => 'required|max:50|unique:students|regex:/^[a-zA-Z0-9 .-]+$/',
            'password' => [
                'required',
                'confirmed', Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised()
            ],
        ], [
            'name.required' => 'nama harus diisi.',
            'name.max' => 'nama tidak boleh lebih dari 100 karakter.',
            'name.regex' => 'nama hanya boleh mengandung huruf, angka, spasi, titik, dan tanda hubung.',
            'nis.required' => 'NIS harus diisi.',
            'nis.unique' => 'NIS sudah digunakan.',
            'nis.max' => 'NIS tidak boleh lebih dari 50 karakter.',
            'nis.regex' => 'NIS hanya boleh mengandung huruf, angka, spasi, titik, dan tanda hubung.',
            'password.required' => 'password harus diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'password.min' => 'Password harus terdiri dari minimal 8 karakter.',
            'password.letters' => 'Password harus mengandung setidaknya satu huruf.',
            'password.mixed_case' => 'Password harus mengandung setidaknya satu huruf besar dan satu huruf kecil.',
            'password.numbers' => 'Password harus mengandung setidaknya satu angka.',
            'password.symbols' => 'Password harus mengandung setidaknya satu simbol.',
            'password.uncompromised' => 'Password mudah dibaca oleh orang lain, Gunakan password lain',
        ]);

        if ($validator->fails()) {
            $validator->errors()->add(
                'input_error',
                'Something went wrong!'
            );
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::transaction(function () use ($request) {
            Student::create([
                'name' => htmlspecialchars(trim($request->name)),
                'nis' => htmlspecialchars(trim($request->nis)),
                'password' => htmlspecialchars(trim(Hash::make($request->password))),
                'school_id' => schoolID(),
            ]);
        });

        Alert::toast('Tambah Siswa Berhasil!', 'success');

        return redirect()->to('/list_student');
    }

    public function remove_student($student_id)
    {
        Student::destroy($student_id);

        Alert::toast('Hapus Siswa Berhasil!', 'success');

        return redirect()->back();
    }

    public function show_student_edit($student_id)
    {
        $student = Student::where('school_id', schoolID())->find($student_id);

        return view('home.student.edit', compact('student'));
    }

    public function edit_student(Request $request, $student_id, $type)
    {
        switch ($type) {
            case 'profile':
                $validator = Validator::make($request->all(), [
                    'name' => 'required|max:100|regex:/^[a-zA-Z0-9 .-]+$/',
                    'nis' => 'required|max:50|regex:/^[a-zA-Z0-9 .-]+$/',
                ], [
                    'name.required' => 'nama harus diisi.',
                    'name.max' => 'nama tidak boleh lebih dari 100 karakter.',
                    'name.regex' => 'nama hanya boleh mengandung huruf, angka, spasi, titik, dan tanda hubung.',
                    'nis.required' => 'NIP harus diisi.',
                    'nis.max' => 'NIP tidak boleh lebih dari 50 karakter.',
                    'nis.regex' => 'NIP hanya boleh mengandung huruf, angka, spasi, titik, dan tanda hubung.',
                ]);

                if ($validator->fails()) {
                    Alert::toast('Ganti Profil Siswa Gagal!', 'error');
                    return redirect()->back()->withErrors($validator)->withInput();
                }

                DB::transaction(function () use ($request, $student_id) {
                    Student::where('school_id', schoolID())->where('id', $student_id)->update([
                        'name' => htmlspecialchars(trim($request->name)),
                        'nis' => htmlspecialchars(trim($request->nis)),
                    ]);
                });

                Alert::toast('Ganti Profil Siswa Berhasil!', 'success');
                break;
            case 'pwd':
                $validator = Validator::make($request->all(), [
                    'password' => [
                        'required',
                        'confirmed', Password::min(8)
                            ->letters()
                            ->mixedCase()
                            ->numbers()
                            ->symbols()
                            ->uncompromised()
                    ],
                ], [
                    'password.required' => 'password harus diisi.',
                    'password.confirmed' => 'Konfirmasi password tidak sesuai.',
                    'password.min' => 'Password harus terdiri dari minimal 8 karakter.',
                    'password.letters' => 'Password harus mengandung setidaknya satu huruf.',
                    'password.mixed_case' => 'Password harus mengandung setidaknya satu huruf besar dan satu huruf kecil.',
                    'password.numbers' => 'Password harus mengandung setidaknya satu angka.',
                    'password.symbols' => 'Password harus mengandung setidaknya satu simbol.',
                    'password.uncompromised' => 'Password mudah dibaca oleh orang lain, Gunakan password lain',
                ]);

                if ($validator->fails()) {
                    Alert::toast('Ganti Password Siswa Gagal!', 'error');
                    return redirect()->back()->withErrors($validator)->withInput();
                }

                // Auth::guard('student')->logoutOtherDevices($request->password);

                DB::transaction(function () use ($request, $student_id) {
                    Student::where('school_id', schoolID())->where('id', $student_id)->update([
                        'password' => htmlspecialchars(trim(Hash::make($request->password))),
                    ]);
                });


                Alert::toast('Ganti Password Siswa Berhasil!', 'success');
                break;
            default:
                # code...
                break;
        }

        return redirect()->back();
    }

    public function show_student_classroom()
    {
        $classroom = Classroom::where('school_id', schoolID())->lazy();
        $student = Student::where('school_id', schoolID())->lazy();
        $studentClassroom = StudentClassroom::with(['classroom', 'student'])->where('school_id', schoolID())->orderBy('id', 'desc')->lazy();

        return view('home.classroom_student', compact('classroom', 'student', 'studentClassroom'));
    }

    public function add_student_classroom(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'classroom' => 'required',
            'student' => 'required',
        ]);

        if ($validator->fails()) {
            $validator->errors()->add(
                'input_error',
                'Something went wrong!'
            );
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::transaction(function () use ($request) {
            foreach ($request->classroom as $classroom) {
                foreach ($request->student as $student) {
                    if (StudentClassroom::where('student_id', $student)->where('classroom_id', $classroom)->first()) {
                        continue;
                    }
                    StudentClassroom::create([
                        'student_id' => $student,
                        'classroom_id' => $classroom,
                        'school_id' => schoolID(),
                    ]);
                }
            }
        });

        Alert::toast('Tambah Kelas Siswa Berhasil!', 'success');

        return redirect()->back();
    }

    public function remove_student_classroom($sc_id)
    {
        StudentClassroom::destroy($sc_id);

        Alert::toast('Hapus Kelas Siswa Berhasil!', 'success');

        return redirect()->back();
    }

    public function show_study()
    {
        $studies = Study::where('school_id', schoolID())->orderBy('id', 'desc')->lazy();

        return view('home.study', compact('studies'));
    }

    public function add_study(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:100|regex:/^[a-zA-Z0-9 .-]+$/',
        ], [
            'name.required' => 'nama harus diisi.',
            'name.max' => 'nama tidak boleh lebih dari 100 karakter.',
            'name.regex' => 'nama hanya boleh mengandung huruf, angka, spasi, titik, dan tanda hubung.',
        ]);

        if ($validator->fails()) {
            $validator->errors()->add(
                'input_error',
                'Something went wrong!'
            );
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::transaction(function () use ($request) {
            Study::create([
                'name' => htmlspecialchars(trim($request->name)),
                'school_id' => schoolID(),
            ]);
        });

        Alert::toast('Tambah Mata Pelajaran Berhasil!', 'success');

        return redirect()->back();
    }

    public function remove_study($study_id)
    {
        Study::destroy($study_id);

        Alert::toast('Hapus Mata Pelajaran Berhasil!', 'success');

        return redirect()->back();
    }

    public function edit_study(Request $request, $study_id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:100|regex:/^[a-zA-Z0-9 .-]+$/',
        ], [
            'name.required' => 'nama harus diisi.',
            'name.max' => 'nama tidak boleh lebih dari 100 karakter.',
            'name.regex' => 'nama hanya boleh mengandung huruf, angka, spasi, titik, dan tanda hubung.',
        ]);

        if ($validator->fails()) {
            Alert::toast('Edit Mata Pelajaran Gagal!', 'error');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::transaction(function () use ($request, $study_id) {
            Study::where('school_id', schoolID())->where('id', $study_id)->update([
                'name' => htmlspecialchars(trim($request->name)),
            ]);
        });

        Alert::toast('Edit Mata Pelajaran Berhasil!', 'success');

        return redirect()->back();
    }

    public function show_classroom()
    {
        $classrooms = Classroom::where('school_id', schoolID())->orderBy('id', 'desc')->lazy();

        return view('home.classroom', compact('classrooms'));
    }

    public function add_classroom(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:100|regex:/^[a-zA-Z0-9 .-]+$/',
        ], [
            'name.required' => 'nama harus diisi.',
            'name.max' => 'nama tidak boleh lebih dari 100 karakter.',
            'name.regex' => 'nama hanya boleh mengandung huruf, angka, spasi, titik, dan tanda hubung.',
        ]);

        if ($validator->fails()) {
            $validator->errors()->add(
                'input_error',
                'Something went wrong!'
            );
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::transaction(function () use ($request) {
            Classroom::create([
                'name' => htmlspecialchars(trim($request->name)),
                'school_id' => schoolID(),
            ]);
        });

        Alert::toast('Tambah Ruang Kelas Berhasil!', 'success');

        return redirect()->back();
    }

    public function remove_classroom($classroom_id)
    {
        Classroom::destroy($classroom_id);

        Alert::toast('Hapus Ruang Kelas Berhasil!', 'success');

        return redirect()->back();
    }

    public function edit_classroom(Request $request, $classroom_id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:100|regex:/^[a-zA-Z0-9 .-]+$/',
        ], [
            'name.required' => 'nama harus diisi.',
            'name.max' => 'nama tidak boleh lebih dari 100 karakter.',
            'name.regex' => 'nama hanya boleh mengandung huruf, angka, spasi, titik, dan tanda hubung.',
        ]);

        if ($validator->fails()) {
            Alert::toast('Edit Ruang Kelas Gagal!', 'error');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::transaction(function () use ($request, $classroom_id) {
            Classroom::where('school_id', schoolID())->where('id', $classroom_id)->update([
                'name' => htmlspecialchars(trim($request->name)),
            ]);
        });

        Alert::toast('Edit Ruang Kelas Berhasil!', 'success');

        return redirect()->back();
    }

    public function show_question_group()
    {
        $question_groups = QuestionGroup::where('school_id', schoolID())->orderBy('id', 'desc')->lazy();

        return view('home.question.group', compact('question_groups'));
    }

    public function add_question_group(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|max:100|regex:/^[a-zA-Z0-9 .-]+$/',
            'code' => 'required|max:50|regex:/^[a-zA-Z0-9 .-]+$/',
        ], [
            'title.required' => 'nama harus diisi.',
            'title.max' => 'nama tidak boleh lebih dari 100 karakter.',
            'title.regex' => 'nama hanya boleh mengandung huruf, angka, spasi, titik, dan tanda hubung.',
            'code.required' => 'Kode harus diisi.',
            'code.max' => 'Kode tidak boleh lebih dari 50 karakter.',
            'code.regex' => 'Kode hanya boleh mengandung huruf, angka, spasi, titik, dan tanda hubung.',
        ]);

        if ($validator->fails()) {
            $validator->errors()->add(
                'input_error',
                'Something went wrong!'
            );
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::transaction(function () use ($request) {
            QuestionGroup::create([
                'title' => htmlspecialchars(trim($request->title)),
                'code' => htmlspecialchars(trim($request->code)),
                'description' => isset($request->description) ? htmlspecialchars(trim($request->description)) : NULL,
                'school_id' => schoolID(),
            ]);
        });

        Alert::toast('Tambah Paket Soal Berhasil!', 'success');

        return redirect()->back();
    }

    public function remove_question_group($question_group_id)
    {
        QuestionGroup::destroy($question_group_id);

        Alert::toast('Hapus Paket Soal Berhasil!', 'success');

        return redirect()->back();
    }

    public function edit_question_group(Request $request, $question_group_id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|max:100|regex:/^[a-zA-Z0-9 .-]+$/',
            'code' => 'required|max:50|regex:/^[a-zA-Z0-9 .-]+$/',
        ], [
            'title.required' => 'nama harus diisi.',
            'title.max' => 'nama tidak boleh lebih dari 100 karakter.',
            'title.regex' => 'nama hanya boleh mengandung huruf, angka, spasi, titik, dan tanda hubung.',
            'code.required' => 'Kode harus diisi.',
            'code.max' => 'Kode tidak boleh lebih dari 50 karakter.',
            'code.regex' => 'Kode hanya boleh mengandung huruf, angka, spasi, titik, dan tanda hubung.',
        ]);

        if ($validator->fails()) {
            Alert::toast('Edit Paket Gagal!', 'error');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::transaction(function () use ($request, $question_group_id) {
            QuestionGroup::where('school_id', schoolID())->where('id', $question_group_id)->update([
                'title' => htmlspecialchars(trim($request->title)),
                'code' => htmlspecialchars(trim($request->code)),
                'description' => isset($request->description) ? htmlspecialchars(trim($request->description)) : NULL,
            ]);
        });

        Alert::toast('Edit Paket Soal Berhasil!', 'success');

        return redirect()->back();
    }

    public function list_question_list()
    {
        $questions = QuestionList::with('study')->where('school_id', schoolID())->orderBy('id', 'desc')->lazy();

        return view('home.question.list', compact('questions'));
    }

    public function create_question_list()
    {
        $studies = Study::where('school_id', schoolID())->lazy();

        return view('home.question.create', compact('studies'));
    }

    public function add_question_list(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|max:50|regex:/^[a-zA-Z0-9 .-]+$/',
            'study_id' => 'required',
            'score' => 'required|numeric',
            'question' => 'required',
            'answer_right' => 'required|in:A,B,C,D,E'
            // 'question_type' => 'required|in:multiple_choice,essay'
        ]);

        if ($validator->fails()) {
            Alert::toast('Tambah Soal Gagal!', 'error');

            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::transaction(function () use ($request) {
            QuestionList::create([
                'code' => htmlspecialchars(trim($request->code)),
                'question' => $request->question,
                'answer_a' => isset($request->answer_a) ? $request->answer_a : NULL,
                'answer_b' => isset($request->answer_b) ? $request->answer_b : NULL,
                'answer_c' => isset($request->answer_c) ? $request->answer_c : NULL,
                'answer_d' => isset($request->answer_d) ? $request->answer_d : NULL,
                'answer_e' => isset($request->answer_e) ? $request->answer_e : NULL,
                'answer_right' => $request->answer_right,
                'default_score' => htmlspecialchars(trim($request->score)),
                'school_id' => schoolID(),
                'study_id' => htmlspecialchars(trim($request->study_id)),
                'type' => 'multiple_choice',
            ]);
        });

        // switch ($request->question_type) {
        //     case 'multiple_choice':
        //         $validator = Validator::make($request->all(), [
        //             'question' => 'required',
        //             'answer_right' => 'required|in:A,B,C,D,E'
        //         ]);

        //         if ($validator->fails()) {
        //             Alert::toast('Tambah Soal Gagal!', 'error');
        //             return redirect()->back()->withErrors($validator)->withInput();
        //         }

        //         DB::transaction(function () use ($request) {
        //             QuestionList::create([
        //                 'code' => htmlspecialchars(trim($request->code)),
        //                 'question' => $request->question,
        //                 'answer_a' => isset($request->answer_a) ? $request->answer_a : NULL,
        //                 'answer_b' => isset($request->answer_b) ? $request->answer_b : NULL,
        //                 'answer_c' => isset($request->answer_c) ? $request->answer_c : NULL,
        //                 'answer_d' => isset($request->answer_d) ? $request->answer_d : NULL,
        //                 'answer_e' => isset($request->answer_e) ? $request->answer_e : NULL,
        //                 'answer_right' => $request->answer_right,
        //                 'default_score' => htmlspecialchars(trim($request->score)),
        //                 'school_id' => schoolID(),
        //                 'study_id' => htmlspecialchars(trim($request->study_id)),
        //                 'type' => htmlspecialchars(trim($request->question_type)),
        //             ]);
        //         });

        //         break;
        //     case 'essay':
        //         $validator = Validator::make($request->all(), [
        //             'question_essay' => 'required',
        //             'answer_essay' => 'required'
        //         ]);

        //         if ($validator->fails()) {
        //             Alert::toast('Tambah Soal Gagal!', 'error');
        //             return redirect()->back()->withErrors($validator)->withInput();
        //         }

        //         DB::transaction(function () use ($request) {
        //             QuestionList::create([
        //                 'code' => htmlspecialchars(trim($request->code)),
        //                 'question' => $request->question_essay,
        //                 'answer_essay' => $request->answer_essay,
        //                 'default_score' => htmlspecialchars(trim($request->score)),
        //                 'school_id' => schoolID(),
        //                 'study_id' => htmlspecialchars(trim($request->study_id)),
        //                 'type' => htmlspecialchars(trim($request->question_type)),
        //             ]);
        //         });

        //         break;

        //     default:
        //         return redirect()->back();
        // }

        Alert::toast('Tambah Soal Berhasil!', 'success');

        return redirect()->to('/list_question');
    }

    public function detail_question_list($question_list_id)
    {
        $question = QuestionList::where('school_id', schoolID())->find($question_list_id);
        $studies = Study::where('school_id', schoolID())->lazy();

        return view('home.question.detail', compact('question', 'studies'));
    }

    public function update_question_list(Request $request, $question_list_id)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|max:50|regex:/^[a-zA-Z0-9 .-]+$/',
            'study_id' => 'required',
            // 'score' => 'required|numeric',
            'question' => 'required',
            // 'answer_right' => 'required|in:A,B,C,D,E'
            // 'question_type' => 'required|in:multiple_choice,essay'
        ]);

        if ($validator->fails()) {
            Alert::toast('Update Soal Gagal!', 'error');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::transaction(function () use ($request, $question_list_id) {
            QuestionList::where('school_id', schoolID())->where('id', $question_list_id)->update([
                'code' => htmlspecialchars(trim($request->code)),
                'question' => $request->question,
                'answer_a' => isset($request->answer_a) ? $request->answer_a : NULL,
                'answer_b' => isset($request->answer_b) ? $request->answer_b : NULL,
                'answer_c' => isset($request->answer_c) ? $request->answer_c : NULL,
                'answer_d' => isset($request->answer_d) ? $request->answer_d : NULL,
                'answer_e' => isset($request->answer_e) ? $request->answer_e : NULL,
                'study_id' => htmlspecialchars(trim($request->study_id)),
                'type' => 'multiple_choice',
            ]);
        });

        // switch ($request->question_type) {
        //     case 'multiple_choice':
        //         $validator = Validator::make($request->all(), [
        //             'question' => 'required',
        //             'answer_right' => 'required|in:A,B,C,D,E'
        //         ]);

        //         if ($validator->fails()) {
        //             return redirect()->back()->withErrors($validator)->withInput();
        //         }

        //         DB::transaction(function () use ($request, $question_list_id) {
        //             QuestionList::where('id', $question_list_id)->update([
        //                 'code' => htmlspecialchars(trim($request->code)),
        //                 'question' => $request->question,
        //                 'answer_a' => isset($request->answer_a) ? $request->answer_a : NULL,
        //                 'answer_b' => isset($request->answer_b) ? $request->answer_b : NULL,
        //                 'answer_c' => isset($request->answer_c) ? $request->answer_c : NULL,
        //                 'answer_d' => isset($request->answer_d) ? $request->answer_d : NULL,
        //                 'answer_e' => isset($request->answer_e) ? $request->answer_e : NULL,
        //                 'answer_right' => $request->answer_right,
        //                 'default_score' => htmlspecialchars(trim($request->score)),
        //                 'study_id' => htmlspecialchars(trim($request->study_id)),
        //                 'type' => htmlspecialchars(trim($request->question_type)),
        //             ]);
        //         });

        //         break;
        //     case 'essay':
        //         $validator = Validator::make($request->all(), [
        //             'question_essay' => 'required',
        //             'answer_essay' => 'required'
        //         ]);

        //         if ($validator->fails()) {
        //             Alert::toast('Update Soal Gagal!', 'error');
        //             return redirect()->back()->withErrors($validator)->withInput();
        //         }

        //         DB::transaction(function () use ($request, $question_list_id) {
        //             QuestionList::where('id', $question_list_id)->update([
        //                 'code' => htmlspecialchars(trim($request->code)),
        //                 'question' => $request->question_essay,
        //                 'answer_essay' => $request->answer_essay,
        //                 'default_score' => htmlspecialchars(trim($request->score)),
        //                 'study_id' => htmlspecialchars(trim($request->study_id)),
        //                 'type' => htmlspecialchars(trim($request->question_type)),
        //             ]);
        //         });

        //         break;

        //     default:
        //         return redirect()->back();
        // }

        Alert::toast('Update Soal Berhasil!', 'success');

        return redirect()->to('/list_question');
    }

    public function remove_question_list($question_list_id)
    {
        QuestionList::destroy($question_list_id);

        Alert::toast('Hapus Soal Berhasil!', 'success');

        return redirect()->back();
    }

    public function create_question_list_group($question_group_id)
    {
        $group = QuestionGroup::where('school_id', schoolID())->find($question_group_id);

        if (!$group) {
            return redirect()->back();
        }

        $questions = QuestionList::where('school_id', schoolID())->lazy();

        return view('home.question.create_group', compact('questions', 'question_group_id'));
    }

    public function add_question_group_list(Request $request, $question_group_id)
    {
        $validator = Validator::make($request->all(), [
            'questions' => 'required',
        ], [
            'questions.required' => 'kode soal harus diisi.',
        ]);

        if ($validator->fails()) {
            Alert::toast('Menambah Soal ke Paket Gagal!', 'error');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $group = QuestionGroup::find($question_group_id);

        if (!$group) {
            Alert::toast('Menambah Soal ke Paket Gagal!', 'error');
            return redirect()->back();
        }

        DB::transaction(function () use ($request, $question_group_id) {

            foreach ($request->questions as $value) {
                QuestionListGroup::create([
                    'question_group_id' => $question_group_id,
                    'question_list_id' => $value,
                    'school_id' => schoolID(),
                ]);
            }

        });

        Alert::toast('Menambah Soal ke Paket Gagal!', 'success');

        return redirect()->back();
    }

    public function detail_question_list_group($question_group_id)
    {
        $group = QuestionGroup::where('school_id', schoolID())->find($question_group_id);

        if (!$group) {
            return redirect()->back();
        }

        $listGroup = QuestionListGroup::where('school_id', schoolID())->where('question_group_id', $question_group_id)->pluck('question_list_id')->toArray();

        $questions = QuestionList::where('school_id', schoolID())->lazy();

        return view('home.question.detail_group', compact('questions', 'question_group_id', 'listGroup'));
    }

    public function edit_question_group_list(Request $request, $question_group_id)
    {
        $validator = Validator::make($request->all(), [
            'questions' => 'required',
        ], [
            'questions.required' => 'kode soal harus diisi.',
        ]);

        if ($validator->fails()) {
            Alert::toast('Menambah Soal ke Paket Gagal!', 'error');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $group = QuestionGroup::where('school_id', schoolID())->find($question_group_id);

        if (!$group) {
            Alert::toast('Menambah Soal ke Paket Gagal!', 'error');
            return redirect()->back();
        }

        DB::transaction(function () use ($request, $question_group_id) {

            QuestionListGroup::where('question_group_id', $question_group_id)->delete();

            foreach ($request->questions as $value) {
                QuestionListGroup::create([
                    'question_group_id' => $question_group_id,
                    'question_list_id' => $value,
                    'school_id' => schoolID(),
                ]);
            }

        });

        Alert::toast('Menambah Soal ke Paket Berhasil!', 'success');

        return redirect()->to('/question_group');
    }

    public function show_exam()
    {
        $exams = Exam::with('question_group')->where('school_id', schoolID())->orderBy('id', 'desc')->lazy();

        return view('home.exam.list', compact('exams'));
    }

    public function create_exam()
    {
        $question_by_study = Study::with('question')->where('school_id', schoolID())->orderBy('name', 'asc')->lazy();
        $question_by_group = QuestionGroup::select('question_group.*')
            ->where('question_group.school_id', schoolID())
            ->join('question_list_group', 'question_group.id', '=', 'question_list_group.question_group_id')
            ->join('question_list', 'question_list.id', '=', 'question_list_group.question_list_id')
            ->selectRaw('SUM(question_list.default_score) as total_default_score')
            ->groupBy('question_group.id')
            ->lazy();

        return view('home.exam.create', compact('question_by_study', 'question_by_group'));
    }

    public function save_exam(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|max:50|regex:/^[a-zA-Z0-9 .-]+$/',
            'score_minimum' => 'required|numeric',
            'quizes' => 'required'
        ]);

        if ($validator->fails()) {
            Alert::toast('Menambah Paket Ujian Gagal!', 'error');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::transaction(function () use ($request) {
            $exam = Exam::create([
                'code' => $request->code,
                'score_minimum' => $request->score_minimum,
                'question_group_id' => $request->quizes,
                'school_id' => schoolID(),
            ]);

            $list = QuestionListGroup::where('school_id', schoolID())->where('question_group_id', $request->quizes)->get('question_list_id');

            $total_score = 0;

            foreach ($list as $value) {
                ExamDetail::create([
                    'exam_id' => $exam->id,
                    'question_id' => $value->question_list_id,
                    'school_id' => schoolID(),
                ]);

                $total_score += QuestionList::where('school_id', schoolID())->find($value->question_list_id)->default_score;
            }

            $exam->score_target = $total_score;
            $exam->save();
        });

        Alert::toast('Menambah Paket Ujian Berhasil!', 'success');

        return redirect()->to('/exam/list');
    }

    public function detail_exam($exam_id)
    {
        $exam = Exam::where('school_id', schoolID())->find($exam_id);

        if (!$exam) {
            return redirect()->back();
        }

        $question_by_study = Study::with('question')->where('school_id', schoolID())->orderBy('name', 'asc')->lazy();
        $question_by_group = QuestionGroup::select('question_group.*')
            ->where('question_group.school_id', schoolID())
            ->join('question_list_group', 'question_group.id', '=', 'question_list_group.question_group_id')
            ->join('question_list', 'question_list.id', '=', 'question_list_group.question_list_id')
            ->selectRaw('SUM(question_list.default_score) as total_default_score')
            ->groupBy('question_group.id')
            ->lazy();

        return view('home.exam.detail', compact('question_by_study', 'question_by_group', 'exam'));
    }

    public function edit_exam(Request $request, $exam_id)
    {
        $exam = Exam::where('school_id', schoolID())->find($exam_id);

        if (!$exam) {
            return redirect()->back();
        }

        $validator = Validator::make($request->all(), [
            'code' => 'required|max:50|regex:/^[a-zA-Z0-9 .-]+$/',
            // 'score_minimum' => 'required|numeric',
            // 'quizes' => 'required'
        ]);

        if ($validator->fails()) {
            Alert::toast('Menambah Paket Ujian Gagal!', 'error');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::transaction(function () use ($request, $exam_id) {
            Exam::where('school_id', schoolID())->where('id', $exam_id)->update([
                'code' => $request->code,
                // 'score_minimum' => $request->score_minimum,
                // 'question_group_id' => $request->quizes,
            ]);

            // ExamDetail::where('exam_id', $exam_id)->delete();

            // $list = QuestionListGroup::where('question_group_id', $request->quizes)->get('question_list_id');

            // $total_score = 0;

            // foreach ($list as $value) {
            //     ExamDetail::create([
            //         'exam_id' => $exam_id,
            //         'question_id' => $value->question_list_id,
            //         'school_id' => schoolID(),
            //     ]);

            //     $total_score += QuestionList::find($value->question_list_id)->default_score;
            // }

            // Exam::where('id', $exam_id)->update([
            //     'score_target' => $total_score,
            //     'score_minimum' => $request->score_minimum,
            //     'question_group_id' => $request->quizes,
            // ]);
        });

        Alert::toast('Edit Paket Ujian Berhasil!', 'success');

        return redirect()->to('/exam/list');
    }

    public function remove_exam($exam_id)
    {
        Exam::destroy($exam_id);

        Alert::toast('Hapus Paket Ujian Berhasil!', 'success');

        return redirect()->back();
    }

    public function exam_test()
    {
        $classroom = Classroom::where('school_id', schoolID())->lazy();
        $exams = Exam::where('school_id', schoolID())->lazy();
        $teachers = isAdmin() ? Teacher::where('school_id', schoolID())->lazy() : Teacher::where('school_id', schoolID())->where('id', Auth::guard('teacher')->id())->lazy();
        $exam_test = isAdmin() ? ExamTest::with([
            'exam' => function ($query) {
                $query->with('question_group');
            },
            'teacher',
            'classroom'
        ])->where('school_id', schoolID())->orderBy('id', 'desc')->lazy() : ExamTest::with([
                'exam' => function ($query) {
                    $query->with('question_group');
                },
                'teacher',
                'classroom'
            ])->where('school_id', schoolID())->where('teacher_id', Auth::guard('teacher')->id())->orderBy(
                    'id',
                    'desc'
                )->lazy();

        return view('home.exam.test', compact('classroom', 'exams', 'teachers', 'exam_test'));
    }

    public function exam_test_remove($exam_test_id)
    {
        ExamTest::destroy($exam_test_id);

        Alert::toast('Hapus Ujian Berhasil!', 'success');

        return redirect()->back();
    }

    public function exam_test_detail($id, $exam_id)
    {
        date_default_timezone_set('Asia/Jakarta');

        $exam = ExamTest::with([
            'exam' => function ($query) {
                $query->with('question_group');
            },
            'teacher',
            'classroom'
        ])->where('school_id', schoolID())->find($id);
        $exams = ExamTestDetail::with([
            'student',
            'exam' => function ($query) {
                $query->with('question_group');
            },
            'exam_test' => function ($query) {
                $query->with('teacher');
            }
        ])->where('school_id', schoolID())->where('exam_test_id', $id)->where('exam_id', $exam_id)->lazy()->sortBy(function ($exam) {
            return $exam->student->name;
        });
        $totalPassed = ExamTestDetail::where('school_id', schoolID())->where('exam_test_id', $id)->where('exam_id', $exam_id)->where('status', 'passed')->count();
        $totalFailed = ExamTestDetail::where('school_id', schoolID())->where('exam_test_id', $id)->where('exam_id', $exam_id)->where('status', 'failed')->count();
        $totalNull = ExamTestDetail::where('school_id', schoolID())->where('exam_test_id', $id)->where('exam_id', $exam_id)->whereNull('status')->count();
        $currentTime = date('Y-m-d H:i:s');

        return view('home.exam.test_detail', compact('exams', 'exam', 'totalPassed', 'totalFailed', 'totalNull', 'currentTime'));
    }

    public function exam_test_question($exam_id, $exam_test_id, $student_id, $id)
    {
        $exams = ExamTestAnswer::with('question')->where('school_id', schoolID())->where('exam_id', $exam_id)->where('exam_test_id', $exam_test_id)->where('student_id', $student_id)->lazy();

        $student = Student::where('school_id', schoolID())->find($student_id);

        $test = ExamTestDetail::with('exam')->where('school_id', schoolID())->find($id);

        return view('home.exam.test_question', compact('exams', 'exam_id', 'exam_test_id', 'student_id', 'student', 'test'));
    }

    public function exam_assessment(Request $request, $exam_id, $exam_test_id, $student_id)
    {
        $total_score = 0;

        DB::transaction(function () use ($request, $exam_id, $exam_test_id, $student_id, $total_score) {

            foreach ($request->q_id as $key => $value) {
                ExamTestAnswer::where('school_id', schoolID())->where('id', $value)->where('student_id', $student_id)->whereNull('score')->update([
                    'score' => $request->score[$key]
                ]);

                $total_score += $request->score[$key];
            }

            ExamTestDetail::where('school_id', schoolID())->where('exam_id', $exam_id)->whereNull('total_score')->where('exam_test_id', $exam_test_id)->where('student_id', $student_id)->update([
                'total_score' => $total_score,
                'status' => $total_score >= Exam::find($exam_id)->score_minimum ? 'passed' : 'failed'
            ]);
        });

        return redirect('/exam/test');
    }

    public function create_exam_test(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|unique:exam_test,code|max:100',
            'exam' => 'required',
            'teacher' => 'required',
            'classroom' => 'required',
            'date_start' => 'required',
            'date_end' => 'required',
        ]);

        if ($validator->fails()) {
            Alert::toast('Gagal menambah Ujian!', 'error');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $quiz = Exam::where('school_id', schoolID())->find($request->exam);

        $question_group = QuestionListGroup::where('school_id', schoolID())->where('question_group_id', $quiz->question_group_id)->get();

        DB::transaction(function () use ($request, $question_group) {
            $exam = ExamTest::create([
                'code' => htmlspecialchars(trim($request->code)),
                'started_at' => htmlspecialchars(trim($request->date_start)),
                'finished_at' => htmlspecialchars(trim($request->date_end)),
                'exam_id' => $request->exam,
                'teacher_id' => $request->teacher,
                'classroom_id' => $request->classroom,
                'school_id' => schoolID(),
            ]);

            $students = StudentClassroom::where('school_id', schoolID())->where('classroom_id', $request->classroom)->lazy();

            foreach ($students as $student) {
                ExamTestDetail::create([
                    'exam_id' => $request->exam,
                    'exam_test_id' => $exam->id,
                    'student_id' => $student->student_id,
                    'school_id' => schoolID(),
                ]);

                foreach ($question_group as $question) {
                    ExamTestAnswer::create([
                        'exam_id' => $request->exam,
                        'exam_test_id' => $exam->id,
                        'question_id' => $question->question_list_id,
                        'student_id' => $student->student_id,
                        'school_id' => schoolID(),
                    ]);
                }
            }
        });

        Alert::toast('Ujian Berhasil Dibuat!', 'success');

        return redirect()->back();
    }

    public function show_student_test()
    {
        $examStudent = ExamTestDetail::with([
            'exam' => function ($query) {
                $query->with('question_group');
            },
            'exam_test' => function ($query) {
                $query->with('teacher');
            }
        ])->where('student_id', Auth::guard('student')->user()->id)->orderBy('id', 'desc')->lazy();

        date_default_timezone_set('Asia/Jakarta');

        $currentTime = date('Y-m-d H:i:s');

        return view('home.exam.student', compact('examStudent', 'currentTime'));
    }

    public function show_exam_question($exam, $exam_test)
    {
        if (ExamTestDetail::where('student_id', Auth::guard('student')->user()->id)->where('exam_id', $exam)->where('exam_test_id', $exam_test)->whereNotNull('status')->first()) {
            return redirect()->back();
        }

        $quiz = ExamTest::find($exam_test);

        $exams = ExamTestAnswer::with(['question:id,question,answer_a,answer_b,answer_c,answer_d,answer_e,type'])
            ->where('student_id', Auth::guard('student')->user()->id)
            ->where('exam_id', $exam)
            ->where('exam_test_id', $exam_test)
            ->get(['id', 'question_id']);

        return view('home.exam.question', compact('exams', 'exam', 'exam_test', 'quiz'));
    }

    public function submit_exam(Request $request, $examz, $exam_test)
    {
        try {
            $score = 0;

            $answers = ExamTestAnswer::whereIn('id', $request->quiz_id)->where('exam_id', $examz)->where('exam_test_id', $exam_test)->where('student_id', Auth::guard('student')->user()->id)->lazy();

            $quiz = Exam::find($examz);

            foreach ($answers as $index => $exam) {
                $question = QuestionList::find($exam->question_id);
                $exam->answer = isset($request->answer[$index]) ? $request->answer[$index] : NULL;
                $exam->score = isset($request->answer[$index]) ? $request->answer[$index] === $question->answer_right ? $question->default_score : 0 : 0;
                $exam->save();

                $score += $exam->score;
            }

            ExamTestDetail::where('student_id', Auth::guard('student')->user()->id)->where('exam_id', $examz)->where('exam_test_id', $exam_test)->update([
                'total_score' => $score,
                'status' => $score >= $quiz->score_minimum ? 'passed' : 'failed'
            ]);

            Alert::toast('Ujian telah Selesai! Detail Hasil Ujian akan bisa dilihat ketika Ujian telah selesai', 'success');

            return redirect('/exam/student');
        } catch (\Throwable $th) {
            return redirect('/exam/student');
        }
    }
    public function export_teacher($data, $id = '', $detail = '')
    {
        switch ($data) {
            case 'teacher':
                return Excel::download(new TeacherExcel, 'Data Guru by Hedynesia CBT.xls', \Maatwebsite\Excel\Excel::XLS);
            case 'student':
                return Excel::download(new StudentExcel, 'Data Siswa by Hedynesia CBT.xls', \Maatwebsite\Excel\Excel::XLS);
            case 'classroom':
                return Excel::download(new ClassroomExcel, 'Data Ruang_Kelas by Hedynesia CBT.xls', \Maatwebsite\Excel\Excel::XLS);
            case 'study':
                return Excel::download(new StudyExcel, 'Data Mata Pelajaran by Hedynesia CBT.xls', \Maatwebsite\Excel\Excel::XLS);
            // case 'question':
            //     return Excel::download(new TeacherExcel, 'Data Soal by Hedynesia CBT.xls', \Maatwebsite\Excel\Excel::XLS);
            // case 'question_bank':
            //     return Excel::download(new StudentExcel, 'Data Paket Soal by Hedynesia CBT.xls', \Maatwebsite\Excel\Excel::XLS);
            // case 'exam':
            //     return Excel::download(new ClassroomExcel, 'Data Ujian by Hedynesia CBT.xls', \Maatwebsite\Excel\Excel::XLS);
            case 'exam_detail':
                return Excel::download(new ExamDetailExport($id, $detail), 'Data Detail Ujian by Hedynesia CBT.xls', \Maatwebsite\Excel\Excel::XLS);
            // case 'exam_bank':
            //     return Excel::download(new StudyExcel, 'Data Paket Ujian by Hedynesia CBT.xls', \Maatwebsite\Excel\Excel::XLS);
        }
    }

    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => [
                'required',
                'confirmed', Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised()
            ],
        ], [
            'password.required' => 'password harus diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'password.min' => 'Password harus terdiri dari minimal 8 karakter.',
            'password.letters' => 'Password harus mengandung setidaknya satu huruf.',
            'password.mixed_case' => 'Password harus mengandung setidaknya satu huruf besar dan satu huruf kecil.',
            'password.numbers' => 'Password harus mengandung setidaknya satu angka.',
            'password.symbols' => 'Password harus mengandung setidaknya satu simbol.',
            'password.uncompromised' => 'Password mudah dibaca oleh orang lain, Gunakan password lain',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        School::where('id', Auth::guard('school')->id())->update([
            'password' => trim(Hash::make($request->password))
        ]);

        Alert::toast('Berhasil Ganti Password', 'success');

        return redirect()->back();
    }

    public function update_profile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:100|regex:/^[a-zA-Z0-9 .-]+$/',
            'address' => 'required|regex:/^[a-zA-Z0-9 .-]+$/',
            'phone' => 'required|numeric|max_digits:15',
            'admin' => 'required|max:100|regex:/^[a-zA-Z0-9 .-]+$/',
        ], [
            'name.required' => 'nama harus diisi.',
            'name.max' => 'nama tidak boleh lebih dari 100 karakter.',
            'name.regex' => 'nama hanya boleh mengandung huruf, angka, spasi, titik, dan tanda hubung.',
            'address.required' => 'alamat harus diisi.',
            'address.regex' => 'alamat hanya boleh mengandung huruf, angka, spasi, titik, dan tanda hubung.',
            'phone.required' => 'nomor telepon harus diisi.',
            'phone.numeric' => 'nomor telepon harus berupa angka.',
            'phone.max_digits' => 'nomor telepon tidak boleh lebih dari 15 digit.',
            'admin.required' => 'admin harus diisi.',
            'admin.max' => 'admin tidak boleh lebih dari 100 karakter.',
            'admin.regex' => 'admin hanya boleh mengandung huruf, angka, spasi, titik, dan tanda hubung.',
        ]);

        if ($validator->fails()) {
            $validator->errors()->add(
                'input_error',
                'Something went wrong!'
            );
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::transaction(function () use ($request) {
            School::where('id', Auth::guard('school')->id())->update([
                'name' => htmlspecialchars(trim($request->name)),
                'address' => htmlspecialchars(trim($request->address)),
                'phone_number' => htmlspecialchars(trim($request->phone)),
                'admin_name' => htmlspecialchars(trim($request->admin)),
            ]);
        });

        Alert::toast('Berhasil Update Profil', 'success');

        return redirect()->back();
    }
}