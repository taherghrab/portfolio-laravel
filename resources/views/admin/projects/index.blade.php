@extends('layouts.admin')

@section('content')
<h2>Projects</h2>

<a href="{{ route('admin.projects.create') }}" class="btn btn-info mb-3">
    + Add Project
</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-dark table-striped">
    <thead>
        <tr>
            <th>Image</th>
            <th>Title</th>
            <th>Technologies</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($projects as $project)
        <tr>
            <td>
                @if($project->image)
                    <img src="{{ asset('storage/'.$project->image) }}"
                         width="60" class="rounded">
                @endif
            </td>
            <td>{{ $project->title }}</td>
            <td>{{ $project->technologies }}</td>
            <td>
                <a href="{{ route('admin.projects.edit', $project) }}"
                   class="btn btn-sm btn-warning">Edit</a>

                <form method="POST"
                      action="{{ route('admin.projects.destroy', $project) }}"
                      class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete this project?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
