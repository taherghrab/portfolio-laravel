<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="{{ mix('css/app.css') }}" rel="stylesheet">
</head>
<body class="bg-dark text-light d-flex align-items-center justify-content-center vh-100">

    <div class="card bg-black text-light shadow-lg p-4"
         style="width:100%;max-width:420px;border-radius:16px">

        {{-- Logo / Title --}}
        <div class="text-center mb-4">
            <h3 class="fw-bold mb-1">Admin Panel</h3>
            <small class="text-muted">Secure Login</small>
        </div>

        {{-- Login Form --}}
        @yield('content')

    </div>

</body>
</html>
