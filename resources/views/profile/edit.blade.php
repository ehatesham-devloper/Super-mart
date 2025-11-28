@extends('admin.layouts.app')

@section('title', 'My Profile')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">My Profile</h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Profile Information Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Profile Information</h6>
            </div>
            <div class="card-body">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <!-- Update Password Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Update Password</h6>
            </div>
            <div class="card-body">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <!-- Delete Account Card -->
        <div class="card shadow mb-4 border-left-danger">
            <div class="card-header py-3 bg-danger">
                <h6 class="m-0 font-weight-bold text-white">Danger Zone</h6>
            </div>
            <div class="card-body">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Profile Card -->
        <div class="card shadow mb-4">
            <div class="card-body text-center">
                <img class="img-fluid rounded-circle mb-3" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&size=100&background=0D8ABC&color=fff">
                <h5 class="card-title">{{ Auth::user()->name }}</h5>
                <p class="card-text text-muted">{{ Auth::user()->email }}</p>
                <p class="card-text small text-muted">Member since {{ Auth::user()->created_at->format('M d, Y') }}</p>
            </div>
        </div>
    </div>
</div>

@endsection
