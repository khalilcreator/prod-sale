@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="welcome-section">
    <h1 class="welcome-title">Welcome back, {{ $user->first_name ?? $user->name }}!</h1>
    <p class="welcome-subtitle">Here's your account overview</p>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Account Information</h2>
        <p class="card-subtitle">Your personal details and account status</p>
    </div>
    
    <div class="user-info">
        <div class="info-item">
            <span class="info-label">Full Name</span>
            <span class="info-value">{{ $user->name }}</span>
        </div>
        
        <div class="info-item">
            <span class="info-label">Email Address</span>
            <span class="info-value">{{ $user->email }}</span>
        </div>
        
        @if($user->phone)
        <div class="info-item">
            <span class="info-label">Phone Number</span>
            <span class="info-value">{{ $user->phone }}</span>
        </div>
        @endif
        
        @if($user->date_of_birth)
        <div class="info-item">
            <span class="info-label">Date of Birth</span>
            <span class="info-value">{{ $user->date_of_birth->format('F j, Y') }}</span>
        </div>
        @endif
        
        @if($user->gender)
        <div class="info-item">
            <span class="info-label">Gender</span>
            <span class="info-value">{{ ucfirst($user->gender) }}</span>
        </div>
        @endif
        
        @if($user->city || $user->state || $user->country)
        <div class="info-item">
            <span class="info-label">Location</span>
            <span class="info-value">
                @if($user->city){{ $user->city }}@endif
                @if($user->city && $user->state), @endif
                @if($user->state){{ $user->state }}@endif
                @if(($user->city || $user->state) && $user->country), @endif
                @if($user->country){{ $user->country }}@endif
            </span>
        </div>
        @endif
        
        <div class="info-item">
            <span class="info-label">Account Status</span>
            <span class="info-value">
                <span style="color: {{ $user->is_active ? '#28a745' : '#dc3545' }}; font-weight: 600;">
                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                </span>
            </span>
        </div>
        
        <div class="info-item">
            <span class="info-label">Member Since</span>
            <span class="info-value">{{ $user->created_at->format('F j, Y') }}</span>
        </div>
    </div>
    
    <div class="actions">
        <a href="{{ route('profile') }}" class="btn btn-primary">Edit Profile</a>
        <a href="#" class="btn btn-secondary">Account Settings</a>
    </div>
</div>
@endsection