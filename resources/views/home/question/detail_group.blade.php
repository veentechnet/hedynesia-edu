@extends('home.layout')

@section('home_content')
    <section>
        <div class="p-4">
            <h3 class="text-xl font-bold leading-tight tracking-tight text-gray-900">
                Tambahkan Soal
            </h3>
            <div class="flex p-4 my-6 text-sm text-yellow-800 border border-yellow-300 rounded-lg bg-yellow-50 dark:bg-gray-800 dark:text-yellow-300 dark:border-yellow-800"
                role="alert">
                <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                        clip-rule="evenodd"></path>
                </svg>
                <span class="sr-only">Info</span>
                <div class="text-base">
                    <span class="font-semibold">Mohon Diperhatikan!</span> Sistem <span class="font-semibold">Kode
                        Soal</span> hanya bisa disimpan satu kali (tidak bisa di edit/diganti) ketika pertama kali membuat
                    Paket Soal. Kenapa Sistem diberlakukan seperti ini? Karena untuk mencegah terjadinya Data Error (Tidak
                    Sesuai) ketika Paket Soal telah digunakan dalam Ujian maupun Ketidaksesuaian dalam bentuk Laporan
                </div>
            </div>
            @if (count($listGroup) === 0)
                <form class="space-y-6" action="{{ url('edit_question_list_group/' . $question_group_id) }}" method="POST">
                    @csrf
            @endif
            <div class="form-group w-full md:w-1/3">
                <label for="questions" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Pilih
                    Kode Soal* @if (count($listGroup) === 0)
                        <span class="text-red-600 ml-1">(Wajib)</span>
                    @endif
                </label>
                <select
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    id="questions" name="questions[]" multiple="multiple" @if (count($listGroup) > 0) disabled @endif
                    required>
                    @foreach ($questions as $quiz)
                        <option value="{{ $quiz->id }}" @if (in_array($quiz->id, $listGroup)) selected @endif>
                            {{ $quiz->code }}</option>
                    @endforeach
                </select>
            </div>
            @if (count($listGroup) === 0)
                <button type="submit"
                    class="text-white bg-black hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-md px-5 py-2.5 text-center dark:hover:bg-black dark:focus:ring-blue-800">Simpan</button>
                </form>
            @endif
        </div>
    </section>
@endsection

@section('javascript')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"
        integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#questions').select2({
                placeholder: "Pilih Soal",
                allowClear: true,
            });
        });
    </script>
@endsection
