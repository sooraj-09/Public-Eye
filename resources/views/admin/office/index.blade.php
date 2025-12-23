@extends('admin.main')

@section('title')
    Panel List :: Complaint Management System
@endsection

@section('content')
    <div class="card mb-4">
        <div class="card-header">Department List</div>

        <div class="card-body">
            <div class="datatable">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Office Name</th>
                            <th>Department</th>
                            <th>Section</th>
                            <th>Address</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($offices as $office)
                            <tr>
                                <td>{{ $office->title }}</td>
                                <td>{{$office?->department?->department_title ?? 'N/A'}}</td>
                                <td>{{$office?->section?->title}}</td>
                                <td> {{ $office?->address ,}} {{ $office?->city?->city ?? '',}} {{ $office?->district?->district ?? '' ,}} {{ $office?->state?->state ?? '' }}</td>
                                <td>{{$office->status == 1 ? 'Active' : 'Inactive'}}</td>
                                <td>
                                    <a href="{{ route('admin.office.show', $office->id) }}" class="text-info mx-1" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.office.edit', $office->id) }}" class="text-warning mx-1" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.office.destroy', $office->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Are you sure you want to delete this section?')" class="btn btn-link text-danger p-0 m-0" title="Delete">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td> 
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection