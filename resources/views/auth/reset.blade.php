@extends('app')

@section('content')
    <section class="bg-white">
        <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto md:h-screen lg:py-0">
            <div class="w-full p-6 bg-white rounded-lg shadow md:mt-0 sm:max-w-md sm:p-8">
                <p class="text-xl font-medium mb-16" align="center">Setel Ulang Password <br/> Akun Admin (Operator)</p>
                <form action="{{ url('reset_pwd/' . $token_reset) }}" method="post">
                    @csrf
                    <input type="hidden" name="email" value="{{ $school->email }}" required />
                    <div class="form-group">
                        <div class="flex space-x-2">
                            <label for="password"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Password</label>
                        </div>
                        <div class="flex form-password">
                            <input type="password" name="password" id="password" maxlength="255"
                                class="@error('password') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-none rounded-l-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                required>
                            <span onclick="togglePasswordVisibility('password')"
                                class="inline-flex cursor-pointer items-center px-3 text-sm text-gray-900 bg-gray-200 border border-l-0 border-gray-300 rounded-r-md dark:bg-gray-600 dark:border-gray-600">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20"
                                    class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="2">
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
                    <div class="form-group mt-8">
                        <label for="password_confirmation"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Ulangi
                            Password</label>
                        <div class="flex form-password">
                            <input type="password" name="password_confirmation" id="password_confirmation" maxlength="255"
                                class="@error('password_confirmation') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-none rounded-l-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                required>
                            <span onclick="togglePasswordVisibility('password_confirmation')"
                                class="inline-flex cursor-pointer items-center px-3 text-sm text-gray-900 bg-gray-200 border border-l-0 border-gray-300 rounded-r-md dark:bg-gray-600 dark:border-gray-600">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20"
                                    class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="2">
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
                    <button type="submit"
                        class="w-full mt-8 text-white bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-md px-5 py-2.5 text-center">Submit</button>
                </form>
            </div>
            <p class="text-sm mt-5" align="center">Hedynesia Edu</p>
        </div>
    </section>
@endsection
