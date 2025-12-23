@extends('admin.main')

@section('title')
    User List :: Complaint Management System
@endsection

@section('content')
    <div class="card mb-4">
        <div class="card-header">List of Users</div>
        <!-- Account page navigation-->
        
        
            <nav class="nav nav-borders">
                <!--<a class="nav-link" href="{{ route('admin.users.create') }}">Create Staff Account</a> -->
                <a class="nav-link active ml-0" href="{{ route('admin.users.index') }}">View All Account</a>
            </nav>
            <hr class="mt-0 mb-4" />

        <div class="card-body">
            <div class="datatable">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>User Type</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if($user->role == 'staff')
                                        <a class="badge badge-danger">User</a>
                                    @elseif($user->role == 'officer')
                                        <a class="badge badge-danger">Officer</a>
                                    @endif

                                    
                                </td>
                                <td>
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                        @method('POST')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this user?')">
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
