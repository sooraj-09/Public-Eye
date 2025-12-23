@extends('admin.main')

@section('title')
    Edit Department :: Complaint Management System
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
                            Edit Department
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">Update department record</div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main page content-->
    <div class="container mt-4">
        <div class="card">
            <div class="card-header">Department Details</div>
            <div class="card-body">
                <form action="{{ route('admin.department.update', $department->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Department Name -->
                    <div class="form-group">
                        <label class="small mb-1" for="name">Department Name</label>
                        <input type="text" class="form-control" name="name" id="name"
                               value="{{ old('name', $department->department_title) }}" required>
                    </div>

                    <!-- Department Code -->
                    <div class="form-group">
                        <label class="small mb-1" for="code">Department Code</label>
                        <input type="text" class="form-control" name="code" id="code"
                               value="{{ old('code', $department->department_code) }}">
                    </div>

                    <!-- Description -->
                    <div class="form-group">
                        <label class="small mb-1" for="description">Description</label>
                        <textarea class="form-control" name="description" id="description" rows="3">{{ old('description', $department->description) }}</textarea>
                    </div>

                    <!-- Status -->
                    <div class="form-group">
                        <label class="small mb-1" for="status">Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="1" {{ old('status', $department->status) == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status', $department->status) == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn btn-primary">Update Department</button>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection
