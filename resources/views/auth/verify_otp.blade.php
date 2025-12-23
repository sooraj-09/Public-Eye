@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-header">Verify OTP</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('verify.otp') }}">
                        @csrf

                        <div class="form-group">
                            <label for="otp">Enter the 6-digit OTP sent to your mobile</label>
                            <input type="text" name="otp" id="otp" class="form-control" required maxlength="6" pattern="\d{6}">
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary w-100">Verify OTP</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
