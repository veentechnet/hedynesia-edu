@extends('app')

@section('content')
    <section class="bg-white">
        <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto md:h-screen lg:py-0">
            <div class="w-full p-6 bg-white rounded-lg shadow md:mt-0 sm:max-w-md sm:p-8">
                <p class="text-xl font-medium mb-16" align="center">Permintaan Setel Ulang Password <br /> Akun Admin
                    (Operator)</p>
                <form action="{{ route('request_password') }}" method="post">
                    @csrf
                    <div>
                        <label for="email" id="email-input"
                            class="block mb-2 text-base font-medium text-black dark:text-white">Masukkan Email</label>
                        <input type="email" name="email" id="email" maxlength="100" value="{{ old('email') }}"
                            autofocus
                            class="@error('email') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-black text-base rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5"
                            required>
                    </div>
                    @error('email')
                        <p class="mt-2 text-base text-red-600 dark:text-red-500 error-message" id="error-msg"><span
                                class="font-medium">{{ $message }}</p>
                    @enderror
                    <button type="submit"
                        class="w-full text-white bg-black mt-8 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-md px-5 py-2.5 text-center">Kirim</button>
                </form>
            </div>
            <p class="text-sm mt-5" align="center">Hedynesia Edu</p>
        </div>
    </section>
@endsection
