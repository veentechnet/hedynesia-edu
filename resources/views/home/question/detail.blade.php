@extends('home.layout')

@section('home_content')
    <section>
        <div class="p-4">
            <h3 class="text-xl font-bold leading-tight tracking-tight text-gray-900">
                Detail Soal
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
                    <span class="font-semibold">Mohon Diperhatikan!</span> Sistem Nilai <span
                        class="font-semibold">Poin</span> dan <span class="font-semibold">Jawaban yang Benar</span> hanya
                    bisa disimpan satu kali (tidak bisa di edit/diganti) ketika pertama kali membuat Soal. Kenapa Sistem
                    diberlakukan seperti ini? Karena untuk mencegah terjadinya Data Error (Tidak Sesuai) ketika Soal telah
                    digunakan dalam Ujian maupun Ketidaksesuaian dalam bentuk Laporan
                </div>
            </div>
            <form class="space-y-6" action="{{ url('update_question/' . $question->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="space-y-6">
                    <div class="grid md:grid-cols-3 gap-x-8 gap-y-6">
                        <div class="form-group">
                            <label for="code" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kode
                                <span class="text-red-600 ml-1">(Wajib)</span></label>
                            <input type="text" name="code" id="code" maxlength="50" value="{{ $question->code }}"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                required>
                        </div>
                        <div class="form-group">
                            <label for="study_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Mata
                                Pelajaran <span class="text-red-600 ml-1">(Wajib)</span></label>
                            <select id="study_id" name="study_id" required
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                <option value="" disabled selected>Pilih Mata Pelajaran</option>
                                @foreach ($studies as $study)
                                    <option value="{{ $study->id }}" @if ($question->study_id == $study->id) selected @endif>
                                        {{ $study->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        {{-- Score --}}
                        <div class="form-group">
                            <label for="score"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Poin*</label>
                            {{-- <input type="number" name="score" id="score" value="{{ $question->default_score }}"
                                disabled
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-slate-500 focus:border-slate-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                required> --}}
                            <p class="mt-2 text-lg text-gray-900">{{ $question->default_score }}</p>
                        </div>
                    </div>
                    {{-- <div class="form-group">
                        <label for="question_type"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jenis
                            Soal</label>
                        <select id="question_type" name="question_type" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                            <option value="" disabled selected>Pilih Jenis</option>
                            <option value="multiple_choice" @if ($question->type == 'multiple_choice') selected @endif>
                                Pilihan Ganda</option>
                            <option value="essay" @if ($question->type == 'essay') selected @endif>Esai</option>
                        </select>
                    </div> --}}
                </div>
                <div class="space-y-6 col-span-2">
                    {{-- MC --}}
                    <div id="questionPG" class="@if ($question->type == 'essay') hidden @endif space-y-6">
                        <div class="form-group">
                            <label for="question"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Pertanyaan <span
                                    class="text-red-600 ml-1">(Wajib)</span></label>
                            <textarea id="question" name="question" rows="3"
                                class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-slate-500 focus:border-slate-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{!! $question->question !!}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="answer_a"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jawaban
                                A</label>
                            <textarea id="answer_a" name="answer_a" rows="3"
                                class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-slate-500 focus:border-slate-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{!! $question->answer_a !!}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="answer_b"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jawaban
                                B</label>
                            <textarea id="answer_b" name="answer_b" rows="3"
                                class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-slate-500 focus:border-slate-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{!! $question->answer_b !!}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="answer_c"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jawaban
                                C</label>
                            <textarea id="answer_c" name="answer_c" rows="3"
                                class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-slate-500 focus:border-slate-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{!! $question->answer_c !!}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="answer_d"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jawaban
                                D</label>
                            <textarea id="answer_d" name="answer_d" rows="3"
                                class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-slate-500 focus:border-slate-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{!! $question->answer_d !!}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="answer_e"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jawaban
                                E</label>
                            <textarea id="answer_e" name="answer_e" rows="3"
                                class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-slate-500 focus:border-slate-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{!! $question->answer_e !!}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jawaban
                                Benar*</label>
                            {{-- <div class="flex space-x-4">
                                <div class="flex items-center">
                                    <input id="pg-a" type="radio" value="A" name="answer_right" disabled
                                        @if ($question->answer_right == 'A') checked @endif
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                    <label for="pg-a"
                                        class="ml-2 text-base font-medium text-gray-900 dark:text-gray-300">A</label>
                                </div>
                                <div class="flex items-center">
                                    <input id="pg-b" type="radio" value="B" name="answer_right" disabled
                                        @if ($question->answer_right == 'B') checked @endif
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                    <label for="pg-b"
                                        class="ml-2 text-base font-medium text-gray-900 dark:text-gray-300">B</label>
                                </div>
                                <div class="flex items-center">
                                    <input id="pg-c" type="radio" value="C" name="answer_right" disabled
                                        @if ($question->answer_right == 'C') checked @endif
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                    <label for="pg-c"
                                        class="ml-2 text-base font-medium text-gray-900 dark:text-gray-300">C</label>
                                </div>
                                <div class="flex items-center">
                                    <input id="pg-d" type="radio" value="D" name="answer_right" disabled
                                        @if ($question->answer_right == 'D') checked @endif
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                    <label for="pg-d"
                                        class="ml-2 text-base font-medium text-gray-900 dark:text-gray-300">D</label>
                                </div>
                                <div class="flex items-center">
                                    <input id="pg-e" type="radio" value="E" name="answer_right" disabled
                                        @if ($question->answer_right == 'E') checked @endif
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                    <label for="pg-e"
                                        class="ml-2 text-base font-medium text-gray-900 dark:text-gray-300">E</label>
                                </div>
                            </div> --}}
                            <p class="mt-2 text-lg text-gray-900">{{ $question->answer_right }}</p>
                        </div>
                    </div>
                    {{-- Essay --}}
                    {{-- <div id="questionEssay" class="@if ($question->type == 'multiple_choice') hidden @endif space-y-6">
                        <div class="form-group">
                            <label for="question_essay"
                                class="block mb-2 text-base font-medium text-gray-900 dark:text-white">Pertanyaan
                                Esai</label>
                            <textarea id="question_essay" name="question_essay" rows="3"
                                class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-slate-500 focus:border-slate-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{!! $question->question !!}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="answer_essay"
                                class="block mb-2 text-base font-medium text-gray-900 dark:text-white">Jawaban Esai</label>
                            <textarea id="answer_essay" name="answer_essay" rows="3"
                                class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-slate-500 focus:border-slate-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{!! $question->answer_essay !!}</textarea>
                        </div>
                    </div> --}}
                </div>
                <button type="submit"
                    class="text-white bg-black hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-base px-5 py-2.5 text-center dark:hover:bg-black dark:focus:ring-blue-800">Simpan</button>
            </form>
        </div>
    </section>
@endsection

@section('javascript')
    <script src="https://cdn.tiny.cloud/1/1azf99d75b7iizt177uw7dozp0uh993olo553vuzo76w35v1/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: 'textarea',
            plugins: 'preview importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap pagebreak nonbreaking anchor insertdatetime advlist lists wordcount help charmap quickbars emoticons',
            editimage_cors_hosts: ['picsum.photos'],
            menubar: 'file edit view insert format tools table help',
            toolbar: 'undo redo | bold italic underline strikethrough | fontfamily fontsize blocks | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile quickimage media template link anchor codesample | ltr rtl',
            image_advtab: true,
            height: 300,
            image_caption: true,
            quickbars_selection_toolbar: 'bold italic | quicklink h2 h3 blockquote quickimage quicktable',
            noneditable_class: 'mceNonEditable',
            toolbar_mode: 'sliding',
            contextmenu: 'link image table',
            content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }'
        });
    </script>
    {{-- <script>
        let question_type = document.getElementById("question_type");
        let questionPG = document.getElementById("questionPG");
        let questionEssay = document.getElementById("questionEssay");

        question_type.addEventListener("change", function() {
            console.log(question_type.value)
            if (question_type.value === "multiple_choice") {
                questionPG.classList.remove("hidden");
                questionPG.classList.add("block");
                questionEssay.classList.remove("block");
                questionEssay.classList.add("hidden");
            } else {
                questionEssay.classList.remove("hidden");
                questionEssay.classList.add("block");
                questionPG.classList.remove("block");
                questionPG.classList.add("hidden");
            }
        });
    </script> --}}
@endsection
