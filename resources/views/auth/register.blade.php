@extends('app')

@section('content')
    <section>
        <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto">
            <h1 class="text-3xl font-bold leading-tight tracking-tight text-gray-900">
                Computer Based Test
            </h1>
            <h2 class="text-xl font-medium leading-tight tracking-tight text-gray-900">
                By Hedynesia
            </h2>
            <div class="w-full bg-gradient-to-b from-white to-transparent rounded-xl border-0 shadow-lg mt-0 max-w-3xl">
                <div class="p-8">
                    <h3 class="text-xl font-bold leading-tight tracking-tight text-gray-900 mb-2">
                        Buat Akun Baru
                    </h3>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-10">
                        Sudah punya Akun? <a href="{{ url('/') }}"
                            class="font-bold text-blue-600 hover:underline dark:text-primary-500">Login Disini</a></p>
                    <form class="space-y-6" action="{{ route('register') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-2 gap-x-8 gap-y-6">
                            <div class="form-group">
                                <label for="admin"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama
                                    Admin (Operator)</label>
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
                                    Sekolah</label>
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
                                    Telp / HP</label>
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
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email</label>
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
                        <div class="form-group">
                            <label for="address"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Alamat Lengkap
                                Sekolah</label>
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
                                menyetujui <a href="#"
                                    class="text-blue-600 dark:text-blue-500 hover:underline">Syarat dan Ketentuan</a> yang
                                berlaku</label>
                        </div>
                        <button type="submit"
                            class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-md px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Daftar</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
