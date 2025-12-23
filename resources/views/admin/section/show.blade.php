@extends('admin.main')

@section('title')
    View Section :: Complaint Management System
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
                            View Section
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">Section details under a department</div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main page content -->
    <div class="container mt-4">
        <div class="card">
            <div class="card-header">Section Information</div>
            <div class="card-body">

                <!-- Department -->
                <div class="form-group">
                    <label class="small mb-1">Department</label>
                    <p class="form-control-plaintext">{{ $section->department->department_title ?? 'N/A' }}</p>
                </div>

                <!-- Section Name -->
                <div class="form-group">
                    <label class="small mb-1">Section Name</label>
                    <p class="form-control-plaintext">{{ $section->title }}</p>
                </div>

                <!-- Section Code -->
                <div class="form-group">
                    <label class="small mb-1">Section Code</label>
                    <p class="form-control-plaintext">{{ $section->section_code ?? 'N/A' }}</p>
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label class="small mb-1">Description</label>
                    <p class="form-control-plaintext">{{ $section->description ?? 'N/A' }}</p>
                </div>

                <!-- Status -->
                <div class="form-group">
                    <label class="small mb-1">Status</label>
                    <p class="form-control-plaintext">
                        @if($section->status)
                            <span class="badge badge-success">Active</span>
                        @else
                            <span class="badge badge-secondary">Inactive</span>
                        @endif
                    </p>
                </div>

                <!-- Back Button -->
                <a href="{{ route('admin.section.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
    </div>
</main>
@endsection
