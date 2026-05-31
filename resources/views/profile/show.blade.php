@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card stat-card text-center p-4">
            <div class="mb-3">
                @if($user->profile_picture_base64)
                    <img src="{{ $user->profile_picture_base64 }}" class="rounded-circle border border-3 border-primary"
                         width="110" height="110" style="object-fit:cover;">
                @else
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold mx-auto"
                         style="width:110px;height:110px;font-size:40px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
            </div>
            <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
            <p class="text-muted mb-1">{{ $user->email }}</p>
            <span class="badge {{ $user->role === 'admin' ? 'bg-danger' : 'bg-primary' }} mb-3">{{ ucfirst($user->role) }}</span>
            <div class="text-start border-top pt-3">
                @if($user->phone)
                <p class="mb-1 text-muted"><i class="bi bi-telephone me-2"></i>{{ $user->phone }}</p>
                @endif
                @if($user->gender)
                <p class="mb-1 text-muted"><i class="bi bi-gender-ambiguous me-2"></i>{{ $user->gender }}</p>
                @endif
                @if($user->address)
                <p class="mb-1 text-muted"><i class="bi bi-geo-alt me-2"></i>{{ $user->address }}</p>
                @endif
                <p class="mb-0 text-muted"><i class="bi bi-calendar me-2"></i>Joined {{ $user->created_at->format('M Y') }}</p>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card stat-card">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2 text-primary"></i>Edit Profile</h6>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger py-2">
                        <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Full Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="+63 9XX XXX XXXX">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">-- Select --</option>
                                @foreach(['Male','Female','Other'] as $g)
                                <option value="{{ $g }}" {{ old('gender', $user->gender) === $g ? 'selected' : '' }}>{{ $g }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Address</label>
                            <input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}" placeholder="Street, City, Province">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Profile Picture</label>
                            <input type="file" name="profile_picture" class="form-control" accept="image/jpeg,image/jpg,image/png">
                            <small class="text-muted">Max 2MB. JPEG or PNG only.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">New Password <small class="text-muted">(leave blank to keep)</small></label>
                            <input type="password" name="password" class="form-control" placeholder="Min 6 characters">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat new password">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-save me-2"></i>Save Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
