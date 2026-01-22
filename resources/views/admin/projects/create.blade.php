@extends('layouts.admin')

@section('content')
<h2>Add Project</h2>

<form method="POST"
      action="{{ route('admin.projects.store') }}"
      enctype="multipart/form-data">
@csrf

<div class="mb-3">
    <label>Title</label>
    <input type="text" name="title" class="form-control" required>
</div>

<div class="mb-3">
    <label>Description</label>
    <textarea name="description" class="form-control" required></textarea>
</div>

<div class="mb-3">
    <label>Technologies (comma separated)</label>
    <input type="text" name="technologies" class="form-control">
</div>

<div class="mb-3">
    <label>Image</label>
    <input type="file" name="image" class="form-control">
</div>

<button class="btn btn-success">Save</button>
</form>
@endsection
