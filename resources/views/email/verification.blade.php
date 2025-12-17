<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        a {
            text-decoration: none !important;
        }

        .black-button {
            background-color: #000;
            color: #fff !important;
            padding: 1rem 1.5rem;
            border-radius: 0.75rem;
            border: none;
            font-size: 1rem;
            cursor: pointer;
        }

        .black-button:hover {
            background-color: #333;
        }

        .my-3 {
            margin-top: 2rem;
            margin-bottom: 2rem;
        }
    </style>
</head>

<body>
    <h3>Terima Kasih telah mendaftarkan Sekolah di Hedynesia</h3>
    <p class="my-3">untuk melanjutkan proses selanjutnya, silahkan lakukan verifikasi akun, dengan menekan tombol
        dibawah ini:</p>
    <a href="{{ url('verif_account/' . $school->id . '/' . $school->token_email) }}" class="black-button">Verifikasi Akun</a>
</body>

</html>
