<?php

use Illuminate\Support\Facades\Route;

use App\Http\Middleware\RedirectIfAuthenticated;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware([RedirectIfAuthenticated::class])->group(function () {
    Route::get('/', function () {
        return view('auth.login');
    })->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login_user');

    Route::get('/forgot-password', function () {
        return view('auth.forgot');
    })->name('forgot_password');
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/request-password', [AuthController::class, 'forgotPassword'])->name('request_password');
    Route::get('/re-init-pwd/{token}', [AuthController::class, 'renderResetPassword']);
    Route::post('/reset_pwd/{token}', [AuthController::class, 'resetPassword']);
});

Route::get('/verif_account/{id}/{token}', [AuthController::class, 'verifAccount']);
Route::get('/tos', function () {
    return view('tos');
})->name('tos');

Route::middleware(['authgroup'])->group(function () {
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/must_verified', function () {
        return view('home.must_verified');
    });

    Route::get('/resend_email', [HomeController::class, 'resendEmailVerif'])->name('resend_verif');

    Route::middleware(['must-be-verified'])->group(function () {
        Route::get('/exam/test/question/{exam_id}/{exam_test_id}/{student_id}/{id}', [HomeController::class, 'exam_test_question']);
        Route::patch('/edit_student/{student_id}/{type}', [HomeController::class, 'edit_student']);

        Route::middleware(['admin_role'])->group(function () {
            Route::get('/add_teacher', function () {
                return view('home.teacher.create');
            })->name('add_teacher');
            Route::get('/update_teacher/{teacher_id}', [HomeController::class, 'show_teacher_edit']);
            Route::get('/list_teacher', [HomeController::class, 'show_teacher'])->name('list_teacher');
            Route::post('/register_teacher', [HomeController::class, 'register_teacher'])->name('register_teacher');
            Route::delete('/remove_teacher/{teacher_id}', [HomeController::class, 'remove_teacher']);
            Route::patch('/reset_password_user', [HomeController::class, 'resetPassword']);
            Route::patch('/update_profile_user', [HomeController::class, 'update_profile']);
        });

        Route::middleware(['teacher_role'])->group(function () {
            Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

            Route::patch('/edit_teacher/{teacher_id}/{type}', [HomeController::class, 'edit_teacher']);

            Route::get('/list_student', [HomeController::class, 'show_student'])->name('list_student');
            Route::post('/register_student', [HomeController::class, 'register_student'])->name('register_student');
            Route::delete('/remove_student/{student_id}', [HomeController::class, 'remove_student']);
            Route::get('/add_student', function () {
                return view('home.student.create');
            })->name('add_student');
            Route::get('/update_student/{student_id}', [HomeController::class, 'show_student_edit']);

            Route::get('/study', [HomeController::class, 'show_study'])->name('study');
            Route::post('/add_study', [HomeController::class, 'add_study'])->name('add_study');
            Route::delete('/remove_study/{study_id}', [HomeController::class, 'remove_study']);
            Route::patch('/edit_study/{study_id}', [HomeController::class, 'edit_study']);

            Route::get('/classroom', [HomeController::class, 'show_classroom'])->name('classroom');
            Route::post('/add_classroom', [HomeController::class, 'add_classroom'])->name('add_classroom');
            Route::delete('/remove_classroom/{classroom_id}', [HomeController::class, 'remove_classroom']);
            Route::patch('/edit_classroom/{classroom_id}', [HomeController::class, 'edit_classroom']);

            Route::get('/student_classroom', [HomeController::class, 'show_student_classroom'])->name('student_classroom');
            Route::post('/add_student_classroom', [
                HomeController::class,
                'add_student_classroom'
            ])->name('add_student_classroom');
            Route::delete('/remove_student_classroom/{sc_id}', [HomeController::class, 'remove_student_classroom']);

            Route::get('/question_group', [HomeController::class, 'show_question_group'])->name('question_group');
            Route::post('/add_question_group', [HomeController::class, 'add_question_group'])->name('add_question_group');
            Route::delete('/remove_question_group/{question_group_id}', [HomeController::class, 'remove_question_group']);
            Route::patch('/edit_question_group/{question_group_id}', [HomeController::class, 'edit_question_group']);

            Route::get('/list_question', [HomeController::class, 'list_question_list'])->name('list_question');
            Route::get('/add_question', [HomeController::class, 'create_question_list'])->name('add_question');
            Route::post('/store_question', [HomeController::class, 'add_question_list'])->name('store_question');
            Route::get('/detail_question/{question_id}', [HomeController::class, 'detail_question_list']);
            Route::patch('/update_question/{question_id}', [HomeController::class, 'update_question_list']);
            Route::delete('/remove_question/{question_id}', [HomeController::class, 'remove_question_list']);
            Route::get('/add_question_list_group/{question_group_id}', [
                HomeController::class,
                'create_question_list_group'
            ])->name('add_question_list_group');
            Route::post('/store_question_list_group/{question_group_id}', [
                HomeController::class,
                'add_question_group_list'
            ]);
            Route::get('/detail_question_list_group/{question_group_id}', [
                HomeController::class,
                'detail_question_list_group'
            ])->name('detail_question_list_group');
            Route::post('/edit_question_list_group/{question_group_id}', [
                HomeController::class,
                'edit_question_group_list'
            ]);

            Route::get('/exam/list', [HomeController::class, 'show_exam'])->name('show_exam');
            Route::get('/exam/create', [HomeController::class, 'create_exam'])->name('create_exam');
            Route::post('/exam/save', [HomeController::class, 'save_exam'])->name('save_exam');
            Route::get('/exam/detail/{exam_id}', [HomeController::class, 'detail_exam']);
            Route::patch('/exam/edit/{exam_id}', [HomeController::class, 'edit_exam']);
            Route::delete('/remove_exam/{exam_id}', [HomeController::class, 'remove_exam']);

            Route::get('/exam/test', [HomeController::class, 'exam_test'])->name('exam_test');
            Route::get('/exam/test/detail/{id}/{exam_id}', [HomeController::class, 'exam_test_detail']);
            Route::delete('/exam/test/remove/{id}', [HomeController::class, 'exam_test_remove']);
            Route::post('/exam/test/create', [HomeController::class, 'create_exam_test'])->name('create_exam_test');
            Route::post('/exam/test/assessment/{exam_id}/{exam_test_id}/{student_id}', [
                HomeController::class,
                'exam_assessment'
            ]);

            Route::get('export/excel/{data}/{id?}/{detail?}', [HomeController::class, 'export_teacher']);
        });

        Route::middleware(['student_role'])->group(function () {
            Route::get('/exam/student', [HomeController::class, 'show_student_test'])->name('exam_student');
            Route::get('/exam/student/question/{exam}/{exam_test}', [HomeController::class, 'show_exam_question']);
            Route::post('/exam/submit/{exam}/{exam_test}', [HomeController::class, 'submit_exam']);
        });
    });
});