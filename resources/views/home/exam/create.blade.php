@extends('home.layout')

@section('home_content')
    <section>
        <div class="p-4">
            <h3 class="text-xl font-bold leading-tight tracking-tight text-gray-900">
                Buat Paket Ujian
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
                    <span class="font-semibold">Mohon Diperhatikan!</span> Sistem Nilai <span class="font-semibold">Poin
                        Minimum</span> dan <span class="font-semibold">Paket Soal</span> hanya bisa disimpan satu kali
                    (tidak bisa di edit/diganti) ketika pertama kali membuat Paket Ujian. Kenapa Sistem diberlakukan seperti
                    ini? Karena untuk mencegah terjadinya Data Error (Tidak Sesuai) ketika Paket Ujian telah digunakan dalam Ujian
                    maupun Ketidaksesuaian dalam bentuk Laporan
                </div>
            </div>
            <form class="space-y-6 w-full md:w-96" action="{{ route('save_exam') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="code" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kode <span
                            class="text-red-600 ml-1">(Wajib)</span></label>
                    <input type="text" name="code" id="code" maxlength="50"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                        required>
                </div>
                <div class="form-group">
                    <label for="score_minimum" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Poin
                        Minimum* <span class="text-red-600 ml-1">(Wajib)</span></label>
                    <input type="number" name="score_minimum" id="score_minimum" min="1"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                        required>
                </div>
                <div class="form-group">
                    <label for="quizes" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Pilih
                        Paket Soal* <span class="text-red-600 ml-1">(Wajib)</span></label>
                    <select required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                        id="quizes" name="quizes">
                        <option value="" selected disabled>Pilih Paket</option>
                        @foreach ($question_by_group as $quiz)
                            <option value="{{ $quiz->id }}" data-score={{ $quiz->total_default_score }}>
                                {{ $quiz->code . ' - ' . $quiz->title }}</option>
                        @endforeach
                    </select>
                </div>
                <p class="text-sm font-medium text-gray-900 dark:text-white">Poin Maximum : <span id="total_score">0</span>
                </p>
                <button type="submit"
                    class="w-full text-white bg-black hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-md px-5 py-2.5 text-center dark:hover:bg-black dark:focus:ring-blue-800">Simpan</button>
            </form>
        </div>
    </section>
@endsection

@section('javascript')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"
        integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#quizes').select2({
                placeholder: "Pilih Paket Soal",
                allowClear: true,
            });

            // $('#quizes').select2();

            // $('#questions').change(function() {
            //     let sum = 0;
            //     $('#questions option:selected').each(function() {
            //         var optionValue = parseFloat($(this).data('score'));
            //         if (!isNaN(optionValue)) {
            //             sum += optionValue;
            //         }
            //     });
            //     $('#total_score').html(sum);
            // });

            $('#quizes').change(function() {
                let sum = 0;
                $('#quizes option:selected').each(function() {
                    var optionValue = parseFloat($(this).data('score'));
                    if (!isNaN(optionValue)) {
                        sum += optionValue;
                    }
                });
                $('#total_score').html(sum);
                $('#score_minimum').attr('max', sum);
            });
        });
    </script>
    <script>
        $(function() {
            $('.date_ranges').daterangepicker({
                singleDatePicker: true,
                timePicker: true,
                showDropdowns: true,
                startDate: moment().startOf('hour'),
                endDate: moment().startOf('hour').add(24, 'hour'),
                timePicker24Hour: true,
                locale: {
                    format: 'YYYY-MM-DD HH:mm:ss'
                }
            });
        });
    </script>
@endsection
