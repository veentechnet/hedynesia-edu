@extends('app')

@section('content')
    <div class="antialiased bg-gray-50">
        <nav
            class="bg-black text-white border-0 px-4 py-4 dark:bg-gray-800 dark:border-gray-700 fixed left-0 right-0 top-0 z-50">
            <div class="flex flex-wrap justify-between items-center">
                <div class="flex justify-start items-center">
                    <button data-drawer-target="drawer-navigation" data-drawer-toggle="drawer-navigation"
                        aria-controls="drawer-navigation"
                        class="p-2 mr-2 text-white rounded-lg cursor-pointer md:hidden hover:text-black hover:bg-white focus:bg-white dark:focus:bg-gray-700 focus:ring-2 focus:ring-gray-100 dark:focus:ring-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                        <svg aria-hidden="true" class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h6a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <svg aria-hidden="true" class="hidden w-6 h-6" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span class="sr-only">Toggle sidebar</span>
                    </button>
                    <a href="{{ url('/') }}" class="md:flex items-center justify-between mr-4 hidden">
                        <span class="self-center text-base font-semibold whitespace-nowrap">
                            @if (isAdmin())
                                {{ Auth::guard('school')->user()->name }}
                            @elseif(isTeacher())
                                {{ Auth::guard('teacher')->user()->name }}
                            @else
                                {{ Auth::guard('student')->user()->name }}
                            @endif
                        </span>
                    </a>
                </div>
                <div class="flex items-center lg:order-2">
                    <button type="button" class="flex mx-3 text-base" id="user-menu-button" aria-expanded="false"
                        data-dropdown-toggle="dropdown">
                        <span class="sr-only">Open user menu</span>
                        Pengaturan <svg aria-hidden="true" class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </button>
                    <div class="hidden z-50 my-4 w-56 text-base list-none bg-white divide-y divide-gray-100 shadow dark:bg-gray-700 dark:divide-gray-600 rounded-xl"
                        id="dropdown">
                        <div class="py-3 px-4">
                            @if (isAdmin())
                                <span
                                    class="block text-sm font-semibold text-black">{{ Auth::guard('school')->user()->name }}</span>
                                <span
                                    class="block text-sm text-black truncate">{{ Auth::guard('school')->user()->email }}</span>
                            @elseif(isTeacher())
                                <span
                                    class="block text-sm font-semibold text-black">{{ Auth::guard('teacher')->user()->name }}</span>
                                <span
                                    class="block text-sm text-black truncate">{{ Auth::guard('teacher')->user()->nip }}</span>
                            @else
                                <span
                                    class="block text-sm font-semibold text-black">{{ Auth::guard('student')->user()->name }}</span>
                                <span
                                    class="block text-sm text-black truncate">{{ Auth::guard('student')->user()->nis }}</span>
                            @endif
                        </div>
                        <ul class="py-1 text-gray-700" aria-labelledby="dropdown">
                            <li>
                                <a href="#"
                                    @if (isTeacher()) data-modal-target="edit-account-modal"
                                    data-modal-toggle="edit-account-modal"
                                    onclick="showEditModalAccount('nip_edit_account', 'name_edit_account', '{{ Auth::guard('teacher')->user()->nip }}', '{{ Auth::guard('teacher')->user()->name }}', '{{ url('edit_teacher/' . Auth::guard('teacher')->user()->id . '/profile') }}')"
                                    @elseif(isStudent())
                                    data-modal-target="edit-st-modal"
                                    data-modal-toggle="edit-st-modal"
                                    onclick="showEditModalSt('nis_edit_account', 'name_edit_account_st', '{{ Auth::guard('student')->user()->nis }}', '{{ Auth::guard('student')->user()->name }}', '{{ url('edit_student/' . Auth::guard('student')->user()->id . '/profile') }}')"
                                    @else
                                    data-modal-target="update-profile-modal"
                                    data-modal-toggle="update-profile-modal" @endif
                                    class="block py-2 px-4 text-sm text-black hover:bg-gray-200">Profil</a>
                            </li>
                            <li>
                                <a href="#"
                                    @if (isTeacher()) data-modal-target="edit-pwd-account-modal"
                                    data-modal-toggle="edit-pwd-account-modal"
                                    onclick="showPwdModalAccount('{{ url('edit_teacher/' . Auth::guard('teacher')->user()->id . '/pwd') }}')"
                                    @elseif(isStudent())
                                    data-modal-target="edit-pwd-account-modal"
                                    data-modal-toggle="edit-pwd-account-modal"
                                    onclick="showPwdModalAccount('{{ url('edit_student/' . Auth::guard('student')->user()->id . '/pwd') }}')"
                                    @else
                                    data-modal-target="update-pwd-account-modal"
                                    data-modal-toggle="update-pwd-account-modal" @endif
                                    class="block py-2 px-4 text-sm text-black hover:bg-gray-200">Ganti
                                    Password</a>
                            </li>
                        </ul>
                        <ul class="py-1 text-gray-700" aria-labelledby="dropdown">
                            <li>
                                <a href="{{ url('logout') }}"
                                    class="block py-2 px-4 text-sm text-black hover:bg-gray-200">Keluar</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <aside
            class="fixed z-40 top-0 left-0 w-56 h-screen pt-14 transition-transform -translate-x-full bg-black border-r border-gray-200 md:translate-x-0"
            aria-label="Sidenav" id="drawer-navigation">
            <div class="overflow-y-auto py-5 px-3 h-full bg-black text-white">
                <ul class="space-y-2">
                    @if (isAdmin() || isTeacher())
                        <li>
                            <a href="{{ url('/dashboard') }}"
                                class="flex items-center p-2 text-base font-medium @if (request()->is('dashboard')) bg-white text-black @else text-white @endif rounded-lg hover:bg-white hover:text-black group">
                                <span>Beranda</span>
                            </a>
                        </li>
                        <li>
                            <button type="button"
                                class="flex items-center p-2 w-full text-base font-medium text-white rounded-lg transition duration-75 group hover:bg-white hover:text-black dark:text-white dark:hover:bg-gray-700"
                                aria-controls="dropdown-pages" data-collapse-toggle="dropdown-pages">
                                <span class="flex-1 text-left whitespace-nowrap">Manajemen</span>
                                <svg aria-hidden="true" class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </button>
                            <ul id="dropdown-pages" class="@if (request()->is('dashboard') ||
                                    request()->is('list_question') ||
                                    request()->is('question_group') ||
                                    request()->is('add_question') ||
                                    request()->is('detail_question/*') ||
                                    request()->is('detail_question_list_group/*') ||
                                    request()->is('exam/*')) hidden @endif py-2 space-y-2">
                                @if (isAdmin())
                                    <li>
                                        <a href="{{ route('list_teacher') }}"
                                            class="@if (request()->is('list_teacher')) bg-white text-black @else text-white @endif flex items-center p-2 pl-11 w-full text-base font-medium rounded-lg transition duration-75 group hover:bg-white hover:text-black dark:text-white dark:hover:bg-gray-700">Guru</a>
                                    </li>
                                @endif
                                <li>
                                    <a href="{{ route('list_student') }}"
                                        class="@if (request()->is('list_student')) bg-white text-black @else text-white @endif flex items-center p-2 pl-11 w-full text-base font-medium rounded-lg transition duration-75 group hover:bg-white hover:text-black dark:text-white dark:hover:bg-gray-700">Siswa</a>
                                </li>
                                <li>
                                    <a href="{{ route('student_classroom') }}"
                                        class="@if (request()->is('student_classroom')) bg-white text-black @else text-white @endif flex items-center p-2 pl-11 w-full text-base font-medium rounded-lg transition duration-75 group hover:bg-white hover:text-black dark:text-white dark:hover:bg-gray-700">Kelas
                                        Siswa</a>
                                </li>
                                <li>
                                    <a href="{{ route('classroom') }}"
                                        class="@if (request()->is('classroom')) bg-white text-black @else text-white @endif flex items-center p-2 pl-11 w-full text-base font-medium rounded-lg transition duration-75 group hover:bg-white hover:text-black dark:text-white dark:hover:bg-gray-700">Ruang
                                        Kelas</a>
                                </li>
                                <li>
                                    <a href="{{ route('study') }}"
                                        class="@if (request()->is('study')) bg-white text-black @else text-white @endif flex items-center p-2 pl-11 w-full text-base font-medium rounded-lg transition duration-75 group hover:bg-white hover:text-black dark:text-white dark:hover:bg-gray-700">Mata
                                        Pelajaran</a>
                                </li>
                            </ul>
                        </li>
                    @endif
                    <li>
                        <button type="button"
                            class="flex items-center p-2 w-full text-base font-medium text-white rounded-lg transition duration-75 group hover:bg-white hover:text-black dark:text-white dark:hover:bg-gray-700"
                            aria-controls="dropdown-pages-quiz" data-collapse-toggle="dropdown-pages-quiz">
                            <span class="flex-1 text-left whitespace-nowrap">Test</span>
                            <svg aria-hidden="true" class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </button>
                        <ul id="dropdown-pages-quiz"
                            class="@if (request()->is('dashboard') ||
                                    request()->is('list_teacher') ||
                                    request()->is('list_student') ||
                                    request()->is('classroom') ||
                                    request()->is('student_classroom') ||
                                    request()->is('study')) hidden @endif py-2 space-y-2">
                            @if (isAdmin() || isTeacher())
                                <li>
                                    <a href="{{ route('list_question') }}"
                                        class="@if (request()->is('list_question') || request()->is('add_question') || request()->is('detail_question/*')) bg-white text-black @else text-white @endif flex items-center p-2 pl-11 w-full text-base font-medium rounded-lg transition duration-75 group hover:bg-white hover:text-black dark:text-white dark:hover:bg-gray-700">Soal</a>
                                </li>
                                <li>
                                    <a href="{{ route('question_group') }}"
                                        class="@if (request()->is('question_group') || request()->is('detail_question_list_group/*')) bg-white text-black @else text-white @endif flex items-center p-2 pl-11 w-full text-base font-medium rounded-lg transition duration-75 group hover:bg-white hover:text-black dark:text-white dark:hover:bg-gray-700">Paket
                                        Soal</a>
                                </li>
                                <li>
                                    <a href="{{ route('show_exam') }}"
                                        class="@if (request()->is('exam/list') || request()->is('exam/create') || request()->is('exam/detail/*')) bg-white text-black @else text-white @endif flex items-center p-2 pl-11 w-full text-base font-medium rounded-lg transition duration-75 group hover:bg-white hover:text-black dark:text-white dark:hover:bg-gray-700">Paket
                                        Ujian</a>
                                </li>
                            @endif
                            <li>
                                <a @if (isAdmin() || isTeacher()) href="{{ route('exam_test') }}" @else href="{{ route('exam_student') }}" @endif
                                    class="@if (request()->is('exam/test') || request()->is('exam/test/*') || request()->is('exam/student')) bg-white text-black @else text-white @endif flex items-center p-2 pl-11 w-full text-base font-medium rounded-lg transition duration-75 group hover:bg-white hover:text-black dark:text-white dark:hover:bg-gray-700">Ujian</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
            <div
                class="hidden absolute bottom-0 left-0 justify-center p-4 space-x-4 w-full lg:flex bg-black z-20 border-r border-gray-200">
                <div>
                    <p class="text-white text-xs text-center">Hedynesia Edu</p>
                    <p class="text-white text-xs text-center my-2">{{ env('APP_VERSION') }}</p>
                    <p class="text-white text-xs text-center">Copyright &copy; {{ date('Y') }} Hedynesia</p>
                </div>
            </div>
        </aside>

        <main class="p-4 md:ml-56 bg-white pt-20">
            @yield('home_content')

            <div class="lg:hidden flex p-4 my-10 text-sm text-yellow-800 border border-yellow-300 rounded-lg bg-yellow-50 dark:bg-gray-800 dark:text-yellow-300 dark:border-yellow-800"
                role="alert">
                <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor"
                    viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                        clip-rule="evenodd"></path>
                </svg>
                <span class="sr-only">Info</span>
                <div class="text-xs">
                    Demi menambah kenyamanan penggunaan, Gunakan Aplikasi di PC/Komputer/Laptop
                </div>
            </div>
        </main>

        @if (isTeacher() || isStudent())
            @if (isTeacher())
                <div id="edit-account-modal" data-modal-backdrop="static" tabindex="-1" aria-hidden="true"
                    class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
                    <div class="relative w-full max-w-2xl max-h-full">
                        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                            <button type="button"
                                class="close-btn absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                                data-modal-hide="edit-account-modal" id="closeModalEditAccount">
                                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span class="sr-only">Close modal</span>
                            </button>
                            <div class="px-6 py-6 lg:px-8">
                                <h3 class="mb-4 text-xl font-medium text-gray-900 dark:text-white">Edit Profil</h3>
                                <form class="space-y-6" action="#" id="form-edit-account" method="POST"
                                    onsubmit="disableForm(event)">
                                    @csrf
                                    @method('PATCH')
                                    <div class="grid md:grid-cols-2 gap-x-8 gap-y-6">
                                        <div class="form-group">
                                            <label for="nip_edit_account"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">NIP
                                                <span class="text-red-600 ml-1">(Wajib)</span></label>
                                            <input type="text" name="nip" id="nip_edit_account" maxlength="50"
                                                value="{{ old('nip') }}"
                                                class="@error('nip') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                                required>
                                            @error('nip')
                                                <p class="mt-2 text-sm text-red-600 dark:text-red-500 error-message"><span
                                                        class="font-medium">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="name_edit_account"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama
                                                <span class="text-red-600 ml-1">(Wajib)</span></label>
                                            <input type="text" name="name" id="name_edit_account" maxlength="100"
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
                                        class="w-full text-white bg-black hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-md px-5 py-2.5 text-center">Simpan</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if (isStudent())
                <div id="edit-st-modal" data-modal-backdrop="static" tabindex="-1" aria-hidden="true"
                    class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
                    <div class="relative w-full max-w-2xl max-h-full">
                        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                            <button type="button"
                                class="close-btn absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                                data-modal-hide="edit-st-modal" id="closeModalEditSt">
                                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span class="sr-only">Close modal</span>
                            </button>
                            <div class="px-6 py-6 lg:px-8">
                                <h3 class="mb-4 text-xl font-medium text-gray-900 dark:text-white">Edit Profil</h3>
                                <form class="space-y-6" action="#" id="form-edit-st" method="POST"
                                    onsubmit="disableForm(event)">
                                    @csrf
                                    @method('PATCH')
                                    <div class="grid md:grid-cols-2 gap-x-8 gap-y-6">
                                        <div class="form-group">
                                            <label for="nis_edit_account"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">NIP
                                                <span class="text-red-600 ml-1">(Wajib)</span></label>
                                            <input type="text" name="nis" id="nis_edit_account" maxlength="50"
                                                value="{{ old('nis') }}"
                                                class="@error('nis') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                                required>
                                            @error('nis')
                                                <p class="mt-2 text-sm text-red-600 dark:text-red-500 error-message"><span
                                                        class="font-medium">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="name_edit_account_st"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama
                                                <span class="text-red-600 ml-1">(Wajib)</span></label>
                                            <input type="text" name="name" id="name_edit_account_st"
                                                maxlength="100" value="{{ old('name') }}"
                                                class="@error('name') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                                required>
                                            @error('name')
                                                <p class="mt-2 text-sm text-red-600 dark:text-red-500 error-message"><span
                                                        class="font-medium">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                    <button type="submit"
                                        class="w-full text-white bg-black hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-md px-5 py-2.5 text-center">Simpan</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div id="edit-pwd-account-modal" data-modal-backdrop="static" tabindex="-1" aria-hidden="true"
                class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
                <div class="relative w-full max-w-2xl max-h-full">
                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                        <button type="button"
                            class="close-btn absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                            data-modal-hide="edit-pwd-account-modal" id="closeModalEditPwd">
                            <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                        <div class="px-6 py-6 lg:px-8">
                            <h3 class="mb-4 text-xl font-medium text-gray-900 dark:text-white">Ganti Password</h3>
                            <form class="space-y-6" action="#" id="form-edit-pwd-account" method="POST"
                                onsubmit="disableForm(event)">
                                @csrf
                                @method('PATCH')
                                <div class="grid md:grid-cols-2 gap-x-8 gap-y-6">
                                    <div class="form-group">
                                        <div class="flex space-x-2">
                                            <label for="password_edit"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Password
                                                <span class="text-red-600 ml-1">(Wajib)</span></label>
                                        </div>
                                        <div class="flex form-password">
                                            <input type="password" name="password" id="password_edit" maxlength="255"
                                                class="@error('password_edit') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-none rounded-l-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                                required>
                                            <span onclick="togglePasswordVisibility('password_edit')"
                                                class="inline-flex cursor-pointer items-center px-3 text-sm text-gray-900 bg-gray-200 border border-l-0 border-gray-300 rounded-r-md dark:bg-gray-600 dark:text-gray-400 dark:border-gray-600">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    width="20" height="20" class="main-grid-item-icon"
                                                    fill="none" stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2">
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
                                            <input type="password" name="password_confirmation"
                                                id="password_confirmation_edit" maxlength="255"
                                                class="@error('password_confirmation') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-none rounded-l-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                                required>
                                            <span onclick="togglePasswordVisibility('password_confirmation_edit')"
                                                class="inline-flex cursor-pointer items-center px-3 text-sm text-gray-900 bg-gray-200 border border-l-0 border-gray-300 rounded-r-md dark:bg-gray-600 dark:text-gray-400 dark:border-gray-600">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    width="20" height="20" class="main-grid-item-icon"
                                                    fill="none" stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2">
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
                                    class="w-full text-white bg-black hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-md px-5 py-2.5 text-center">Simpan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div id="update-pwd-account-modal" data-modal-backdrop="static" tabindex="-1" aria-hidden="true"
                class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
                <div class="relative w-full max-w-2xl max-h-full">
                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                        <button type="button"
                            class="close-btn absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                            data-modal-hide="update-pwd-account-modal" id="closeModalEditPwd">
                            <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                        <div class="px-6 py-6 lg:px-8">
                            <h3 class="mb-4 text-xl font-medium text-gray-900 dark:text-white">Ganti Password</h3>
                            <form class="space-y-6" action="{{ url('reset_password_user') }}" id="form-edit-pwd-account"
                                method="POST" onsubmit="disableForm(event)">
                                @csrf
                                @method('PATCH')
                                <div class="grid md:grid-cols-2 gap-x-8 gap-y-6">
                                    <div class="form-group">
                                        <div class="flex space-x-2">
                                            <label for="password_update"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Password
                                                <span class="text-red-600 ml-1">(Wajib)</span></label>
                                        </div>
                                        <div class="flex form-password">
                                            <input type="password" name="password" id="password_update" maxlength="255"
                                                class="@error('password_update') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-none rounded-l-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                                required>
                                            <span onclick="togglePasswordVisibility('password_update')"
                                                class="inline-flex cursor-pointer items-center px-3 text-sm text-gray-900 bg-gray-200 border border-l-0 border-gray-300 rounded-r-md dark:bg-gray-600 dark:text-gray-400 dark:border-gray-600">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    width="20" height="20" class="main-grid-item-icon"
                                                    fill="none" stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2">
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
                                        <label for="password_confirmation_update"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Ulangi
                                            Password <span class="text-red-600 ml-1">(Wajib)</span></label>
                                        <div class="flex form-password">
                                            <input type="password" name="password_confirmation"
                                                id="password_confirmation_update" maxlength="255"
                                                class="@error('password_confirmation') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-none rounded-l-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                                required>
                                            <span onclick="togglePasswordVisibility('password_confirmation_update')"
                                                class="inline-flex cursor-pointer items-center px-3 text-sm text-gray-900 bg-gray-200 border border-l-0 border-gray-300 rounded-r-md dark:bg-gray-600 dark:text-gray-400 dark:border-gray-600">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    width="20" height="20" class="main-grid-item-icon"
                                                    fill="none" stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2">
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
                                    class="w-full text-white bg-black hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-md px-5 py-2.5 text-center">Simpan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div id="update-profile-modal" data-modal-backdrop="static" tabindex="-1" aria-hidden="true"
                class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
                <div class="relative w-full max-w-5xl max-h-full">
                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                        <button type="button"
                            class="close-btn absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                            data-modal-hide="update-profile-modal" id="closeModalReg">
                            <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                        <div class="px-6 py-6 lg:px-8">
                            <h3 class="mb-4 text-xl font-medium text-gray-900 dark:text-white">Profil -
                                {{ Auth::guard('school')->user()->email }}</h3>
                            <form class="space-y-6" action="{{ url('update_profile_user') }}" method="POST"
                                onsubmit="disableForm(event)">
                                @csrf
                                @method('PATCH')
                                <div class="grid md:grid-cols-3 gap-x-8 gap-y-6">
                                    <div class="form-group">
                                        <label for="admin"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama
                                            Operator (Admin) <span class="text-red-600 ml-1">(Wajib)</span></label>
                                        <input type="text" name="admin" id="admin" maxlength="100"
                                            value="{{ Auth::guard('school')->user()->admin_name }}"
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
                                            value="{{ Auth::guard('school')->user()->name }}"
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
                                            value="{{ Auth::guard('school')->user()->phone_number }}"
                                            class="@error('phone') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                            required>
                                        @error('phone')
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
                                        required>{{ Auth::guard('school')->user()->address }}</textarea>
                                    @error('address')
                                        <p class="mt-2 text-sm text-red-600 dark:text-red-500 error-message"><span
                                                class="font-medium">{{ $message }}</p>
                                    @enderror
                                </div>
                                <button type="submit"
                                    class="w-full md:w-36 text-white bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-md px-5 py-2.5 text-center">Simpan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"
        integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.js"></script>
    <script>
        $.ajaxSetup({
            headers: {
                'CSRFToken': '{{ csrf_token() }}'
            }
        });

        $(document).ready(function() {
            $('table').DataTable({
                info: false,
                lengthChange: false,
                order: [],
            });
        });

        function confirmDelete(event) {
            event.preventDefault();

            Swal.fire({
                title: 'Anda Yakin Hapus Data?',
                text: "Data yang terkoneksi akan ikut terhapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#b80202',
                cancelButtonColor: 'black',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    event.target.submit();
                }
            });
        }

        function confirmExam(event) {
            event.preventDefault();

            Swal.fire({
                title: 'Anda Yakin Mulai Ujian?',
                text: "Jika anda telah memulai Ujian, maka halaman tidak bisa kembali hingga anda menyelesaikan Ujian dan Anda dilarang mengganti Tab/Window Browser selama ujian dilaksanakan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0802b8',
                cancelButtonColor: 'black',
                confirmButtonText: 'Mengerti, Mulai Sekarang',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = event.target.href;
                }
            });
        }

        @if (isTeacher() || isStudent())
            function showEditModalAccount(input1, input2, value1, value2, url) {
                document.getElementById(input1).value = value1;
                document.getElementById(input2).value = value2;
                document.getElementById('form-edit-account').action = url;
            }

            function showEditModalSt(input1, input2, value1, value2, url) {
                document.getElementById(input1).value = value1;
                document.getElementById(input2).value = value2;
                document.getElementById('form-edit-st').action = url;
            }

            function showPwdModalAccount(url) {
                document.getElementById('form-edit-pwd-account').action = url;
                const modal_close_element = document.querySelectorAll('.error-message');

                modal_close_element.forEach(function(element) {
                    element.remove();
                });
            }
        @endif
    </script>
@endsection
