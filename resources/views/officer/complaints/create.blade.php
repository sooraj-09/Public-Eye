@extends('officer.main')

@section('title')
    Create Complaint :: Complaint Management System
@endsection

@section('content')
<form action="{{ route('officer.complaints.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="container">
        <div class="bg-light py-4 mb-4 border-bottom text-center">
            <h2 class="mb-2 font-weight-bold text-dark">Create Complaint</h2>
            <p class="text-muted">Complete the form below</p>
        </div>

        <!-- Panel Info -->
        <div class="card card-default mb-3">
            <div class="card-header bg-danger text-white">Select Office</div>
            <div class="card-body">
                <div class="form-group">
                    <label for="state">State <span class="text-danger">*</span></label>
                    <select name="state" id="state" class="form-control" required>
                        <option value="">--Select State--</option>
                        @foreach ($states as $state)
                            <option value="{{ $state->id }}">{{ $state->state }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="city">City <span class="text-danger">*</span></label>
                    <select name="city" id="city" class="form-control" required>
                        <option value="">--Select City--</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}">{{ $city->city }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="district">District <span class="text-danger">*</span></label>
                    <select name="district" id="district" class="form-control" required>
                        <option value="">--Select District--</option>
                        @foreach ($districts as $district)
                            <option value="{{ $district->id }}">{{ $district->district }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="department">Department <span class="text-danger">*</span></label>
                    <select name="department" id="departments" class="form-control" required>
                        <option value="">-- Select Department --</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}">{{ $department->department_title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="section">Section <span class="text-danger">*</span></label>
                    <select name="section" id="sections" class="form-control" required>
                        <option value="">-- Select Section --</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="section">Office <span class="text-danger">*</span></label>
                    <select name="office" id="offices" class="form-control" required>
                        <option value="">-- Select office --</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="section">Officer <span class="text-danger">*</span></label>
                    <select name="officer" id="officers" class="form-control" required>
                        <option value="">-- Select officer --</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Complaint Details -->
        <div class="card card-default mb-4">
            <div class="card-header bg-danger text-white">Complaint Details</div>
            <div class="card-body">
                <div class="form-group">
                    <label for="title">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="detail">Details <span class="text-danger">*</span></label>
                    <textarea name="detail" id="detail" rows="5" class="form-control" required placeholder="Describe the complaint..."></textarea>
                </div>
                <div class="form-group">
                    <label for="attachment">Attachment <span class="text-danger">*</span></label>
                    <input type="file" name="attachment" id="attachment" class="form-control" required>
                    <small class="form-text text-muted">Allowed: jpg, jpeg, png, pdf, doc, docx (Max: 2MB)</small>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="text-right">
            <button type="submit" class="btn btn-success">Submit Complaint</button>
        </div>
    </div>
</form>
@endsection

@section('js')
<script>
    $(document).ready(function() {
        $('#departments').on('change', function() {
            var department_id = this.value;
            $('#sections').html('');
            $.ajax({
                url: "{{ route('officer.complaints.getSection') }}",
                type: "POST",
                data: {
                    department_id: department_id,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                    $('#sections').html('<option value="">-- Select Section --</option>');
                    $.each(result.sections, function(key, value) {
                        $('#sections').append('<option value="' + value.id + '">' + value.title + '</option>');
                    });
                }
            });
        });

        $('#sections').on('change', function() {
            var section_id = this.value;
            $('#offices').html('');
            $.ajax({
                url: "{{ route('officer.complaints.getOffice') }}",
                type: "POST",
                data: {
                    section_id: section_id,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                    $('#offices').html('<option value="">-- Select Office --</option>');
                    $.each(result.offices, function(key, value) {
                        $('#offices').append('<option value="' + value.id + '">' + value.title + '</option>');
                    });
                }
            });
        });

        $('#offices').on('change', function() {
            var office_id = this.value;
            $('#officers').html('');
            $.ajax({
                url: "{{ route('officer.complaints.getOfficer') }}",
                type: "POST",
                data: {
                    office_id: office_id,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) { 
                    $('#officers').html('<option value="">-- Select Officer --</option>');
                    $.each(result.officers, function(key, value) {
                        $('#officers').append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                }
            });
        });
    });
</script>
@endsection
