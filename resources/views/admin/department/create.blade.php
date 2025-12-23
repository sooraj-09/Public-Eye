@extends('admin.main')

@section('title')
    Add Department :: Complaint Management System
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
                            Add Department
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">Create a new department record</div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main page content-->
    <div class="container mt-4">
        <div class="card">
            <div class="card-header">Department Details</div>
            <div class="card-body">
                <form action="{{ route('admin.department.store') }}" method="POST">
                    @csrf

                    <!-- Department Name -->
                    <div class="form-group">
                        <label class="small mb-1" for="name">Department Name</label>
                        <input type="text" class="form-control" name="name" id="name" placeholder="e.g., Human Resources" required>
                    </div>

                    <!-- Department Code -->
                    <div class="form-group">
                        <label class="small mb-1" for="code">Department Code</label>
                        <input type="text" class="form-control" name="code" id="code" placeholder="e.g., HR001" required>
                    </div>

                    <!-- Description -->
                    <div class="form-group">
                        <label class="small mb-1" for="description">Description</label>
                        <textarea class="form-control" name="description" id="description" rows="3" placeholder="Brief description of the department..."></textarea>
                    </div>

                    <!-- Status -->
                    <div class="form-group">
                        <label class="small mb-1" for="status">Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="1" selected>Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn btn-primary">Save Department</button>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection
