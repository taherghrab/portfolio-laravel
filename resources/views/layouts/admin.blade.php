<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="{{ mix('css/app.css') }}" rel="stylesheet">
</head>
<body class="bg-dark text-light">

<div class="d-flex">

    {{-- Sidebar --}}
    <aside class="bg-black p-3" style="width:220px;min-height:100vh">
        <h5 class="mb-4">Admin</h5>

        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-light" href="{{ route('dashboard') }}">Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-light" href="{{ route('admin.skills.index') }}">Skills</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-light" href="{{ route('admin.projects.index') }}">Projects</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-light" href="{{ route('admin.messages.index') }}">Messages</a>
            </li>
        </ul>

        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button class="btn btn-outline-light btn-sm w-100">Logout</button>
        </form>
    </aside>

    {{-- Content --}}
    <main class="flex-fill p-4">
        @yield('content')
    </main>

</div>

<script src="{{ mix('js/app.js') }}"></script>
</body>
</html>
