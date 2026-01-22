@extends('layouts.admin')

@section('content')
<h2>Dashboard</h2>
<p class="text-muted">Welcome, Admin 👋</p>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card bg-secondary text-light">
            <div class="card-body">
                <h5>Skills</h5>
                <p>Manage your skills</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-secondary text-light">
            <div class="card-body">
                <h5>Projects</h5>
                <p>Manage your projects</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-secondary text-light">
            <div class="card-body">
                <h5>Messages</h5>
                <p>Contact messages</p>
            </div>
        </div>
    </div>
</div>
@endsection
