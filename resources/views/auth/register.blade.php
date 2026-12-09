@extends('layouts.app')

@section('title', 'Register')
@section('body_class', 'store-body')

@section('content')
<div class="auth-page">
    <div class="auth-brand"><div><strong>AURA / STUDIO</strong><small>Moda que inspira</small></div></div>
    <section class="auth-card">
        <h1>Create an account</h1>
        @if($errors->any())
            <div class="alert-danger">{{ $errors->first() }}</div>
        @endif
        <form action="{{ route('register.submit') }}" method="POST">
            @csrf
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
            <label>Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" required>
            <button type="submit" class="auth-submit">Create account</button>
        </form>
        <p>Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
    </section>
</div>
@endsection
