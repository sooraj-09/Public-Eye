@extends('admin.main')

@section('title')
    View Department :: Complaint Management System
@endsection

@section('content')
<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-fluid">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="briefcase"></i></div>
                            Department Details
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">View department information</div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main page content -->
    <div class="container mt-4">
        <div class="card">
            <div class="card-header">Department Info</div>
            <div class="card-body">

                <div class="form-group">
                    <label class="small mb-1">Department Name</label>
                    <p class="form-control-plaintext">{{ $department->department_title }}</p>
                </div>

                <div class="form-group">
                    <label class="small mb-1">Department Code</label>
                    <p class="form-control-plaintext">{{ $department->department_code }}</p>
                </div>

                <div class="form-group">
                    <label class="small mb-1">Description</label>
                    <p class="form-control-plaintext">{{ $department->description ?? 'N/A' }}</p>
                </div>

                <div class="form-group">
                    <label class="small mb-1">Status</label>
                    <p class="form-control-plaintext">
                        @if($department->status)
                            <span class="badge badge-success">Active</span>
                        @else
                            <span class="badge badge-secondary">Inactive</span>
                        @endif
                    </p>
                </div>

                <a href="{{ route('admin.department.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
    </div>
</main>
@endsection
