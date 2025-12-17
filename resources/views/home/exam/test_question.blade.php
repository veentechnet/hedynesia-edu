@extends('home.layout')

@section('home_content')
    <div class="p-4">
        <div class="mb-10 grid md:grid-cols-2 gap-y-2">
            <div class="space-y-2">
                <p class="text-lg">NIS Siswa: <span class="font-semibold">{{ $student->nis }}</span></p>
                <p class="text-lg">Nama Siswa: <span class="font-semibold">{{ $student->name }}</span></p>
                <p class="text-lg">Status: <span class="font-semibold">
                        @isset($test->status)
                            @switch($test->status)
                                @case('passed')
                                    <span class="bg-green-100 text-green-800 px-2.5 py-0.5 rounded">Lulus</span>
                                @break

                                @case('failed')
                                    <span class="bg-red-100 text-red-800 px-2.5 py-0.5 rounded">Remidi</span>
                                @break
                            @endswitch
                        @else
                            <span class="bg-red-100 text-red-800 px-2.5 py-0.5 rounded">Remidi</span>
                        @endisset
                    </span>
                </p>
            </div>
            <div class="space-y-2">
                <p class="text-lg">Poin Didapat: <span
                        class="font-semibold">{{ isset($test->total_score) ? $test->total_score : 0 }}</span></p>
                <p class="text-lg">Poin Minimum: <span class="font-semibold">{{ $test->exam->score_minimum }}</span></p>
            </div>
        </div>
        <div class="space-y-10">
            @foreach ($exams as $no => $exam)
                <div class="block p-6 bg-white border border-gray-200 rounded-lg shadow">
                    <div class="text-base flex">
                        <div>{{ $no + 1 }}.</div>
                        <div class="ml-2">{!! $exam->question->question !!}</div>
                    </div>
                    <div class="form-group mt-5">
                        <div class="flex flex-col space-y-6">
                            <div class="flex items-center">
                                <label for="pg-a{{ $no }}"
                                    class="ml-2 text-base font-medium text-gray-900 dark:text-gray-300 flex">A.
                                    <div class="ml-2">{!! $exam->question->answer_a !!}</div>
                                </label>
                            </div>
                            <div class="flex items-center">
                                <label for="pg-b{{ $no }}"
                                    class="ml-2 text-base font-medium text-gray-900 dark:text-gray-300 flex">B.
                                    <div class="ml-2">{!! $exam->question->answer_b !!}</div>
                                </label>
                            </div>
                            <div class="flex items-center">
                                <label for="pg-c{{ $no }}"
                                    class="ml-2 text-base font-medium text-gray-900 dark:text-gray-300 flex">C.
                                    <div class="ml-2">{!! $exam->question->answer_c !!}</div>
                                </label>
                            </div>
                            <div class="flex items-center">
                                <label for="pg-d{{ $no }}"
                                    class="ml-2 text-base font-medium text-gray-900 dark:text-gray-300 flex">D.
                                    <div class="ml-2">{!! $exam->question->answer_d !!}</div>
                                </label>
                            </div>
                            <div class="flex items-center">
                                <label for="pg-e{{ $no }}"
                                    class="ml-2 text-base font-medium text-gray-900 dark:text-gray-300 flex">E.
                                    <div class="ml-2">{!! $exam->question->answer_e !!}</div>
                                </label>
                            </div>
                        </div>
                    </div>
                    <hr class="h-px my-8 bg-gray-200 border-0 dark:bg-gray-700">
                    <p class="text-base">Jawaban Siswa</p>
                    <p class="text-lg font-semibold mt-2">
                        @isset($exam->answer)
                            <span
                                class="@if ($exam->answer === $exam->question->answer_right) bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif px-5 py-0.5 rounded">{{ $exam->answer }}</span>
                        @else
                            <span class="bg-yellow-100 text-yellow-800 px-5 py-0.5 rounded">Tidak
                                Dijawab</span>
                        @endisset
                    </p>
                    <p class="text-base mt-3">Jawaban yang Benar</p>
                    <p class="text-lg font-semibold">{{ $exam->question->answer_right }}</p>
                    <hr class="h-px my-8 bg-gray-200 border-0 dark:bg-gray-700">
                    <p class="text-base">Poin: <span
                            class="text-lg font-semibold">{{ isset($exam->score) ? $exam->score : 0 }}</span></p>
                </div>
            @endforeach
        </div>
    </div>
@endsection
