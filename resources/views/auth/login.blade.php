@extends('app')

@section('content')
    <section class="grid md:grid-cols-2 h-screen">
        <div class="flex flex-col items-center justify-between h-screen py-5 space-y-16">
            <p class="font-medium" align="center">
                Hedynesia Edu <br />
                {{ env('APP_VERSION') }}
            </p>
            <div class="flex flex-col gap-y-5 w-full px-10 md:px-20">
                <p class="font-medium text-lg text-center">Masuk Sekolah sebagai</p>
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="p-6 bg-white border border-gray-200 rounded-lg shadow hover:shadow-xl cursor-grab"
                        data-modal-target="login-auth-modal" data-modal-toggle="login-auth-modal"
                        onclick="getInputForm('Email')">
                        <img src="{{ url('images/school.gif') }}" alt="Hedynesia" class="mx-auto" width="60%" />
                        <p class="text-lg text-black font-semibold mt-2" align="center">Operator</p>
                    </div>
                    <div class="p-6 bg-white border border-gray-200 rounded-lg shadow hover:shadow-xl cursor-grab"
                        data-modal-target="login-auth-modal" data-modal-toggle="login-auth-modal"
                        onclick="getInputForm('NIP')">
                        <img src="{{ url('images/teach.gif') }}" alt="Hedynesia" class="mx-auto" width="60%" />
                        <p class="text-lg text-black font-semibold mt-2" align="center">Guru</p>
                    </div>
                    <div class="p-6 bg-white border border-gray-200 rounded-lg shadow hover:shadow-xl cursor-grab"
                        data-modal-target="login-auth-modal" data-modal-toggle="login-auth-modal"
                        onclick="getInputForm('NIS')">
                        <img src="{{ url('images/learning.gif') }}" alt="Hedynesia" class="mx-auto" width="60%" />
                        <p class="text-lg text-black font-semibold mt-2" align="center">Siswa</p>
                    </div>
                </div>
                <p class="font-medium text-lg mt-10 text-center">Sekolah belum terdaftar?</p>
                <p align="center" class="w-full">
                    <button type="button" data-modal-target="register-auth-modal" data-modal-toggle="register-auth-modal"
                        class="focus:outline-none text-white bg-black hover:bg-gray-800 focus:ring-4 focus:ring-gray-300 font-medium rounded-lg text-base px-4 py-2.5 text-center">Daftar
                        Sekarang</button>
                </p>
            </div>
            <p class="font-medium">Copyright &copy; {{ date('Y') }} Hedynesia</p>
        </div>
        <div class="px-10 bg-black hidden md:flex flex-col items-center justify-center h-screen">
            <h1 class="text-2xl md:text-3xl font-bold leading-tight tracking-tight text-white">
                Computer Based Test
            </h1>
            <h2 class="text-lg md:text-xl font-medium leading-tight tracking-tight text-white mb-10">
                By Hedynesia
            </h2>
            <p class="text-lg font-normal text-white text-center">
                Kami dengan bangga mempersembahkan aplikasi computer based test terbaru yang
                dirancang khusus untuk memenuhi kebutuhan sekolah, murid, dan guru. Kami percaya bahwa pengalaman belajar
                haruslah menyenangkan, efisien, dan memikat.
            </p>
            <ul class="space-y-4 text-white font-normal text-lg my-10">
                <li class="flex items-center space-x-3">
                    <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor"
                        viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span>Antar Muka Pengguna yang Ramah dan Intuitif</span>
                </li>
                <li class="flex items-center space-x-3">
                    <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor"
                        viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span>Bank Soal yang Fleksibel</span>
                </li>
                <li class="flex items-center space-x-3">
                    <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor"
                        viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span>Ujian Adaptif yang Efisien</span>
                </li>
                <li class="flex items-center space-x-3">
                    <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor"
                        viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span>Pelacakan Kemajuan Murid</span>
                </li>
                <li class="flex items-center space-x-3">
                    <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor"
                        viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span>Laporan Hasil yang Komprehensif</span>
                </li>
            </ul>
            <p class="text-lg font-normal text-white text-center">Dengan fitur-fitur terdepan yang kami tawarkan, kami
                berkomitmen untuk memberikan pengalaman pengujian yang tak tertandingi kepada pihak sekolah, murid, dan
                gurunya. Bersiaplah untuk menikmati perjalanan belajar yang tak terlupakan!
            </p>
        </div>
    </section>

    <div id="login-auth-modal" data-modal-backdrop="static" tabindex="-1" aria-hidden="true"
        class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative w-full max-w-md max-h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <button type="button"
                    class="close-btn absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                    data-modal-hide="login-auth-modal" id="closeModalLogin">
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
                <div class="px-6 py-6 lg:px-8">
                    <h3 class="mb-4 text-xl font-medium text-gray-900 dark:text-white">Masuk</h3>
                    <form class="space-y-6" action="{{ route('login_user') }}" method="POST"
                        onsubmit="disableForm(event)">
                        @csrf
                        <input type="hidden" name="level" value="school" id="level" />
                        <div class="form-group">
                            <label for="email_login" id="email-input"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email</label>
                            <input type="text" name="email" id="email_login" maxlength="100"
                                value="{{ old('email') }}"
                                class="@error('email_login') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                required>
                            @error('email_login')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-500 error-message" id="error-msg"><span
                                        class="font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="password_login"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Password</label>
                            <div class="flex form-password">
                                <input type="password" name="password" id="password_login" maxlength="255"
                                    class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-none rounded-l-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                    required>
                                <span onclick="togglePasswordVisibility('password_login')"
                                    class="inline-flex cursor-pointer items-center px-3 text-sm text-gray-900 bg-gray-200 border border-l-0 border-gray-300 rounded-r-md dark:bg-gray-600 dark:border-gray-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20"
                                        height="20" class="main-grid-item-icon" fill="none" stroke="currentColor"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <p id="forgotPassword" class="hidden" align="right">Lupa Password? <a
                                href="{{ route('forgot_password') }}" class="text-red-600 hover:underline">Setel Ulang</a>
                        </p>
                        <button type="submit"
                            class="w-full text-white bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-md px-5 py-2.5 text-center">Masuk</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="register-auth-modal" data-modal-backdrop="static" tabindex="-1" aria-hidden="true"
        class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative w-full max-w-5xl max-h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <button type="button"
                    class="close-btn absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                    data-modal-hide="register-auth-modal" id="closeModalReg">
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
                <div class="px-6 py-6 lg:px-8">
                    <h3 class="mb-4 text-xl font-medium text-gray-900 dark:text-white">Daftarkan Sekolah</h3>
                    <form class="space-y-6" action="{{ route('register') }}" method="POST"
                        onsubmit="disableForm(event)">
                        @csrf
                        <div class="grid md:grid-cols-2 gap-x-8 gap-y-6">
                            <div class="form-group">
                                <label for="admin"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama
                                    Operator (Admin) <span class="text-red-600 ml-1">(Wajib)</span></label>
                                <input type="text" name="admin" id="admin" maxlength="100"
                                    value="{{ old('admin') }}"
                                    class="@error('admin') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                    required>
                                @error('admin')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500 error-message"><span
                                            class="font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="name"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama
                                    Sekolah <span class="text-red-600 ml-1">(Wajib)</span></label>
                                <input type="text" name="name" id="name" maxlength="100"
                                    value="{{ old('name') }}"
                                    class="@error('name') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                    required>
                                @error('name')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500 error-message"><span
                                            class="font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="phone"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">No.
                                    Telp / HP <span class="text-red-600 ml-1">(Wajib)</span></label>
                                <input type="tel" name="phone" id="phone" maxlength="15"
                                    value="{{ old('phone') }}"
                                    class="@error('phone') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                    required>
                                @error('phone')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500 error-message"><span
                                            class="font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="email"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email <span
                                        class="text-red-600 ml-1">(Wajib)</span></label>
                                <input type="email" name="email" id="email" maxlength="100"
                                    value="{{ old('email') }}"
                                    class="@error('email') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                    required>
                                @error('email')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500 error-message"><span
                                            class="font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <div class="flex space-x-2">
                                    <label for="password"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Password <span
                                            class="text-red-600 ml-1">(Wajib)</span></label>
                                </div>
                                <div class="flex form-password">
                                    <input type="password" name="password" id="password" maxlength="255"
                                        class="@error('password') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-none rounded-l-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                        required>
                                    <span onclick="togglePasswordVisibility('password')"
                                        class="inline-flex cursor-pointer items-center px-3 text-sm text-gray-900 bg-gray-200 border border-l-0 border-gray-300 rounded-r-md dark:bg-gray-600 dark:border-gray-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20"
                                            height="20" class="main-grid-item-icon" fill="none"
                                            stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </span>
                                </div>
                                <p class="mt-2 text-xs text-gray-500">Min. 8 Karakter (Kombinasi
                                    Huruf, Angka, Huruf Besar, Huruf Kecil, Simbol)</p>
                                @error('password')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500 error-message"><span
                                            class="font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="password_confirmation"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Ulangi
                                    Password <span class="text-red-600 ml-1">(Wajib)</span></label>
                                <div class="flex form-password">
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        maxlength="255"
                                        class="@error('password_confirmation') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-none rounded-l-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                        required>
                                    <span onclick="togglePasswordVisibility('password_confirmation')"
                                        class="inline-flex cursor-pointer items-center px-3 text-sm text-gray-900 bg-gray-200 border border-l-0 border-gray-300 rounded-r-md dark:bg-gray-600 dark:border-gray-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20"
                                            height="20" class="main-grid-item-icon" fill="none"
                                            stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </span>
                                </div>
                                @error('password_confirmation')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500 error-message"><span
                                            class="font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="address"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Alamat Lengkap
                                Sekolah <span class="text-red-600 ml-1">(Wajib)</span></label>
                            <textarea id="address" name="address" rows="3"
                                class="@error('address') border-rose-500 @enderror block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-slate-500 focus:border-slate-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>{{ old('address') }}</textarea>
                            @error('address')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-500 error-message"><span
                                        class="font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex items-center">
                            <input id="aggrement" type="checkbox" name="aggrement" value="1"
                                class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
                                required>
                            <label for="aggrement" class="ml-3 text-sm font-medium text-gray-900 dark:text-gray-300">Saya
                                menyetujui <a href="{{ route('tos') }}" target="_blank"
                                    class="text-blue-600 dark:text-blue-500 hover:underline">Syarat dan Ketentuan</a> yang
                                berlaku</label>
                        </div>
                        <button type="submit"
                            class="w-full md:w-36 text-white bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-md px-5 py-2.5 text-center">Daftar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script>
        let removeElement = document.getElementById("error-msg");
        let emailElement = document.getElementById("email_login");

        function setElement(level, value, display) {
            document.getElementById("email-input").textContent = level;
            document.getElementById("level").value = value;
            document.getElementById("forgotPassword").style.display = display;
        }

        function getInputForm(form) {
            emailElement.value = null;
            emailElement.classList.remove("border-rose-500");
            if (removeElement) {
                removeElement.remove();
            }
            switch (form) {
                case 'NIP':
                    setElement('NIP', 'teacher', 'none');
                    break;
                case 'NIS':
                    setElement('NIS', 'student', 'none');
                    break;

                default:
                    setElement('Email', 'school', 'block');
                    break;
            }
        }

        @error('email_login')
            let popup_modal = 'login-auth-modal';
            let id_modal = 'closeModalLogin';
        @enderror

        @error('level_admin')
            setElement('Email', 'school', 'block');
        @enderror

        @error('level_teacher')
            setElement('NIP', 'teacher', 'none');
        @enderror

        @error('level_student')
            setElement('NIS', 'student', 'none');
        @enderror

        @error('input_error')
            let popup_modal = 'register-auth-modal';
            let id_modal = 'closeModalReg';
        @enderror
    </script>
@endsection
