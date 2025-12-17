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
    <h3>Permintaan Reset Password</h3>
    <p class="my-3">untuk melakukan Reset Password, silahkan tekan tombol
        dibawah ini:</p>
    <a href="{{ url('re-init-pwd/' . $school->token_email) }}" class="black-button">Reset Password</a>
</body>

</html>
