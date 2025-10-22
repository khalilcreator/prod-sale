@extends('auth.layout')

@section('title', 'Welcome Back')
@section('subtitle', 'Sign in to your account to continue your journey.')
@section('visual-title', 'Welcome Back!')
@section('visual-subtitle', 'Sign in to access your account and continue where you left off. Your journey awaits!')

@section('content')
<form method="POST" action="{{ route('login') }}">
    @csrf
    
    <div class="form-group">
        <label for="email" class="form-label">Email Address <span class="required">*</span></label>
        <input 
            id="email" 
            type="email" 
            class="form-input @error('email') error @enderror" 
            name="email" 
            value="{{ old('email') }}" 
            required 
            autocomplete="email" 
            autofocus
            placeholder="Enter your email address"
        >
        @error('email')
            <span class="error-message">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="password" class="form-label">Password <span class="required">*</span></label>
        <input 
            id="password" 
            type="password" 
            class="form-input @error('password') error @enderror" 
            name="password" 
            required 
            autocomplete="current-password"
            placeholder="Enter your password"
        >
        @error('password')
            <span class="error-message">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-checkbox">
        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
        <label for="remember">Remember me</label>
    </div>

    <button type="submit" class="btn btn-primary">
        Sign In
    </button>
</form>
@endsection

@section('auth-links')
    <p>Don't have an account? <a href="{{ route('register') }}">Sign up here</a></p>
@endsection
