<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Andika:wght@400;700&family=Noto+Sans:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <title>Hedynesia | Edu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    @yield('content')
    @yield('javascript')
    @include('sweetalert::alert', ['cdn' => "https://cdn.jsdelivr.net/npm/sweetalert2@11"])
    <script>
        function togglePasswordVisibility(element_id) {
            var passwordInput = document.getElementById(element_id);
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
            } else {
                passwordInput.type = "password";
            }
        }

        function disableForm(event) {
            let button_submit_element = event.target.querySelector('button[type="submit"]');

            button_submit_element.disabled = true;
            button_submit_element.innerText = "Loading...";

            const modal_close_element = document.querySelectorAll('.close-btn');

            modal_close_element.forEach(function(element) {
                element.remove();
            });
        }
    </script>
</body>

</html>
