@extends('admin.main')

@section('title')
    Panel List :: Complaint Management System
@endsection

@section('content')
    <div class="card mb-4">
        <div class="card-header">Section List</div>

        <div class="card-body">
            <div class="datatable">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Section Name</th>
                            <th>Department Name</th>
                            <th>Section Code</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sections as $section)
                            <tr>
                                <td>{{ $section->title }}</td>
                                <td>{{ $section?->department?->department_title ?? 'N/A' }}</td>
                                <td>{{$section->section_code}}</td>
                                <td>{{$section->description}}</td>
                                <td>{{$section->status}}</td>
                                <td>
                                    <a href="{{ route('admin.section.show', $section->id) }}" class="text-info mx-1" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.section.edit', $section->id) }}" class="text-warning mx-1" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.section.destroy', $section->id) }}" method="POST" style="display:inline;">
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