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
                            <label for="title">Complaint Title</label>
                            <input type="text" name="title" class="form-control" id="title" placeholder="Enter complaint title">
                        </div>

                        <div class="form-group">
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
                        </div>

                        <div class="text-right">
                            <button type="submit" class="btn btn-primary">Search</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
