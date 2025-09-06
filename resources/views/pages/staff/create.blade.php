@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-4">Staff Registration</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> Please fix the following issues:<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('staff.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-4">
                <label for="firstname">First Name</label>
                <input type="text" name="firstname" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label for="middlename">Middle Name</label>
                <input type="text" name="middlename" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label for="surname">Surname</label>
                <input type="text" name="surname" class="form-control" required>
            </div>
        </div>

        <div class="row mt-3">

            <div class="col-md-6">
                <label for="phonenumber">Phone Number</label>
                <input type="text" name="phonenumber" class="form-control" required>
            </div>
        </div>

        <div class="mt-3">
            <label for="address">Residential Address</label>
            <input type="text" name="address" class="form-control" required>
        </div>

        <div class="row mt-3">
            <div class="col-md-6">
                <label for="email">Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label for="role">Role</label>
                <input type="text" name="role" class="form-control" required>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-6">
                <label for="password">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
        </div>

        <div class="form-group mt-3">
            <label for="status">Status</label>
            <select name="status" class="form-control" required>
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary">Register Staff</button>
        </div>
    </form>
</div>
@endsection
