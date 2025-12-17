@extends('home.layout')

@section('home_content')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 p-4">
        @if (isAdmin())
            <div class="p-4 bg-white border border-gray-200 rounded-2xl shadow-lg space-y-5">
                <p class="text-base font-semibold tracking-tight text-black" align="center">Total Guru</p>
                <p class="text-4xl font-semibold tracking-tight text-black" align="center">{{ $totalTeacher }}</p>
                <p align="center">
                    <a href="{{ url('list_teacher') }}"
                        class="inline-flex items-center px-2 py-1 text-sm font-medium text-center text-white bg-red-700 rounded-lg hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300">Detail
                        <svg aria-hidden="true" class="w-4 h-4 ml-2 -mr-1" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg></a>
                </p>
            </div>
        @endif

        <div class="p-4 bg-white border border-gray-200 rounded-2xl shadow-lg space-y-5">
            <p class="text-base font-semibold tracking-tight text-black" align="center">Total Siswa</p>
            <p class="text-4xl font-semibold tracking-tight text-black" align="center">{{ $totalStudent }}</p>
            <p align="center">
                <a href="{{ url('list_student') }}"
                    class="inline-flex items-center px-2 py-1 text-sm font-medium text-center text-white bg-red-700 rounded-lg hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300">Detail
                    <svg aria-hidden="true" class="w-4 h-4 ml-2 -mr-1" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg></a>
            </p>
        </div>

        <div class="p-4 bg-white border border-gray-200 rounded-2xl shadow-lg space-y-5">
            <p class="text-base font-semibold tracking-tight text-black" align="center">Total Ruang Kelas</p>
            <p class="text-4xl font-semibold tracking-tight text-black" align="center">{{ $totalClassroom }}</p>
            <p align="center">
                <a href="{{ url('classroom') }}"
                    class="inline-flex items-center px-2 py-1 text-sm font-medium text-center text-white bg-red-700 rounded-lg hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300">Detail
                    <svg aria-hidden="true" class="w-4 h-4 ml-2 -mr-1" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg></a>
            </p>
        </div>

        <div class="p-4 bg-white border border-gray-200 rounded-2xl shadow-lg space-y-5">
            <p class="text-base font-semibold tracking-tight text-black" align="center">Total Mata Pelajaran</p>
            <p class="text-4xl font-semibold tracking-tight text-black" align="center">{{ $totalStudy }}</p>
            <p align="center">
                <a href="{{ url('study') }}"
                    class="inline-flex items-center px-2 py-1 text-sm font-medium text-center text-white bg-red-700 rounded-lg hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300">Detail
                    <svg aria-hidden="true" class="w-4 h-4 ml-2 -mr-1" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg></a>
            </p>
        </div>

        <div class="p-4 bg-white border border-gray-200 rounded-2xl shadow-lg space-y-5">
            <p class="text-base font-semibold tracking-tight text-black" align="center">Total Soal</p>
            <p class="text-4xl font-semibold tracking-tight text-black" align="center">{{ $totalQuestionList }}</p>
            <p align="center">
                <a href="{{ url('list_question') }}"
                    class="inline-flex items-center px-2 py-1 text-sm font-medium text-center text-white bg-red-700 rounded-lg hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300">Detail
                    <svg aria-hidden="true" class="w-4 h-4 ml-2 -mr-1" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg></a>
            </p>
        </div>

        <div class="p-4 bg-white border border-gray-200 rounded-2xl shadow-lg space-y-5">
            <p class="text-base font-semibold tracking-tight text-black" align="center">Total Paket Soal</p>
            <p class="text-4xl font-semibold tracking-tight text-black" align="center">{{ $totalQuestionGroup }}</p>
            <p align="center">
                <a href="{{ url('question_group') }}"
                    class="inline-flex items-center px-2 py-1 text-sm font-medium text-center text-white bg-red-700 rounded-lg hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300">Detail
                    <svg aria-hidden="true" class="w-4 h-4 ml-2 -mr-1" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg></a>
            </p>
        </div>

        <div class="p-4 bg-white border border-gray-200 rounded-2xl shadow-lg space-y-5">
            <p class="text-base font-semibold tracking-tight text-black" align="center">Total Paket Ujian</p>
            <p class="text-4xl font-semibold tracking-tight text-black" align="center">{{ $totalExam }}</p>
            <p align="center">
                <a href="{{ url('exam/list') }}"
                    class="inline-flex items-center px-2 py-1 text-sm font-medium text-center text-white bg-red-700 rounded-lg hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300">Detail
                    <svg aria-hidden="true" class="w-4 h-4 ml-2 -mr-1" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg></a>
            </p>
        </div>

        <div class="p-4 bg-white border border-gray-200 rounded-2xl shadow-lg space-y-5">
            <p class="text-base font-semibold tracking-tight text-black" align="center">Total Ujian</p>
            <p class="text-4xl font-semibold tracking-tight text-black" align="center">{{ $totalExamTest }}</p>
            <p align="center">
                <a href="{{ url('exam/test') }}"
                    class="inline-flex items-center px-2 py-1 text-sm font-medium text-center text-white bg-red-700 rounded-lg hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300">Detail
                    <svg aria-hidden="true" class="w-4 h-4 ml-2 -mr-1" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg></a>
            </p>
        </div>
    </div>
@endsection
