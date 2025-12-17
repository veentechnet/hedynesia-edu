@extends('home.layout')

@section('home_content')
    <div class="p-4">
        <div class="mb-10 grid md:grid-cols-3 gap-y-2">
            <div class="space-y-2">
                <p class="text-lg">Kode Ujian: <span class="font-semibold">{{ $exam->code }}</span></p>
                <p class="text-lg">Kode Paket Ujian: <span class="font-semibold">{{ $exam->exam->code }}</span></p>
                <p class="text-lg">Kode Paket Soal: <span class="font-semibold">{{ $exam->exam->question_group->code }}</span>
                </p>
                <p class="text-lg">Nama Paket Soal: <span
                        class="font-semibold">{{ $exam->exam->question_group->title }}</span></p>
                <p class="text-lg">Waktu: <span
                        class="font-semibold">{{ date('d/m/Y H:i:s', strtotime($exam->started_at)) }} WIB
                        - {{ date('d/m/Y H:i:s', strtotime($exam->finished_at)) }} WIB</span></p>
            </div>
            <div class="space-y-2">
                <p class="text-lg">Guru/Pengawas: <span class="font-semibold">{{ $exam->teacher->name }}</span></p>
                <p class="text-lg">Ruang Kelas: <span class="font-semibold">{{ $exam->classroom->name }}</span></p>
                <p class="text-lg">Poin Minimum: <span class="font-semibold">{{ $exam->exam->score_minimum }}</span></p>
            </div>
            @if ($currentTime >= date('Y-m-d H:i:s', strtotime($exam->finished_at)))
                <div class="space-y-2">
                    <p class="text-lg">Total Lulus: <span class="font-semibold">{{ $totalPassed }}</span></p>
                    <p class="text-lg">Total Remidi: <span class="font-semibold">{{ $totalFailed + $totalNull }}</span></p>
                </div>
            @endif
        </div>
        <div class="mb-10">
            <a href="{{ url('export/excel/exam_detail/' . $exam->id . '/' . $exam->exam_id) }}"
                class="px-4 py-2 text-base font-medium text-white rounded-lg bg-green-700 hover:bg-green-900 focus:ring-4 focus:ring-green-300">
                Cetak Excel
            </a>
        </div>
        <div class="overflow-auto">
            <table class="w-full display">
                <thead>
                    <tr>
                        <th scope="col">
                            NIS Siswa
                        </th>
                        <th scope="col">
                            Nama Siswa
                        </th>
                        <th scope="col">
                            Poin
                        </th>
                        <th scope="col">
                            Status
                        </th>
                        <th scope="col">
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($exams as $no => $ez)
                        <tr>
                            <td scope="row">
                                {{ $ez->student->nis }}
                            </td>
                            <td scope="row">
                                {{ $ez->student->name }}
                            </td>
                            <td scope="row">
                                {{ isset($ez->total_score) ? $ez->total_score : 0 }}
                            </td>
                            <td scope="row">
                                @isset($ez->status)
                                    @if ($ez->total_score >= $ez->exam->score_minimum)
                                        <span
                                            class="bg-green-100 text-green-800 text-base font-medium px-2.5 py-0.5 rounded">Lulus</span>
                                    @else
                                        <span
                                            class="bg-red-100 text-red-800 text-base font-medium px-2.5 py-0.5 rounded">Remidi</span>
                                    @endif
                                @else
                                    @if (
                                        $currentTime >= date('Y-m-d H:i:s', strtotime($ez->exam_test->started_at)) &&
                                            $currentTime <= date('Y-m-d H:i:s', strtotime($ez->exam_test->finished_at)))
                                        <span
                                            class="bg-yellow-100 text-yellow-800 text-base font-medium px-2.5 py-0.5 rounded">Belum
                                            Diselesaikan</span>
                                    @else
                                        @if ($currentTime >= date('Y-m-d H:i:s', strtotime($ez->exam_test->finished_at)))
                                            <span
                                                class="bg-red-100 text-red-800 text-base font-medium px-2.5 py-0.5 rounded">Remidi</span>
                                        @else
                                            <span
                                                class="bg-yellow-100 text-yellow-800 text-base font-medium px-2.5 py-0.5 rounded">Belum
                                                Diselesaikan</span>
                                        @endif
                                    @endif
                                @endisset
                            </td>
                            <td>
                                @isset($ez->status)
                                    <a class="px-4 py-2 text-sm font-medium text-white rounded-lg bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300"
                                        href="{{ url('/exam/test/question/' . $ez->exam_id . '/' . $ez->exam_test_id . '/' . $ez->student_id . '/' . $ez->id) }}">Detail</a>
                                @else
                                    @if (
                                        $currentTime >= date('Y-m-d H:i:s', strtotime($ez->exam_test->started_at)) &&
                                            $currentTime <= date('Y-m-d H:i:s', strtotime($ez->exam_test->finished_at)))
                                        -
                                    @else
                                        @if ($currentTime >= date('Y-m-d H:i:s', strtotime($ez->exam_test->finished_at)))
                                            <a class="px-4 py-2 text-sm font-medium text-white rounded-lg bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300"
                                                href="{{ url('/exam/test/question/' . $ez->exam_id . '/' . $ez->exam_test_id . '/' . $ez->student_id . '/' . $ez->id) }}">Detail</a>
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
    </div>
@endsection
