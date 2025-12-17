@extends('home.layout')

@section('home_content')
    <section class="text-center">
        <p class="text-black font-bold text-3xl">Verifikasi Akun</p>
        <p class="mt-10 mb-2 text-lg">untuk menggunakan Aplikasi, pastikan verifikasi Email (Akun) yang telah Anda daftarkan.</p>
        <p class="text-lg">Silahkan Cek Inbox/Spam/Promotion/Social Email anda.</p>
        <p class="mt-8 mb-5 text-lg">belum mendapatkan Email Verifikasi?</p>
        <a href="{{ route('resend_verif') }}" class="px-4 py-2 text-lg font-medium text-white rounded-lg bg-black hover:bg-gray-900 focus:ring-4 focus:ring-gray-300">Kirim Ulang Email Verifikasi</a>
    </section>
@endsection