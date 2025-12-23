@extends('admin.main')

@section('title')
    Edit Office :: Complaint Management System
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
                            Edit Office
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">Modify office details</div>
                </div>
            </div>
        </div>
    </header>

    <div class="container mt-4">
        <div class="card">
            <div class="card-header">Update Department Details</div>
            <div class="card-body">
                <form action="{{ route('admin.office.update', $office->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Office Name -->
                    <div class="form-group">
                        <label class="small mb-1" for="name">Office Name</label>
                        <input type="text" class="form-control" name="name" id="name" value="{{ old('name', $office->title) }}" required>
                    </div>

                    <!-- Address -->
                    <div class="form-group">
                        <label class="small mb-1" for="address">Address</label>
                        <textarea class="form-control" name="address" id="address" rows="2" required>{{ old('address', $office->address) }}</textarea>
                    </div>

                    <!-- City -->
                    <div class="form-group">
                        <label class="small mb-1" for="city_id">City</label>
                        <select name="city" id="city" class="form-control" required>
                            <!-- <option value="">-- Select City --</option> -->
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}" {{ $city->id == old('city_id', $office->city) ? 'selected' : '' }}>
                                    {{ $city->city }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- District -->
                    <div class="form-group">
                        <label class="small mb-1" for="district_id">District</label>
                        <select name="district_id" id="district_id" class="form-control" required>
                            <!-- <option value="">-- Select District --</option> -->
                            @foreach ($districts as $district)
                                <option value="{{ $district->id }}" {{ $district->id == old('district_id', $office->district) ? 'selected' : '' }}>
                                    {{ $district->district }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- State -->
                    <div class="form-group">
                        <label class="small mb-1" for="state_id">State</label>
                        <select name="state_id" id="state_id" class="form-control" required>
                            <!-- <option value="">-- Select State --</option> -->
                            @foreach ($states as $state)
                                <option value="{{ $state->id }}" {{ $state->id == old('state_id', $office->state) ? 'selected' : '' }}>
                                    {{ $state->state }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Department -->
                    <div class="form-group">
                        <label class="small mb-1" for="department_id">Department</label>
                        <select name="department_id" id="department_id" class="form-control" required>
                            <!-- <option value="">-- Select Department --</option> -->
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" {{ $department->id == old('department_id', $office->department_id) ? 'selected' : '' }}>
                                    {{ $department->department_title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Section -->
                    <div class="form-group">
                        <label class="small mb-1" for="section_id">Section</label>
                        <select name="section_id" id="section_id" class="form-control" required>
                            <option value="">-- Select Section --</option>
                            @foreach ($sections as $section)
                                <option value="{{ $section->id }}" {{ $section->id == old('section_id', $office->section_id) ? 'selected' : '' }}>
                                    {{ $section->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Submit -->
                    <button type="submit" class="btn btn-primary">Update Office</button>
                    <a href="{{ route('admin.office.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection
