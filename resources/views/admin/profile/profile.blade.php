@extends('layouts.backend.app')

@section('meta')
    <title>Profile | {{ Auth::user()->role_id == 1 ? 'Admin' : 'User' }}</title>
@endsection

@section('style')
    <style>
        .profile-avatar {
            width: 150px;
            /* Set the width */
            height: 150px;
            /* Set the height */
            object-fit: cover;
            /* Ensures image covers the circle */
            border-radius: 50%;
            /* Makes it a perfect circle */
            border: 2px solid #ddd;
            /* Optional: border around the circle */
        }
    </style>
@endsection

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <!-- Breadcrumb -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">{{ Auth::user()->role_id == 1 ? 'Admin' : 'User' }} Profile</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                                <li class="breadcrumb-item active">{{ Auth::user()->role_id == 1 ? 'Admin' : 'User' }}
                                    Profile</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Form -->
            <div class="row">
                <div class="col-xl-12">
                    <form class="custom-form needs-validation" method="post" action="{{ route('profile.update') }}"
                        enctype="multipart/form-data" novalidate>
                        @method('PATCH')
                        @csrf

                        <!-- Profile Info -->
                        <div class="card border">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="card-title mb-0">Profile Information</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <!-- Avatar -->
                                    <div class="col-lg-3">
                                        <div class="profile-image mb-3 text-center">
                                            <img class="rounded-circle profile-avatar"
                                                src="{{ Auth::user()->avatar ? asset('uploads/avatars/' . Auth::user()->avatar) : asset('assets/admin/images/avatar.png') }}"
                                                alt="Profile Picture">
                                            <input type="file" name="avatar" class="form-control mt-2">
                                            @error('avatar')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Profile Fields -->
                                    <div class="col-lg-9">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label class="form-label">Full Name:</label>
                                                    <input type="text" name="name"
                                                        value="{{ old('name', Auth::user()->name) }}" class="form-control"
                                                        required>
                                                    <div class="invalid-feedback">This field is required.</div>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label">Email Id:</label>
                                                    <input type="email" name="email"
                                                        value="{{ old('email', Auth::user()->email) }}" class="form-control"
                                                        required>
                                                    <div class="invalid-feedback">This field is required.</div>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label">Mobile Number:</label>
                                                    <input type="text" name="mobile"
                                                        value="{{ old('mobile', Auth::user()->mobile) }}"
                                                        class="form-control" required>
                                                    <div class="invalid-feedback">This field is required.</div>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label">DOB:</label>
                                                    <input type="date" name="dob"
                                                        value="{{ old('dob', Auth::user()->dob) }}"
                                                        class="form-control @error('dob') is-invalid @enderror">
                                                    @error('dob')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label">Gender:</label>
                                                    <select name="gender" class="form-select">
                                                        <option value="">Select Gender</option>
                                                        <option value="male"
                                                            {{ Auth::user()->gender == 'male' ? 'selected' : '' }}>Male
                                                        </option>
                                                        <option value="female"
                                                            {{ Auth::user()->gender == 'female' ? 'selected' : '' }}>Female
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer text-end">
                                <button type="submit" class="btn btn-success">Save Changes</button>
                            </div>
                        </div>

                        <!-- Change Password -->
                        <div class="card border mt-3">
                            <div class="card-header">
                                <h4 class="card-title mb-0">Change Password</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label>New Password:</label>
                                            <input type="password" name="password" class="form-control"
                                                placeholder="Enter new password">
                                            @error('password')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label>Confirm Password:</label>
                                            <input type="password" name="password_confirmation" class="form-control"
                                                placeholder="Confirm new password">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-end">
                                <button type="submit" class="btn btn-success">Save Changes</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection
