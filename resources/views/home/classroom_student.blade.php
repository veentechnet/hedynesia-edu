@extends('home.layout')

@section('home_content')
    <section>
        <div class="flex-row items-center justify-between p-4 space-y-3 sm:flex sm:space-y-0 sm:space-x-4">
            <p class="mr-3 font-semibold text-xl">Daftar Kelas Siswa</p>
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
                            NIS
                        </th>
                        <th scope="col">
                            Nama Siswa
                        </th>
                        <th scope="col">
                            Nama Kelas
                        </th>
                        <th scope="col">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($studentClassroom as $no => $sc)
                        <tr>
                            <td scope="row">
                                {{ $sc->student->nis }}
                            </td>
                            <td scope="row">
                                {{ $sc->student->name }}
                            </td>
                            <td scope="row">
                                {{ $sc->classroom->name }}
                            </td>
                            <td>
                                <form action="{{ url('remove_student_classroom/' . $sc->id) }}" method="POST"
                                    onsubmit="confirmDelete(event)">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        class="block px-4 py-2 hover:bg-gray-100 text-red-600 font-medium text-left w-full"
                                        type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <div id="add-modal" data-modal-backdrop="static" tabindex="-1" aria-hidden="true"
        class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative w-full max-w-3xl max-h-full">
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
                    <h3 class="mb-4 text-xl font-medium text-gray-900 dark:text-white">Tambah Ruang Kelas</h3>
                    <form class="space-y-6" action="{{ route('add_student_classroom') }}" method="POST"
                        onsubmit="disableForm(event)">
                        @csrf
                        <div class="form-group">
                            <label for="classroom"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Pilih
                                Kelas <span class="text-red-600 ml-1">(Wajib)</span></label>
                            <select required multiple="multiple" style="width: 100%"
                                class="select-multi bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                id="classroom" name="classroom[]">
                                @foreach ($classroom as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Bisa Pilih
                                Lebih dari 1 Kelas</p>
                        </div>
                        <div class="form-group">
                            <label for="student"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Pilih
                                Siswa <span class="text-red-600 ml-1">(Wajib)</span></label>
                            <select required multiple="multiple" style="width: 100%"
                                class="select-multi bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                id="student" name="student[]">
                                @foreach ($student as $stu)
                                    <option value="{{ $stu->id }}">{{ $stu->nis }} - {{ $stu->name }}</option>
                                @endforeach
                            </select>
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Bisa Pilih
                                Lebih dari 1 Siswa</p>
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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.select-multi').select2();
        });
    </script>
@endsection
