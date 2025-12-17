@extends('home.layout')

@section('home_content')
    <section>
        <div class="flex-row items-center justify-between p-4 space-y-3 sm:flex sm:space-y-0 sm:space-x-4">
            <p class="mr-3 font-semibold text-xl">Daftar Paket Soal</p>
            <button type="button" data-modal-target="add-modal" data-modal-toggle="add-modal"
                class="flex items-center justify-center px-4 py-2 text-lg font-medium text-white rounded-lg bg-black hover:bg-gray-900 focus:ring-4 focus:ring-gray-300">
                Tambah
            </button>
        </div>
        <div class="p-4 mt-5 overflow-auto">
            <table class="w-full display">
                <thead>
                    <tr>
                        <th scope="col">
                            Kode
                        </th>
                        <th scope="col">
                            Nama
                        </th>
                        <th scope="col">
                            Deskripsi
                        </th>
                        <th scope="col">
                            Jumlah Soal
                        </th>
                        <th scope="col">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($question_groups as $no => $question)
                        <tr>
                            <td scope="row">
                                {{ $question->code }}
                            </td>
                            <td scope="row">
                                {{ $question->title }}
                            </td>
                            <td scope="row">
                                {{ isset($question->description) ? $question->description : '-' }}
                            </td>
                            <td scope="row">
                                {{ $question->question_list()->count() }}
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
                                            <a href="{{ url('detail_question_list_group/' . $question->id) }}"
                                                class="block px-4 py-2 hover:bg-gray-100 text-gray-600 font-medium">Tambahkan
                                                Soal</a>
                                        </li>
                                        <li>
                                            <a href="#" data-modal-target="edit-modal{{ $no }}"
                                                data-modal-toggle="edit-modal{{ $no }}"
                                                class="block px-4 py-2 hover:bg-gray-100 text-gray-600 font-medium">Edit</a>
                                        </li>
                                        <li>
                                            <form action="{{ url('remove_question_group/' . $question->id) }}"
                                                method="POST" onsubmit="confirmDelete(event)">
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

                        <div id="edit-modal{{ $no }}" tabindex="-1" aria-hidden="true"
                            class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
                            <div class="relative w-full max-w-md max-h-full">
                                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                                    <button type="button"
                                        class="close-btn absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                                        data-modal-hide="edit-modal{{ $no }}">
                                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd"
                                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="sr-only">Close modal</span>
                                    </button>
                                    <div class="px-6 py-6 lg:px-8">
                                        <h3 class="mb-5 text-xl font-medium text-gray-900 dark:text-white">Edit Paket
                                            Soal
                                        </h3>
                                        <form class="space-y-6" action="{{ url('edit_question_group/' . $question->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <div class="form-group">
                                                <label for="title"
                                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama <span class="text-red-600 ml-1">(Wajib)</span></label>
                                                <input type="text" name="title" id="title" maxlength="100"
                                                    value="{{ $question->title }}"
                                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                                    required>
                                            </div>
                                            <div class="form-group my-6">
                                                <label for="code"
                                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kode <span class="text-red-600 ml-1">(Wajib)</span></label>
                                                <input type="text" name="code" id="code" maxlength="50"
                                                    value="{{ $question->code }}"
                                                    class="@error('code') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                                    required>
                                            </div>
                                            <div class="form-group">
                                                <label for="description"
                                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Deskripsi</label>
                                                <textarea id="description" name="description" rows="3"
                                                    class="@error('description') border-rose-500 @enderror block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-slate-500 focus:border-slate-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{{ $question->description }}</textarea>
                                            </div>
                                            <button type="submit"
                                                class="mt-6 w-full text-white bg-black hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-md px-5 py-2.5 text-center dark:hover:bg-black dark:focus:ring-blue-800">Simpan</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <div id="add-modal" data-modal-backdrop="static" tabindex="-1" aria-hidden="true"
        class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative w-full max-w-md max-h-full">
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
                    <h3 class="mb-4 text-xl font-medium text-gray-900 dark:text-white">Tambah Paket Soal</h3>
                    <form class="space-y-6" action="{{ route('add_question_group') }}" method="POST"
                        onsubmit="disableForm(event)">
                        @csrf
                        <div class="form-group">
                            <label for="title"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama <span class="text-red-600 ml-1">(Wajib)</span></label>
                            <input type="text" name="title" id="title" maxlength="100"
                                value="{{ old('title') }}"
                                class="@error('title') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                required>
                            @error('title')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-500 error-message"><span
                                        class="font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="code"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kode <span class="text-red-600 ml-1">(Wajib)</span></label>
                            <input type="text" name="code" id="code" maxlength="50"
                                value="{{ old('code') }}"
                                class="@error('code') border-rose-500 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                required>
                            @error('code')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-500 error-message"><span
                                        class="font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="description"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Deskripsi</label>
                            <textarea id="description" name="description" rows="3"
                                class="@error('description') border-rose-500 @enderror block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-slate-500 focus:border-slate-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-500 error-message"><span
                                        class="font-medium">{{ $message }}</p>
                            @enderror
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
    </script>
@endsection
