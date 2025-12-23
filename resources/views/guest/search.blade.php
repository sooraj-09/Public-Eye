@extends('layouts.guest')

@section('content')
<div class="container">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <i class="fa fa-search"></i> Search Complaints
                </div>
                <div class="card-body">
                    <form action="{{ route('complaints.search') }}" method="GET">
                        <div class="form-group">
                            <label for="title">Complaint ID</label>
                            <input type="text" name="complaint_id" class="form-control" id="complaint_id" placeholder="Enter complaint ID">
                        </div>

                        <!-- <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="">-- Any Status --</option>
                                <option value="Pending">Pending</option>
                                <option value="Closed">Closed</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="priority">Priority</label>
                            <select name="priority" id="priority" class="form-control">
                                <option value="">-- Any Priority --</option>
                                <option value="Low">Low</option>
                                <option value="High">High</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="date">Date</label>
                            <input type="date" name="date" class="form-control" id="date">
                        </div> -->

                        <div class="text-right">
                            <button type="submit" class="btn btn-primary">Search</button>
                        </div>
                    </form>

                    @if(isset($complaints))
                    <hr>
                    <h5 class="mt-4">Search Results:</h5>
                    @if($complaints->isEmpty())
                        <div class="alert alert-warning">No complaints found.</div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered mt-3">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Title</th>
                                        <th>Status</th>
                                        <th>Priority</th>
                                        <th>Created At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($complaints as $complaint)
                                        <tr>
                                            <td>{{ $complaint->title }}</td>
                                            <td>{{ $complaint->status }}</td>
                                            <td>{{ $complaint->priority }}</td>
                                            <td>{{ $complaint->created_at->format('d-m-Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
