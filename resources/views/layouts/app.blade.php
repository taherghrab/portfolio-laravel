<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Portfolio</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    {{-- Bootstrap فقط --}}
    <link href="{{ mix('css/app.css') }}" rel="stylesheet">
</head>

<body class="bg-dark text-light">

    @include('partials.navbar')

    <main class="pt-5 mt-4">
        @yield('content')
    </main>
    @include('partials.footer')


</body>
</html>
