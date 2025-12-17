@extends('home.layout')

@section('home_content')
    <div class="flex-row items-center justify-between p-4 space-y-3 sm:flex sm:space-y-0 sm:space-x-4">
        <p class="mr-3 font-semibold text-xl">Daftar Paket Ujian</p>
        <a type="button" href="{{ route('create_exam') }}"
            class="flex items-center justify-center px-4 py-2 text-lg font-medium text-white rounded-lg bg-black hover:bg-gray-900 focus:ring-4 focus:ring-gray-300">
            Tambah
        </a>
    </div>
    <div class="p-4 mt-5 overflow-auto">
        <table class="w-full display">
            <thead>
                <tr>
                    <th scope="col">
                        Kode
                    </th>
                    <th scope="col">
                        Poin Minimum
                    </th>
                    <th scope="col">
                        Poin Maksimum
                    </th>
                    <th scope="col">
                        Paket Soal
                    </th>
                    <th scope="col">
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($exams as $no => $exam)
                    <tr>
                        <td scope="row">
                            {{ $exam->code }}
                        </td>
                        <td scope="row">
                            {{ $exam->score_minimum }}
                        </td>
                        <td scope="row">
                            {{ $exam->score_target }}
                        </td>
                        <td scope="row">
                            {{ $exam->question_group->code . ' - ' . $exam->question_group->title }}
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
                                        <a href="{{ url('exam/detail/' . $exam->id) }}"
                                            class="block px-4 py-2 hover:bg-gray-100 text-gray-600 font-medium">Edit</a>
                                    </li>
                                    <li>
                                        <form action="{{ url('remove_exam/' . $exam->id) }}" method="POST"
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
@endsection
