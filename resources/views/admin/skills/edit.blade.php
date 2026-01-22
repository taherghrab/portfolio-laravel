@extends('layouts.admin')

@section('content')
<h2>Edit Skill</h2>

<form method="POST" action="{{ route('admin.skills.update', $skill) }}">
    @csrf
    @method('PUT')

    {{-- Name --}}
    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text"
               name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $skill->name) }}"
               required>

        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Category --}}
    <div class="mb-3">
        <label class="form-label">Category</label>
        <select name="category"
                class="form-control @error('category') is-invalid @enderror"
                required>

            <option value="">-- Select category --</option>

            <option value="Data Analysis & BI"
                {{ old('category', $skill->category) == 'Data Analysis & BI' ? 'selected' : '' }}>
                Data Analysis & BI
            </option>

            <option value="Programming & Development"
                {{ old('category', $skill->category) == 'Programming & Development' ? 'selected' : '' }}>
                Programming & Development
            </option>

            <option value="Certifications"
                {{ old('category', $skill->category) == 'Certifications' ? 'selected' : '' }}>
                Certifications
            </option>
        </select>

        @error('category')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Description --}}
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description"
                  rows="3"
                  class="form-control @error('description') is-invalid @enderror"
                  required>{{ old('description', $skill->description) }}</textarea>

        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Level --}}
    <div class="mb-3">
        <label class="form-label">Level (%)</label>
        <input type="number"
               name="level"
               class="form-control @error('level') is-invalid @enderror"
               value="{{ old('level', $skill->level) }}"
               min="0"
               max="100">

        @error('level')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Actions --}}
    <div class="d-flex gap-2">
        <button class="btn btn-primary">
            Update
        </button>

        <a href="{{ route('admin.skills.index') }}"
           class="btn btn-secondary">
            Cancel
        </a>
    </div>
</form>
@endsection
