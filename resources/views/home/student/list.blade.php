@extends('home.layout')

@section('home_content')
    <div class="flex-row items-center justify-between p-4 space-y-3 sm:flex sm:space-y-0 sm:space-x-4">
        <p class="mr-3 font-semibold text-xl">Daftar Siswa</p>
        <div class="flex space-x-5">
            <button id="dropdownDefaultButton" data-dropdown-toggle="dropdownPage"
                class="text-white bg-black hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-base px-4 py-2.5 text-center inline-flex items-center"
                type="button">Kelola <svg class="w-4 h-4 ml-2" aria-hidden="true" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg></button>
            <div id="dropdownPage" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44">
                <ul class="py-2 text-sm text-gray-700" aria-labelledby="dropdownDefaultButton">
                    <li>
                        <a href="#" data-modal-target="add-modal" data-modal-toggle="add-modal"
                            class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Tambah</a>
                    </li>
                    <li>
                        <a href="{{ url('student_classroom') }}"
                            class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Tambah
                            Kelas</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="p-4 mt-5 overflow-auto">
        <table class="w-full display">
            <thead>
                <tr>
                    <th scope="col">
                        NIS
                    </th>
                    <th scope="col">
                        Nama
                    </th>
                    <th scope="col">
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $no => $student)
                    <tr>
                        <td class="px-6 py-4">
                            {{ $student->nis }}
                        </td>
                        <td scope="row">
                            {{ $student->name }}
                        </td>
                        <td>
                            <button id="dropdownMenuIconButton{{ $no }}"
                                data-dropdown-toggle="dropdownDots{{ $no }}"
                                class="inline-flex bg-transparent items-center p-2 text-sm font-medium text-center text-gray-900 rounded-lg hover:bg-gray-100 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50 dark:bg-gray-800 dark:hover:bg-gray-700 dark:focus:ring-gray-600"
                                type="button">
                                <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z">
                                    </path>
                                </svg>
                            </button>
                            <div id="dropdownDots{{ $no }}"
                                class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44 dark:bg-gray-700 dark:divide-gray-600">
                                <ul class="py-2 text-sm text-gray-700 dark:text-gray-200"
                                    aria-labelledby="dropdownMenuIconButton">
                                    <li>
                                        <a href="#" data-modal-target="edit-profile-modal"
                                            data-modal-toggle="edit-profile-modal"
                                            onclick="showEditModalProfile('nis_edit', 'name_edit', '{{ $student->nis }}', '{{ $student->name }}', '{{ url('edit_student/' . $student->id . '/profile') }}')"
                                            class="block px-4 py-2 hover:bg-gray-100 text-gray-600 font-medium">Edit
                                            Profil</a>
                                    </li>
                                    <li>
                                        <a href="#" data-modal-target="edit-pwd-modal"
                                            data-modal-toggle="edit-pwd-modal"
                                            onclick="showPwdModalProfile('{{ url('edit_student/' . $student->id . '/pwd') }}')"
                                            class="block px-4 py-2 hover:bg-gray-100 text-gray-600 font-medium">Ganti
                                            Password</a>
                                    </li>
                                    <li>
                                        <form action="{{ url('remove_student/' . $student->id) }}" method="POST"
                                            onsubmit="confirmDelete(event)">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                class="block px-4 py-2 hover:bg-gray-100 text-red-600 font-medium text-left w-full"
                                                type="submit">Hapus</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div id="add-modal" data-modal-backdrop="static" tabindex="-1" aria-hidden="true"
        class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative w-full max-w-2xl max-h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <button type="button"
                    class="close-btn absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                    data-modal-hide="add-modal" id="closeModalAdd">
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
                <div class="px-6 py-6 lg:px-8">
                    <h3 class="mb-4 text-xl font-medium text-gray-900 dark:text-white">Tambah Siswa</h3>
                    <form class="space-y-6" action="{{ route('register_student') }}" method="POST"
                        onsubmit="disableForm(event)">
                        @csrf
                        <div class="grid md:grid-cols-2 gap-x-8 gap-y-6">
                            <div class="form-group">
                                <label for="nis"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">NIS <span
                                        class="text-red-600 ml-1">(Wajib)</span></label>
                                <input type="text" name="nis" id="nis" maxlength="50"
                                    value="{{ old('nis') }}"
                                    class="@error('nis') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                    required>
                                @error('nis')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500 error-message"><span
                                            class="font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="name"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama <span
                                        class="text-red-600 ml-1">(Wajib)</span></label>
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
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Min. 8 Karakter (Kombinasi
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
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Min. 8 Karakter (Kombinasi
                                    Huruf, Angka, Huruf Besar, Huruf Kecil, Simbol)</p>
                                @error('password_confirmation')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500 error-message"><span
                                            class="font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <button type="submit"
                            class="w-full text-white bg-black hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-md px-5 py-2.5 text-center dark:hover:bg-black dark:focus:ring-blue-800">Tambah</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="edit-profile-modal" data-modal-backdrop="static" tabindex="-1" aria-hidden="true"
        class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative w-full max-w-2xl max-h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <button type="button"
                    class="close-btn absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                    data-modal-hide="edit-profile-modal" id="closeModalEditProfile">
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
                <div class="px-6 py-6 lg:px-8">
                    <h3 class="mb-4 text-xl font-medium text-gray-900 dark:text-white">Edit Profil Siswa</h3>
                    <form class="space-y-6" action="#" id="form-edit-profile" method="POST"
                        onsubmit="disableForm(event)">
                        @csrf
                        @method('PATCH')
                        <div class="grid md:grid-cols-2 gap-x-8 gap-y-6">
                            <div class="form-group">
                                <label for="nis_edit"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">NIS <span
                                        class="text-red-600 ml-1">(Wajib)</span></label>
                                <input type="text" name="nis" id="nis_edit" maxlength="50"
                                    value="{{ old('nis') }}"
                                    class="@error('nis') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                    required>
                                @error('nis')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500 error-message"><span
                                            class="font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="name_edit"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama <span
                                        class="text-red-600 ml-1">(Wajib)</span></label>
                                <input type="text" name="name" id="name_edit" maxlength="100"
                                    value="{{ old('name') }}"
                                    class="@error('name') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                    required>
                                @error('name')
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
    </div>

    <div id="edit-pwd-modal" data-modal-backdrop="static" tabindex="-1" aria-hidden="true"
        class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative w-full max-w-2xl max-h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <button type="button"
                    class="close-btn absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                    data-modal-hide="edit-pwd-modal" id="closeModalEditPwd">
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
                <div class="px-6 py-6 lg:px-8">
                    <h3 class="mb-4 text-xl font-medium text-gray-900 dark:text-white">Ganti Password Siswa</h3>
                    <form class="space-y-6" action="#" id="form-edit-pwd" method="POST"
                        onsubmit="disableForm(event)">
                        @csrf
                        @method('PATCH')
                        <div class="grid md:grid-cols-2 gap-x-8 gap-y-6">
                            <div class="form-group">
                                <div class="flex space-x-2">
                                    <label for="password_edit"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Password <span
                                            class="text-red-600 ml-1">(Wajib)</span></label>
                                </div>
                                <div class="flex form-password">
                                    <input type="password" name="password" id="password_edit" maxlength="255"
                                        class="@error('password_edit') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-none rounded-l-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                        required>
                                    <span onclick="togglePasswordVisibility('password_edit')"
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
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Min. 8 Karakter (Kombinasi
                                    Huruf, Angka, Huruf Besar, Huruf Kecil, Simbol)</p>
                                @error('password')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500 error-message"><span
                                            class="font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="password_confirmation_edit"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Ulangi
                                    Password <span class="text-red-600 ml-1">(Wajib)</span></label>
                                <div class="flex form-password">
                                    <input type="password" name="password_confirmation" id="password_confirmation_edit"
                                        maxlength="255"
                                        class="@error('password_confirmation') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-none rounded-l-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                        required>
                                    <span onclick="togglePasswordVisibility('password_confirmation_edit')"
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
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Min. 8 Karakter (Kombinasi
                                    Huruf, Angka, Huruf Besar, Huruf Kecil, Simbol)</p>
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
    </div>
@endsection

@section('javascript')
    <script>
        @error('input_error')
            let popup_modal = 'add-modal';
            let id_modal = 'closeModalAdd';
        @enderror

        function showEditModalProfile(input1, input2, value1, value2, url) {
            document.getElementById(input1).value = value1;
            document.getElementById(input2).value = value2;
            document.getElementById('form-edit-profile').action = url;
        }

        function showPwdModalProfile(url) {
            document.getElementById('form-edit-pwd').action = url;
            const modal_close_element = document.querySelectorAll('.error-message');

            modal_close_element.forEach(function(element) {
                element.remove();
            });
        }
    </script>
@endsection
