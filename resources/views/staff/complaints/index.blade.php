@extends('staff.main')

@section('title')
    Assigned Complaints :: Complaint Management System
@endsection

@section('content')
    <div class="card mb-4">
        <div class="card-header">Pending Complaint List</div>
        <div class="card-body">
            <div class="datatable">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Complaint ID</th>
                            <th>Title</th>
                            <th>Complaint Details</th>
                            <th>Department</th>
                            <th>Section</th>
                            <th>Officer</th>
                            <th>Priority</th>
                            <th>Complaint Status</th>
                            <th>Complaint Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($complaints as $complaint) 
                            <tr>
                                <td>{{ $complaint?->id ?? '' }}</td>
                                <td>{{ $complaint?->title ?? 'N/A' }}</td>
                                <td>{{ $complaint?->detail ?? 'N/A' }}</td>
                                <td>{{ $complaint?->department?->department_title ?? 'N/A' }}</td>
                                <td>{{ $complaint?->section?->title ?? 'N/A' }}</td>
                                <td>{{ $complaint?->office?->title ?? 'N/A' }}</td>
                                <td>
                                    @if ($complaint->priority == 'Low')
                                        <div class="badge badge-primary badge-pill">Low</div>
                                    @elseif ($complaint->priority == 'High')
                                        <div class="badge badge-danger badge-pill">High</div>
                                    @endif
                                </td>
                                <td>
                                    @if ($complaint->status == 'Pending' || $complaint->status == 'Reopened')
                                        <div class="badge badge-warning badge-pill">{{ $complaint->status }}</div>
                                    @elseif ($complaint->status == 'Closed')
                                        <div class="badge badge-danger badge-pill">Closed</div>
                                    @endif
                                </td>
                                <td>{{ $complaint->created_at->diffForHumans() }}</td>
                                <td><a href="{{ route('staff.complaints.show', $complaint) }}" class="badge badge-info">See More</a></td>
                            </tr>
                        @endforeach
                </table>
            </div>
        </div>

    </div>
@endsection
