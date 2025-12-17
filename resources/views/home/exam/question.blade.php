@extends('app')

@section('content')
    <p class="text-xl fixed bg-white w-full shadow-lg p-5" align="center">Sisa Waktu<br /><span id="countdown"></span></p>
    <div class="p-8 pt-36">
        <div class="flex p-4 mb-4 text-sm text-yellow-800 rounded-lg bg-yellow-50 dark:bg-gray-800 dark:text-yellow-400"
            role="alert">
            <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20"
                xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd"
                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                    clip-rule="evenodd"></path>
            </svg>
            <span class="sr-only">Danger</span>
            <div>
                <span class="font-medium text-base">Ujian akan dianggap selesai, Jika:</span>
                <ul class="mt-1.5 ml-2 list-disc list-inside text-base">
                    <li>Menekan Tombol 'Submit'</li>
                    <li>Waktu Telah Habis</li>
                    <li>Mengganti Tab/Window Browser</li>
                </ul>
            </div>
        </div>
        <form action="{{ url('/exam/submit/' . $exam . '/' . $exam_test) }}" method="post" id="submitForm">
            @csrf
            <div class="space-y-6">
                @foreach ($exams as $no => $exam)
                    <div class="block p-6 bg-white border border-gray-200 rounded-lg shadow">
                        <input type="hidden" name="quiz_id[]" value="{{ $exam->id }}">
                        {{-- <input type="hidden" name="quiz_type[]" value="{{ $exam->question->type }}"> --}}
                        <div class="text-base flex">
                            <div>{{ $no + 1 }}.</div>
                            <div class="ml-2">{!! $exam->question->question !!}</div>
                        </div>
                        <div class="form-group mt-5">
                            <div class="flex flex-col space-y-6">
                                <div class="flex items-center">
                                    <input id="pg-a{{ $no }}" type="radio" value="A"
                                        name="answer[{{ $no }}]"
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                    <label for="pg-a{{ $no }}"
                                        class="ml-2 text-base font-medium text-gray-900 dark:text-gray-300 flex">A.
                                        <div class="ml-2">{!! $exam->question->answer_a !!}</div>
                                    </label>
                                </div>
                                <div class="flex items-center">
                                    <input id="pg-b{{ $no }}" type="radio" value="B"
                                        name="answer[{{ $no }}]"
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                    <label for="pg-b{{ $no }}"
                                        class="ml-2 text-base font-medium text-gray-900 dark:text-gray-300 flex">B.
                                        <div class="ml-2">{!! $exam->question->answer_b !!}</div>
                                    </label>
                                </div>
                                <div class="flex items-center">
                                    <input id="pg-c{{ $no }}" type="radio" value="C"
                                        name="answer[{{ $no }}]"
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                    <label for="pg-c{{ $no }}"
                                        class="ml-2 text-base font-medium text-gray-900 dark:text-gray-300 flex">C.
                                        <div class="ml-2">{!! $exam->question->answer_c !!}</div>
                                    </label>
                                </div>
                                <div class="flex items-center">
                                    <input id="pg-d{{ $no }}" type="radio" value="D"
                                        name="answer[{{ $no }}]"
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                    <label for="pg-d{{ $no }}"
                                        class="ml-2 text-base font-medium text-gray-900 dark:text-gray-300 flex">D.
                                        <div class="ml-2">{!! $exam->question->answer_d !!}</div>
                                    </label>
                                </div>
                                <div class="flex items-center">
                                    <input id="pg-e{{ $no }}" type="radio" value="E"
                                        name="answer[{{ $no }}]"
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                    <label for="pg-e{{ $no }}"
                                        class="ml-2 text-base font-medium text-gray-900 dark:text-gray-300 flex">E.
                                        <div class="ml-2">{!! $exam->question->answer_e !!}</div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                <button type="submit"
                    class="text-white bg-black hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-md px-5 py-2.5 text-center dark:hover:bg-black dark:focus:ring-blue-800">Submit</button>
            </div>
        </form>
    </div>
@endsection

@section('javascript')
    <script>
        window.addEventListener('DOMContentLoaded', function() {
            let startedAt = new Date(
                '{{ $quiz->started_at }}');
            let finishedAt = new Date(
                '{{ $quiz->finished_at }}');

            let countdownInterval = setInterval(updateCountdown, 1000);

            function updateCountdown() {
                let currentTime = new Date();
                let remainingTime = finishedAt - currentTime;

                if (remainingTime <= 0) {
                    clearInterval(countdownInterval);
                    document.getElementById('countdown').innerHTML = 'Waktu telah Habis!';
                    document.getElementById('submitForm').submit();
                } else {
                    let hours = Math.floor((remainingTime % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    let minutes = Math.floor((remainingTime % (1000 * 60 * 60)) / (1000 * 60));
                    let seconds = Math.floor((remainingTime % (1000 * 60)) / 1000);

                    hours = padNumber(hours);
                    minutes = padNumber(minutes);
                    seconds = padNumber(seconds);

                    document.getElementById('countdown').innerHTML = hours + ' : ' + minutes + ' : ' + seconds;
                }
            }
        });

        function padNumber(number) {
            return number < 10 ? '0' + number : number;
        }

        history.pushState(null, null, location.href);
        window.onpopstate = function() {
            history.go(1);
        };

        window.addEventListener('blur', function() {
            document.getElementById('submitForm').submit();
        });
    </script>
@endsection
