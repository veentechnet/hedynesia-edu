<?php

namespace App\Http\Controllers;

use App\Models\School;

use App\Mail\AccountVerification;
use App\Mail\ResetPassword;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

use RealRashid\SweetAlert\Facades\Alert;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $level = 'school';

        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required',
            'level' => 'nullable|in:school,teacher,student'
        ], [
            'email.required' => 'email harus diisi.',
            'password.required' => 'password harus diisi.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if (isset($request->level)) {
            $level = $request->level;
        }

        switch ($level) {
            case 'school':
                if (Auth::guard($level)->attempt(['email' => $request->email, 'password' => $request->password])) {
                    Auth::guard($level)->logoutOtherDevices($request->password);
                    $request->session()->regenerate();

                    return redirect()->intended('dashboard');
                }

                return redirect()->back()->withErrors([
                    'email_login' => 'Akun belum terdaftar',
                    'level_admin' => 'true'
                ])->withInput();

            case 'teacher':
                if (Auth::guard($level)->attempt(['nip' => $request->email, 'password' => $request->password])) {
                    Auth::guard($level)->logoutOtherDevices($request->password);
                    $request->session()->regenerate();

                    return redirect()->intended('dashboard');
                }

                return redirect()->back()->withErrors([
                    'email_login' => 'Akun belum terdaftar! Silahkan Hubungi Operator Sekolah',
                    'level_teacher' => 'true'
                ])->withInput();

            case 'student':
                if (Auth::guard($level)->attempt(['nis' => $request->email, 'password' => $request->password])) {
                    Auth::guard($level)->logoutOtherDevices($request->password);
                    $request->session()->regenerate();

                    return redirect()->intended('exam/student');
                }

                return redirect()->back()->withErrors([
                    'email_login' => 'Akun belum terdaftar! Silahkan Hubungi Guru atau Operator Sekolah',
                    'level_student' => 'true'
                ])->withInput();
        }


    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:100|regex:/^[a-zA-Z0-9 .-]+$/',
            'address' => 'required|regex:/^[a-zA-Z0-9 .-]+$/',
            'phone' => 'required|numeric|max_digits:15',
            'email' => [
                'required',
                'unique:schools',
                'email',
                'max:100',
            ],
            'password' => [
                'required',
                'confirmed', Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised()
            ],
            'admin' => 'required|max:100|regex:/^[a-zA-Z0-9 .-]+$/',
            'aggrement' => 'accepted'
        ], [
            'name.required' => 'nama harus diisi.',
            'name.max' => 'nama tidak boleh lebih dari 100 karakter.',
            'name.regex' => 'nama hanya boleh mengandung huruf, angka, spasi, titik, dan tanda hubung.',
            'address.required' => 'alamat harus diisi.',
            'address.regex' => 'alamat hanya boleh mengandung huruf, angka, spasi, titik, dan tanda hubung.',
            'phone.required' => 'nomor telepon harus diisi.',
            'phone.numeric' => 'nomor telepon harus berupa angka.',
            'phone.max_digits' => 'nomor telepon tidak boleh lebih dari 15 digit.',
            'email.required' => 'email harus diisi.',
            'email.unique' => 'Alamat email sudah digunakan.',
            'email.email' => 'email harus berisi alamat email yang valid.',
            'email.max' => 'email tidak boleh lebih dari 100 karakter.',
            'password.required' => 'password harus diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'password.min' => 'Password harus terdiri dari minimal 8 karakter.',
            'password.letters' => 'Password harus mengandung setidaknya satu huruf.',
            'password.mixed_case' => 'Password harus mengandung setidaknya satu huruf besar dan satu huruf kecil.',
            'password.numbers' => 'Password harus mengandung setidaknya satu angka.',
            'password.symbols' => 'Password harus mengandung setidaknya satu simbol.',
            'password.uncompromised' => 'Password mudah dibaca oleh orang lain, Gunakan password lain',
            'admin.required' => 'admin harus diisi.',
            'admin.max' => 'admin tidak boleh lebih dari 100 karakter.',
            'admin.regex' => 'admin hanya boleh mengandung huruf, angka, spasi, titik, dan tanda hubung.',
            'aggrement.accepted' => 'Anda belum menyetujui Syarat dan Ketentuan yang berlaku'
        ]);

        if ($validator->fails()) {
            $validator->errors()->add(
                'input_error',
                'Something went wrong!'
            );
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // DB::transaction(function () use ($request) {
        $school = School::create([
            'name' => htmlspecialchars(trim($request->name)),
            'address' => htmlspecialchars(trim($request->address)),
            'phone_number' => htmlspecialchars(trim($request->phone)),
            'email' => htmlspecialchars(trim($request->email)),
            'password' => htmlspecialchars(trim(Hash::make($request->password))),
            'admin_name' => htmlspecialchars(trim($request->admin)),
            'token_email' => Str::random(40)
        ]);
        // });

        Mail::to(htmlspecialchars(trim($request->email)))->send(new AccountVerification($school));

        $this->login($request);

        return redirect()->back();
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required',
        ], [
            'email.required' => 'email harus diisi.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $school = School::where('email', $request->email)->first();

            if (!$school) {
                return redirect()->back()->withErrors(['email' => 'Email belum terdaftar!'])->withInput();
            }

            $school->token_email = Str::random(40);
            $school->save();

            Mail::to($school->email)->send(new ResetPassword($school));

            Alert::toast('Berhasil mengirim Permintaan Setel Ulang Password, Silahkan Cek Email Anda!', 'success');

            return redirect('/');
        } catch (\Throwable $th) {
            Alert::toast('Terjadi Kesalahan!', 'error');
        }
    }

    public function renderResetPassword($token_reset)
    {
        $school = School::where('token_email', $token_reset)->first();

        if (!$school) {
            Alert::toast('Permintaan tidak valid!', 'error');

            return redirect('/');
        }

        return view('auth.reset', compact('token_reset', 'school'));
    }

    public function resetPassword(Request $request, $token_reset)
    {
        $validator = Validator::make($request->all(), [
            'email' => [
                'required',
                'email',
                'max:100',
            ],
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
            'email.required' => 'email harus diisi.',
            'email.unique' => 'Alamat email sudah digunakan.',
            'email.email' => 'email harus berisi alamat email yang valid.',
            'email.max' => 'email tidak boleh lebih dari 100 karakter.',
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

        $school = School::where('email', $request->email)->where('token_email', $token_reset)->first();

        if (!$school) {
            Alert::toast('Permintaan tidak valid!', 'error');

            return redirect('/');
        }

        $school->token_email = NULL;
        $school->password = trim(Hash::make($request->password));
        $school->save();

        Alert::toast('Berhasil Setel Ulang Password, Silahkan Login Ulang!', 'success');

        return redirect('/');
    }

    public function verifAccount($id, $token)
    {
        $school = School::where('token_email', $token)->where('id', $id)->whereNull('email_verified_at')->first();

        if (!$school) {
            Alert::toast('Permintaan tidak valid!', 'error');

            return redirect('/');
        }

        $school->token_email = NULL;
        $school->email_verified_at = date('Y-m-d H:i:s');
        $school->save();

        Alert::toast('Berhasil melakukan Verifikasi', 'success');

        return redirect('/');
    }
}