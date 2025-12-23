@extends('staff.main')

@section('title')
    Edit Assigned Complaint :: Complaint Management System
@endsection

@section('content')
    <div class="card mb-4">
        <div class="card-header">Edit Assigned Complaint {{ $complaint->id }} Details</div>
        <div class="card-body">
           <form action="{{ route('staff.complaints.update', $complaint->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="panel">Title :</label>
                    <input type="text" name="title" id="title" class="form-control" value="{{ $complaint->title }}" required>
                </div>
                <div class="form-group">
                    <label for="detail">Complaint Details :</label>
                    <textarea name="detail" id="detail" cols="5" rows="5" class="form-control" required>{{ $complaint->detail }}</textarea> 
                </div>
                <div class="form-group">
                    <label for="status">Priority :</label>
                    <td>
                        <div class="badge badge-primary badge-pill">{{ $complaint->priority }}</div>
                    </td>
                </div>
                <div class="form-group">
                    <label for="status">Status :</label>
                    <td>
                        <div class="badge badge-warning badge-pill">{{ $complaint->status }}</div>
                    </td>
                </div>
                <input type="hidden" name="office_id" value="{{ $complaint->office_id }}">
                <input type="hidden" name="complaint_id" value="{{ $complaint->complaint_id }}">
               <div class="form-group">
                    <label for="attachment">Attachment <span class="text-danger">*</span></label>
                    <input type="file" name="attachment" id="attachment" class="form-control">
                    <small class="form-text text-muted">Allowed: jpg, jpeg, png, pdf, doc, docx (Max: 2MB)</small>

                    @if($attachments->attachment)
                        <div class="mt-2">
                            <label>Current Attachment:</label><br>
                            @if(Str::endsWith($attachments->attachment, ['jpg', 'jpeg', 'png']))
                                <img src="{{ asset('storage/' . $attachments->attachment) }}" alt="Attachment" style="max-width: 200px;">
                            @else
                                <a href="{{ asset('storage/' . $attachments->attachment) }}" target="_blank">View Existing Attachment</a>
                            @endif
                        </div>
                    @endif
                </div>
    
                <div class="form-group">
                    
                    <button type="submit" class="btn btn-secondary float-right">Update Changes</button>
                    <a href="" class="btn btn-primary float-right mx-2">Back</a>
                </div>
            </form>
        </div>
    </div>
@endsection