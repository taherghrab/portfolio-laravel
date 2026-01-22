@extends('layouts.admin')

@section('content')
<h2>Edit Project</h2>

<form method="POST"
      action="{{ route('admin.projects.update', $project) }}"
      enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="mb-3">
    <label>Title</label>
    <input type="text" name="title"
           class="form-control"
           value="{{ $project->title }}" required>
</div>

<div class="mb-3">
    <label>Description</label>
    <textarea name="description"
              class="form-control"
              required>{{ $project->description }}</textarea>
</div>

<div class="mb-3">
    <label>Technologies</label>
    <input type="text" name="technologies"
           class="form-control"
           value="{{ $project->technologies }}">
</div>

<div class="mb-3">
    <label>Image</label>
    @if($project->image)
        <div class="mb-2">
            <img src="{{ asset('storage/'.$project->image) }}"
                 width="120" class="rounded">
        </div>
    @endif
    <input type="file" name="image" class="form-control">
</div>

<button class="btn btn-primary">Update</button>
</form>
@endsection
