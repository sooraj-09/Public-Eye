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
                            Add Office
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">Create a new office record</div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main page content-->
    <div class="container mt-4">
        <div class="card">
            <div class="card-header">Department Details</div>
            <div class="card-body">
            <form action="{{ route('admin.office.store') }}" method="POST">
            @csrf

            <!-- Office Name -->
            <div class="form-group">
                <label class="small mb-1" for="office_name">Office Name</label>
                <input type="text" class="form-control" name="name" id="name" required>
            </div>

            <!-- Address -->
            <div class="form-group">
                <label class="small mb-1" for="address">Address</label>
                <textarea class="form-control" name="address" id="address" rows="2" required></textarea>
            </div>

            <!-- City -->
            <div class="form-group">
                <label class="small mb-1" for="city_id">City</label>
                <select name="city_id" id="city_id" class="form-control" required>
                    <option value="">-- Select City --</option>
                    @foreach ($cities as $city)
                        <option value="{{ $city->id }}">{{ $city->city }}</option>
                    @endforeach
                </select>
            </div>

            <!-- District -->
            <div class="form-group">
                <label class="small mb-1" for="district_id">District</label>
                <select name="district_id" id="district_id" class="form-control" required>
                    <option value="">-- Select District --</option>
                    @foreach ($districts as $district)
                        <option value="{{ $district->id }}">{{ $district->district }}</option>
                    @endforeach
                </select>
            </div>

            <!-- State -->
            <div class="form-group">
                <label class="small mb-1" for="state_id">State</label>
                <select name="state_id" id="state_id" class="form-control" required>
                    <option value="">-- Select State --</option>
                    @foreach ($states as $state)
                        <option value="{{ $state->id }}">{{ $state->state }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Department -->
            <div class="form-group">
                <label class="small mb-1" for="department_id">Department</label>
                <select name="department_id" id="department_id" class="form-control" required>
                    <option value="">-- Select Department --</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}">{{ $department->department_title }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Section -->
            <div class="form-group">
                <label class="small mb-1" for="section_id">Section</label>
                <select name="section_id" id="section_id" class="form-control" required>
                    <option value="">-- Select Section --</option>
                    @foreach ($sections as $section)
                        <option value="{{ $section->id }}">{{ $section->title }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Username -->
            <div class="form-group">
                <label class="small mb-1" for="username">Username</label>
                <input type="text" class="form-control" name="username" id="username" required>
            </div>

            <!-- Email -->
            <div class="form-group">
                <label class="small mb-1" for="email">Email</label>
                <input type="email" class="form-control" name="email" id="email" required>
            </div>

            <!-- Mobile -->
            <div class="form-group">
                <label class="small mb-1" for="mobile_number">Mobile Number</label>
                <input type="text" class="form-control" name="mobile_number" id="mobile_number" required>
            </div>

            <!-- Password -->
            <div class="form-group">
                <label class="small mb-1" for="password">Password</label>
                <input type="password" class="form-control" name="password" id="password" required>
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <label class="small mb-1" for="password_confirmation">Confirm Password</label>
                <input type="password" class="form-control" name="password_confirmation" id="password_confirmation" required>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-primary">Create Office</button>
        </form>

            </div>
        </div>
    </div>
</main>
@endsection
