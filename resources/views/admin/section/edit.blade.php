@extends('admin.main')

@section('title')
    Edit Section :: Complaint Management System
@endsection

@section('content')
<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-fluid">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="layers"></i></div>
                            Edit Section
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">Update section under a department</div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main page content -->
    <div class="container mt-4">
        <div class="card">
            <div class="card-header">Section Details</div>
            <div class="card-body">
                <form action="{{ route('admin.section.update', $section->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Department Dropdown -->
                    <div class="form-group">
                        <label class="small mb-1" for="department_id">Department <span class="text-danger">*</span></label>
                        <select name="department_id" id="department_id" class="form-control @error('department_id') is-invalid @enderror" required>
                            <option value="">-- Select Department --</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}"
                                    {{ old('department_id', $section->department_id) == $department->id ? 'selected' : '' }}>
                                    {{ $department->department_title }}
                                </option>
                            @endforeach
                        </select>
                        @error('department_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Section Name -->
                    <div class="form-group">
                        <label class="small mb-1" for="name">Section Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                               name="name" id="name" value="{{ old('name', $section->title) }}" required>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Section Code -->
                    <div class="form-group">
                        <label class="small mb-1" for="code">Section Code</label>
                        <input type="text" class="form-control @error('code') is-invalid @enderror"
                               name="code" id="code" value="{{ old('code', $section->section_code) }}">
                        @error('code')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="form-group">
                        <label class="small mb-1" for="description">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                                  name="description" id="description" rows="3">{{ old('description', $section->description) }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="form-group">
                        <label class="small mb-1" for="status">Status</label>
                        <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                            <option value="1" {{ old('status', $section->status) == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status', $section->status) == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn btn-primary">Update Section</button>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection
