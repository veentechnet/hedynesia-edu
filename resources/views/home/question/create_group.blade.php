@extends('home.layout')

@section('home_content')
    <section>
        <div class="w-full bg-gradient-to-b from-white to-transparent rounded-xl border-0 shadow-lg mt-0 max-w-3xl">
            <div class="p-8">
                <h3 class="text-xl font-bold leading-tight tracking-tight text-gray-900 mb-2">
                    Tambahkan Soal
                </h3>
                <form class="space-y-6" action="{{ url('store_question_list_group/' . $question_group_id) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="questions" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Pilih
                            Kode Soal</label>
                        <select
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            id="questions" name="questions[]" multiple="multiple">
                            @foreach ($questions as $quiz)
                                <option value="{{ $quiz->id }}">{{ $quiz->code }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit"
                        class="w-full text-white bg-black hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-md px-5 py-2.5 text-center dark:hover:bg-black dark:focus:ring-blue-800">Simpan</button>
                </form>
            </div>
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
