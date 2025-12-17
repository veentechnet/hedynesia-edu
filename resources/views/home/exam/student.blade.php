@extends('home.layout')

@section('home_content')
    <div class="p-4 mt-5">
        <p class="mr-3 font-semibold text-xl mb-5">Daftar Ujian</p>
        <table class="w-full display">
            <thead>
                <tr>
                    <th scope="col">
                        Kode Ujian
                    </th>
                    <th scope="col">
                        Kode Paket Ujian
                    </th>
                    <th scope="col">
                        Kode Paket Soal
                    </th>
                    <th scope="col">
                        Nama Paket Soal
                    </th>
                    <th scope="col">
                        Penguji
                    </th>
                    <th scope="col">
                        Waktu
                    </th>
                    <th scope="col">
                        Poin Minimum
                    </th>
                    <th scope="col">
                        Poin Didapat
                    </th>
                    <th scope="col">
                        Status
                    </th>
                    <th scope="col">
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($examStudent as $no => $quiz)
                    <tr>
                        <td scope="row">
                            {{ $quiz->exam_test->code }}
                        </td>
                        <td scope="row">
                            {{ $quiz->exam->code }}
                        </td>
                        <td scope="row">
                            {{ $quiz->exam->question_group->code }}
                        </td>
                        <td scope="row">
                            {{ $quiz->exam->question_group->title }}
                        </td>
                        <td scope="row">
                            {{ $quiz->exam_test->teacher->name }}
                        </td>
                        <td scope="row">
                            {{ date('d/m/Y H:i:s', strtotime($quiz->exam_test->started_at)) }} -
                            {{ date('d/m/Y H:i:s', strtotime($quiz->exam_test->finished_at)) }}
                        </td>
                        <td>{{ $quiz->exam->score_minimum }}</td>
                        <td>
                            {{ isset($quiz->total_score) ? $quiz->total_score : 0 }}
                        </td>
                        <td>
                            @isset($quiz->status)
                                @if ($quiz->total_score >= $quiz->exam->score_minimum)
                                    <span
                                        class="bg-green-100 text-green-800 text-base font-medium px-2.5 py-0.5 rounded">Lulus</span>
                                @else
                                    <span
                                        class="bg-red-100 text-red-800 text-base font-medium px-2.5 py-0.5 rounded">Remidi</span>
                                @endif
                            @else
                                @if (
                                    $currentTime >= date('Y-m-d H:i:s', strtotime($quiz->exam_test->started_at)) &&
                                        $currentTime <= date('Y-m-d H:i:s', strtotime($quiz->exam_test->finished_at)))
                                    <span
                                        class="bg-yellow-100 text-yellow-800 text-base font-medium px-2.5 py-0.5 rounded">Belum
                                        Diselesaikan</span>
                                @else
                                    @if ($currentTime >= date('Y-m-d H:i:s', strtotime($quiz->exam_test->finished_at)))
                                        <span
                                            class="bg-red-100 text-red-800 text-base font-medium px-2.5 py-0.5 rounded">Remidi</span>
                                    @else
                                        <span class="bg-blue-100 text-blue-800 text-base font-medium px-2.5 py-0.5 rounded">Akan
                                            Datang</span>
                                    @endif
                                @endif
                            @endisset
                        </td>
                        <td>
                            @isset($quiz->status)
                                @if ($currentTime > date('Y-m-d H:i:s', strtotime($quiz->exam_test->finished_at)))
                                    <a href="{{ url('/exam/test/question/' . $quiz->exam_id . '/' . $quiz->exam_test_id . '/' . Auth::guard('student')->user()->id . '/' . $quiz->id) }}"
                                        type="button"
                                        class="text-white bg-black btn-sm hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-4 py-2 text-center">Detail</a>
                                @else
                                    -
                                @endif
                            @else
                                @if (
                                    $currentTime >= date('Y-m-d H:i:s', strtotime($quiz->exam_test->started_at)) &&
                                        $currentTime <= date('Y-m-d H:i:s', strtotime($quiz->exam_test->finished_at)))
                                    <a href="{{ url('/exam/student/question/' . $quiz->exam_id . '/' . $quiz->exam_test_id) }}"
                                        type="button" onclick="confirmExam(event);"
                                        class="text-white bg-green-700 btn-sm hover:bg-green-900 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-4 py-2 text-center">Mulai
                                        Ujian</a>
                                @else
                                    @if ($currentTime >= date('Y-m-d H:i:s', strtotime($quiz->exam_test->finished_at)))
                                        <a href="{{ url('/exam/test/question/' . $quiz->exam_id . '/' . $quiz->exam_test_id . '/' . Auth::guard('student')->user()->id . '/' . $quiz->id) }}"
                                            type="button"
                                            class="text-white bg-black btn-sm hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-4 py-2 text-center">Detail</a>
                                    @else
                                        -
                                    @endif
                                @endif
                            @endisset
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
