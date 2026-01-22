@extends('layouts.admin')

@section('content')
<h2>Skills</h2>

<a href="{{ route('admin.skills.create') }}" class="btn btn-info mb-3">
    + Add Skill
</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-dark table-striped align-middle">
    <thead>
        <tr>
            <th>Name</th>
            <th>Category</th>
            <th>Level</th>
            <th class="text-end">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($skills as $skill)
        <tr>
            <td>{{ $skill->name }}</td>
            <td>
                <span class="badge bg-secondary">
                    {{ $skill->category }}
                </span>
            </td>
            <td>
                {{ $skill->level !== null ? $skill->level . '%' : '-' }}
            </td>
            <td class="text-end">
                <a href="{{ route('admin.skills.edit', $skill) }}"
                   class="btn btn-sm btn-warning me-1">
                    Edit
                </a>

                <form method="POST"
                      action="{{ route('admin.skills.destroy', $skill) }}"
                      class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete this skill?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center text-secondary">
                No skills found.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
