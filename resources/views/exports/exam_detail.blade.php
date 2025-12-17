<html>
<table>
    <tr>
        <td><b>Kode Ujian</b></td>
        <td>{{ $exam->code }}</td>
        <td><b>Guru/Pengawas</b></td>
        <td>{{ $exam->teacher->name }}</td>
        @if ($currentTime >= date('Y-m-d H:i:s', strtotime($exam->finished_at)))
            <td><b>Total Lulus</b></td>
            <td>{{ $totalPassed }}</td>
        @endif
    </tr>
    <tr>
        <td><b>Kode Paket Ujian</b></td>
        <td>{{ $exam->exam->code }}</td>
        <td><b>Ruang Kelas</b></td>
        <td>{{ $exam->classroom->name }}</td>
        @if ($currentTime >= date('Y-m-d H:i:s', strtotime($exam->finished_at)))
            <td><b>Total Remidi</b></td>
            <td>{{ $totalFailed + $totalNull }}</td>
        @endif
    </tr>
    <tr>
        <td><b>Kode Paket Soal</b></td>
        <td>{{ $exam->exam->question_group->code }}</td>
        <td><b>Poin Minimum</b></td>
        <td>{{ $exam->exam->score_minimum }}</td>
    </tr>
    <tr>
        <td><b>Nama Paket Soal</b></td>
        <td>{{ $exam->exam->question_group->title }}</td>
        <td><b>Waktu</b></td>
        <td>{{ date('d/m/Y H:i:s', strtotime($exam->started_at)) }} -
            {{ date('d/m/Y H:i:s', strtotime($exam->finished_at)) }}</td>
    </tr>
</table>
<table>
    <thead>
        <tr>
            <th><b>NIS Siswa</b></th>
            <th><b>Nama Siswa</b></th>
            <th><b>Poin</b></th>
            <th><b>Status</b></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($items as $item)
            <tr>
                <td>{{ $item->student->nis }}</td>
                <td>{{ $item->student->name }}</td>
                <td>{{ isset($item->total_score) ? $item->total_score : 0 }}</td>
                <td>
                    @isset($item->status)
                        @if ($item->total_score >= $item->exam->score_minimum)
                            Lulus
                        @else
                            Remidi
                        @endif
                    @else
                        @if (
                            $currentTime >= date('Y-m-d H:i:s', strtotime($item->exam_test->started_at)) &&
                                $currentTime <= date('Y-m-d H:i:s', strtotime($item->exam_test->finished_at)))
                            Belum Diselesaikan
                        @else
                            @if ($currentTime >= date('Y-m-d H:i:s', strtotime($item->exam_test->finished_at)))
                                Remidi
                            @else
                                Belum Diselesaikan
                            @endif
                        @endif
                    @endisset
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

</html>
