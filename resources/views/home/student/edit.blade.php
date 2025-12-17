@extends('home.layout')

@section('home_content')
    <section>
        <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto">
            <div class="w-full bg-gradient-to-b from-white to-transparent rounded-xl border-0 shadow-lg mt-0 max-w-3xl">
                <div class="p-8">
                    <h3 class="text-xl font-bold leading-tight tracking-tight text-gray-900 mb-2">
                        Edit Data Diri Siswa
                    </h3>
                    <form class="space-y-6" action="{{ url('edit_student/' . $student->id . '/profile') }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="grid grid-cols-2 gap-x-8 gap-y-6">
                            <div class="form-group">
                                <label for="name"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama
                                    Siswa</label>
                                <input type="text" name="name" id="name" maxlength="100"
                                    value="{{ $student->name }}"
                                    class="@error('name') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                    required>
                                @error('name')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500 error-message"><span
                                            class="font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="nis"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">NIP</label>
                                <input type="text" name="nis" id="nis" maxlength="50"
                                    value="{{ $student->nis }}"
                                    class="@error('nis') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                    required>
                                @error('nis')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500 error-message"><span
                                            class="font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <button type="submit"
                            class="w-full text-white bg-black hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-md px-5 py-2.5 text-center dark:hover:bg-black dark:focus:ring-blue-800">Simpan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto">
            <div class="w-full bg-gradient-to-b from-white to-transparent rounded-xl border-0 shadow-lg mt-0 max-w-3xl">
                <div class="p-8">
                    <h3 class="text-xl font-bold leading-tight tracking-tight text-gray-900 mb-2">
                        Edit Password Siswa
                    </h3>
                    <form class="space-y-6" action="{{ url('edit_student/' . $student->id . '/pwd') }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="grid grid-cols-2 gap-x-8 gap-y-6">
                            <div class="form-group">
                                <div class="flex space-x-2">
                                    <label for="password"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Password</label>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18"
                                        data-tooltip-target="tooltip-password" class="cursor-pointer" height="18"
                                        class="main-grid-item-icon" fill="none" stroke="currentColor"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <circle cx="12" cy="12" r="10" />
                                        <line x1="12" x2="12" y1="8" y2="12" />
                                        <line x1="12" x2="12.01" y1="16" y2="16" />
                                    </svg>

                                </div>
                                <div class="flex form-password">
                                    <input type="password" name="password" id="password" maxlength="255"
                                        class="@error('password') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-none rounded-l-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                        required>
                                    <span onclick="togglePasswordVisibility('password')"
                                        class="inline-flex cursor-pointer items-center px-3 text-sm text-gray-900 bg-gray-200 border border-l-0 border-gray-300 rounded-r-md dark:bg-gray-600 dark:text-gray-400 dark:border-gray-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20"
                                            height="20" class="main-grid-item-icon" fill="none" stroke="currentColor"
                                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </span>
                                </div>
                                <div id="tooltip-password" role="tooltip"
                                    class="absolute z-10 invisible inline-block px-3 py-2 text-sm font-medium text-white transition-opacity duration-300 bg-gray-900 rounded-lg shadow-sm opacity-0 tooltip dark:bg-gray-700">
                                    Min. 8 Karakter (Kombinasi
                                    Huruf, Angka, Huruf Besar, Huruf Kecil, Simbol)
                                    <div class="tooltip-arrow" data-popper-arrow></div>
                                </div>
                                @error('password')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500 error-message"><span
                                            class="font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="password_confirmation"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Ulangi
                                    Password</label>
                                <div class="flex form-password">
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        maxlength="255"
                                        class="@error('password_confirmation') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-none rounded-l-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                        required>
                                    <span onclick="togglePasswordVisibility('password_confirmation')"
                                        class="inline-flex cursor-pointer items-center px-3 text-sm text-gray-900 bg-gray-200 border border-l-0 border-gray-300 rounded-r-md dark:bg-gray-600 dark:text-gray-400 dark:border-gray-600">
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
                        <button type="submit"
                            class="w-full text-white bg-black hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-md px-5 py-2.5 text-center dark:hover:bg-black dark:focus:ring-blue-800">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
