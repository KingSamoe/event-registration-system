@extends('layouts.app')
@section('title', 'Event Registration')
@section('content')
<nav class="navbar bg-white border-bottom"><div class="container"><a class="navbar-brand" href="{{ route('registration.create') }}">EVENT<span class="text-secondary">REGISTRATION</span></a><a class="btn btn-outline-primary btn-sm" href="{{ route('admin.login') }}">Admin Login</a></div></nav>
<section class="hero py-5"><div class="container py-3 text-center"><span class="badge rounded-pill text-bg-light text-primary mb-3">REGISTRATION IS OPEN</span><h1 class="display-5 fw-bold">Be Part of the Event</h1><p class="lead mb-0 opacity-75">Complete the form below to reserve your place.</p></div></section>
<main class="container py-5" style="max-width: 820px">
    <div class="card p-4 p-md-5">
        <div class="mb-4"><h2 class="h4 fw-bold">Participant Information</h2><p class="text-secondary mb-0">Please provide accurate details. Fields marked * are required.</p></div>
        @if(session('success'))<div class="alert alert-success" role="alert">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger"><strong>Please correct the following:</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" action="{{ route('registration.store') }}" novalidate>
            @csrf
            <div class="row g-3">
                <div class="col-12"><label for="full_name" class="form-label fw-semibold">Full Name *</label><input id="full_name" name="full_name" value="{{ old('full_name') }}" class="form-control @error('full_name') is-invalid @enderror" autocomplete="name" required maxlength="150" placeholder="Enter your full name">@error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label for="phone" class="form-label fw-semibold">Phone Number *</label><input id="phone" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" autocomplete="tel" required maxlength="30" placeholder="e.g. 024 123 4567">@error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label for="email" class="form-label fw-semibold">Email Address *</label><input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" autocomplete="email" required maxlength="190" placeholder="name@example.com">@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label for="organization" class="form-label fw-semibold">Organization *</label><input id="organization" name="organization" value="{{ old('organization') }}" class="form-control @error('organization') is-invalid @enderror" required maxlength="180" placeholder="Company or institution">@error('organization')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label for="position" class="form-label fw-semibold">Position *</label><input id="position" name="position" value="{{ old('position') }}" class="form-control @error('position') is-invalid @enderror" required maxlength="120" placeholder="Your job title or role">@error('position')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            </div>
            <div class="d-grid mt-4"><button class="btn btn-primary btn-lg" type="submit">Submit Registration</button></div>
            <p class="small text-secondary text-center mt-3 mb-0">Your information will be used for event registration and administration.</p>
        </form>
    </div>
    <p class="text-center small text-secondary mt-4">&copy; {{ date('Y') }} Event Registration. All rights reserved.</p>
</main>
@endsection
