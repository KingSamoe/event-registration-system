@extends('layouts.app')
@section('title', 'Admin Login')
@section('content')
<nav class="navbar bg-white border-bottom"><div class="container"><a class="navbar-brand" href="{{ route('registration.create') }}">EVENT<span class="text-secondary">REGISTRATION</span></a><a href="{{ route('registration.create') }}" class="text-decoration-none">Back to registration</a></div></nav>
<main class="container py-5" style="max-width: 480px"><div class="card p-4 p-md-5 mt-md-5"><div class="text-center mb-4"><div class="display-6 mb-2">🔐</div><h1 class="h3 fw-bold">Administrator Login</h1><p class="text-secondary">Sign in to manage event participants.</p></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('admin.login.store') }}">@csrf
<div class="mb-3"><label class="form-label fw-semibold" for="email">Email Address</label><input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="username" autofocus></div>
<div class="mb-4"><label class="form-label fw-semibold" for="password">Password</label><input class="form-control" type="password" id="password" name="password" required autocomplete="current-password"></div>
<button class="btn btn-primary btn-lg w-100">Sign In</button></form></div></main>
@endsection
