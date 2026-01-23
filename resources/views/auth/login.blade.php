@extends('layouts.auth')

@section('content')

<form method="POST" action="https://portfolio-laravel-production-c68c.up.railway.app/login">
    @csrf

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email"
               name="email"
               class="form-control"
               required autofocus>
    </div>

    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password"
               name="password"
               class="form-control"
               required>
    </div>

    <div class="d-grid">
        <button class="btn btn-info fw-bold">
            Login
        </button>
    </div>

</form>

@endsection
