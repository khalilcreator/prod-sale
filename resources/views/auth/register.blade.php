@extends('auth.layout')

@section('title', 'Create Account')
@section('subtitle', 'Join us today! Fill out the form below to create your account.')
@section('visual-title', 'Join Our Community')
@section('visual-subtitle', 'Create your account and start your journey with us. Get access to exclusive features and connect with like-minded people.')

@section('content')
<div class="progress-bar">
    <div class="progress-fill" style="width: 100%;"></div>
</div>

<form method="POST" action="{{ route('register') }}">
    @csrf
    
    <!-- Basic Information Section -->
    <div class="form-section">
        <h3 class="form-section-title">Basic Information</h3>
        
        <div class="form-group">
            <label for="name" class="form-label">Full Name <span class="required">*</span></label>
            <input 
                id="name" 
                type="text" 
                class="form-input @error('name') error @enderror" 
                name="name" 
                value="{{ old('name') }}" 
                required 
                autocomplete="name" 
                autofocus
                placeholder="Enter your full name"
            >
            @error('name')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="first_name" class="form-label">First Name <span class="required">*</span></label>
                <input 
                    id="first_name" 
                    type="text" 
                    class="form-input @error('first_name') error @enderror" 
                    name="first_name" 
                    value="{{ old('first_name') }}" 
                    required 
                    autocomplete="given-name"
                    placeholder="First name"
                >
                @error('first_name')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="last_name" class="form-label">Last Name <span class="required">*</span></label>
                <input 
                    id="last_name" 
                    type="text" 
                    class="form-input @error('last_name') error @enderror" 
                    name="last_name" 
                    value="{{ old('last_name') }}" 
                    required 
                    autocomplete="family-name"
                    placeholder="Last name"
                >
                @error('last_name')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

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
                placeholder="Enter your email address"
            >
            @error('email')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="phone" class="form-label">Phone Number</label>
            <input 
                id="phone" 
                type="tel" 
                class="form-input @error('phone') error @enderror" 
                name="phone" 
                value="{{ old('phone') }}" 
                autocomplete="tel"
                placeholder="Enter your phone number"
            >
            @error('phone')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!-- Personal Details Section -->
    <div class="form-section">
        <h3 class="form-section-title">Personal Details</h3>
        
        <div class="form-row">
            <div class="form-group">
                <label for="date_of_birth" class="form-label">Date of Birth</label>
                <input 
                    id="date_of_birth" 
                    type="date" 
                    class="form-input @error('date_of_birth') error @enderror" 
                    name="date_of_birth" 
                    value="{{ old('date_of_birth') }}"
                >
                @error('date_of_birth')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="gender" class="form-label">Gender</label>
                <select 
                    id="gender" 
                    class="form-select @error('gender') error @enderror" 
                    name="gender"
                >
                    <option value="">Select Gender</option>
                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                    <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('gender')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>

    <!-- Address Information Section -->
    <div class="form-section">
        <h3 class="form-section-title">Address Information</h3>
        
        <div class="form-group">
            <label for="address" class="form-label">Address</label>
            <textarea 
                id="address" 
                class="form-textarea @error('address') error @enderror" 
                name="address" 
                rows="3"
                placeholder="Enter your full address"
            >{{ old('address') }}</textarea>
            @error('address')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="city" class="form-label">City</label>
                <input 
                    id="city" 
                    type="text" 
                    class="form-input @error('city') error @enderror" 
                    name="city" 
                    value="{{ old('city') }}" 
                    autocomplete="address-level2"
                    placeholder="City"
                >
                @error('city')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="state" class="form-label">State/Province</label>
                <input 
                    id="state" 
                    type="text" 
                    class="form-input @error('state') error @enderror" 
                    name="state" 
                    value="{{ old('state') }}" 
                    autocomplete="address-level1"
                    placeholder="State/Province"
                >
                @error('state')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="country" class="form-label">Country</label>
                <input 
                    id="country" 
                    type="text" 
                    class="form-input @error('country') error @enderror" 
                    name="country" 
                    value="{{ old('country') }}" 
                    autocomplete="country"
                    placeholder="Country"
                >
                @error('country')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="postal_code" class="form-label">Postal Code</label>
                <input 
                    id="postal_code" 
                    type="text" 
                    class="form-input @error('postal_code') error @enderror" 
                    name="postal_code" 
                    value="{{ old('postal_code') }}" 
                    autocomplete="postal-code"
                    placeholder="Postal Code"
                >
                @error('postal_code')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>

    <!-- Security Section -->
    <div class="form-section">
        <h3 class="form-section-title">Security</h3>
        
        <div class="form-group">
            <label for="password" class="form-label">Password <span class="required">*</span></label>
            <input 
                id="password" 
                type="password" 
                class="form-input @error('password') error @enderror" 
                name="password" 
                required 
                autocomplete="new-password"
                placeholder="Create a strong password"
            >
            @error('password')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation" class="form-label">Confirm Password <span class="required">*</span></label>
            <input 
                id="password_confirmation" 
                type="password" 
                class="form-input" 
                name="password_confirmation" 
                required 
                autocomplete="new-password"
                placeholder="Confirm your password"
            >
        </div>
    </div>

    <button type="submit" class="btn btn-primary">
        Create Account
    </button>
</form>
@endsection

@section('auth-links')
    <p>Already have an account? <a href="{{ route('login') }}">Sign in here</a></p>
@endsection
