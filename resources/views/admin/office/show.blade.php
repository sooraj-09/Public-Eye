@extends('admin.main')

@section('title')
    View Office :: Complaint Management System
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
                            Office Details
                        </h1>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Office Details -->
    <div class="container mt-4">
        <div class="card">
            <div class="card-header">Office Information</div>
            <div class="card-body">

                <dl class="row">
                    <dt class="col-sm-3">Office Name</dt>
                    <dd class="col-sm-9">{{ $office->title }}</dd>

                    <dt class="col-sm-3">Address</dt>
                    <dd class="col-sm-9">{{ $office->address }}</dd>

                    <dt class="col-sm-3">City</dt>
                    <dd class="col-sm-9">{{ $office->city->city ?? 'N/A' }}</dd>

                    <dt class="col-sm-3">District</dt>
                    <dd class="col-sm-9">{{ $office->district->district ?? 'N/A' }}</dd>

                    <dt class="col-sm-3">State</dt>
                    <dd class="col-sm-9">{{ $office->state->state ?? 'N/A' }}</dd>

                    <dt class="col-sm-3">Department</dt>
                    <dd class="col-sm-9">{{ $office->department->department_title ?? 'N/A' }}</dd>

                    <dt class="col-sm-3">Section</dt>
                    <dd class="col-sm-9">{{ $office->section->title ?? 'N/A' }}</dd>
                    
                </dl>

                <a href="{{ route('admin.office.index') }}" class="btn btn-secondary">Back to List</a>
            </div>
        </div>
    </div>
</main>
@endsection
