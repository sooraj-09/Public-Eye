@extends('officer.main')

@section('title')
    Edit Assigned Complaint :: Complaint Management System
@endsection

@section('content')
    <div class="card mb-4">
        <div class="card-header">Edit Assigned Complaint {{ $complaint->title }} Details</div>
        <div class="card-body">
           <form action="{{ route('officer.complaints.update', $complaint) }}" method="post">
                @csrf

                <div class="form-group">
                    <label for="panel">Title</label>
                    <input type="text" name="panel" id="panel" class="form-control" value="{{ $complaint->title }}" disabled>
                </div>
                <div class="form-group">
                    <label for="detail">Complaint Details :</label>
                    <textarea name="detail" id="detail" cols="5" rows="5" class="form-control" disabled>{{ $complaint->detail }}</textarea> 
                </div>
                <div class="form-group">
                    <label for="priority">Priority :</label>
                    <select name="priority" id="priority" class="form-control">
                        <option value="low" {{ $complaint->priority === 'low' ? 'selected' : '' }}>Low</option>
                        <option value="high" {{ $complaint->priority === 'high' ? 'selected' : '' }}>High</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="status">Status :</label>
                    <select name="status" id="status" class="form-control">
                    <option value="Pending" {{ $complaint->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Closed" {{ $complaint->status === 'Closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>

                <hr>
                <h5>Reassign Complaint</h5>

                <div class="form-group">
                    <label for="section_id">Reassign to Section:</label>
                    <select name="section_id" id="section_id" class="form-control">
                        @foreach ($sections as $section)
                            <option value="{{ $section->id }}" {{ $complaint->section_id == $section->id ? 'selected' : '' }}>
                                {{ $section->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="reporting_user">Reassign to Office:</label>
                    <select name="office_id" id="office_id" class="form-control">
                        @foreach ($offices as $office)
                            <option value="{{ $office->id }}" {{ $complaint->office->id == $office->id ? 'selected' : '' }}>
                                {{ $office->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="reporting_user">Reassign to Officer:</label>
                    <select name="user_id" id="user_id" class="form-control">
                        @foreach ($officers as $officer)
                            <option value="{{ $officer->id }}" {{ $complaint->user_id == $officer->id ? 'selected' : '' }}>
                                {{ $officer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
    
                <div class="form-group">
                    
                    <button type="submit" class="btn btn-secondary float-right">Update Changes</button>
                    <a href="" class="btn btn-primary float-right mx-2">Back</a>
                </div>
            </form>
        </div>
    </div>
@endsection