@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<div class="welcome-section">
    <h1 class="welcome-title">Edit Profile</h1>
    <p class="welcome-subtitle">Update your personal information</p>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Personal Information</h2>
        <p class="card-subtitle">Update your account details</p>
    </div>
    
    <form method="POST" action="{{ route('profile') }}">
        @csrf
        @method('PUT')
        
        <!-- Basic Information -->
        <div style="margin-bottom: 30px;">
            <h3 style="font-size: 18px; font-weight: 600; color: #333; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #e1e5e9;">Basic Information</h3>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label for="name" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333; font-size: 14px;">Full Name <span style="color: #e74c3c;">*</span></label>
                    <input 
                        id="name" 
                        type="text" 
                        name="name" 
                        value="{{ old('name', $user->name) }}" 
                        required 
                        style="width: 100%; padding: 12px 16px; border: 2px solid #e1e5e9; border-radius: 10px; font-size: 16px; background: #f8f9fa; transition: all 0.3s ease;"
                        onfocus="this.style.outline='none'; this.style.borderColor='#667eea'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)';"
                        onblur="this.style.borderColor='#e1e5e9'; this.style.background='#f8f9fa'; this.style.boxShadow='none';"
                    >
                    @error('name')
                        <span style="color: #e74c3c; font-size: 14px; margin-top: 5px; display: block;">{{ $message }}</span>
                    @enderror
                </div>
                
                <div>
                    <label for="email" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333; font-size: 14px;">Email Address <span style="color: #e74c3c;">*</span></label>
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email', $user->email) }}" 
                        required 
                        style="width: 100%; padding: 12px 16px; border: 2px solid #e1e5e9; border-radius: 10px; font-size: 16px; background: #f8f9fa; transition: all 0.3s ease;"
                        onfocus="this.style.outline='none'; this.style.borderColor='#667eea'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)';"
                        onblur="this.style.borderColor='#e1e5e9'; this.style.background='#f8f9fa'; this.style.boxShadow='none';"
                    >
                    @error('email')
                        <span style="color: #e74c3c; font-size: 14px; margin-top: 5px; display: block;">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label for="first_name" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333; font-size: 14px;">First Name <span style="color: #e74c3c;">*</span></label>
                    <input 
                        id="first_name" 
                        type="text" 
                        name="first_name" 
                        value="{{ old('first_name', $user->first_name) }}" 
                        required 
                        style="width: 100%; padding: 12px 16px; border: 2px solid #e1e5e9; border-radius: 10px; font-size: 16px; background: #f8f9fa; transition: all 0.3s ease;"
                        onfocus="this.style.outline='none'; this.style.borderColor='#667eea'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)';"
                        onblur="this.style.borderColor='#e1e5e9'; this.style.background='#f8f9fa'; this.style.boxShadow='none';"
                    >
                    @error('first_name')
                        <span style="color: #e74c3c; font-size: 14px; margin-top: 5px; display: block;">{{ $message }}</span>
                    @enderror
                </div>
                
                <div>
                    <label for="last_name" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333; font-size: 14px;">Last Name <span style="color: #e74c3c;">*</span></label>
                    <input 
                        id="last_name" 
                        type="text" 
                        name="last_name" 
                        value="{{ old('last_name', $user->last_name) }}" 
                        required 
                        style="width: 100%; padding: 12px 16px; border: 2px solid #e1e5e9; border-radius: 10px; font-size: 16px; background: #f8f9fa; transition: all 0.3s ease;"
                        onfocus="this.style.outline='none'; this.style.borderColor='#667eea'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)';"
                        onblur="this.style.borderColor='#e1e5e9'; this.style.background='#f8f9fa'; this.style.boxShadow='none';"
                    >
                    @error('last_name')
                        <span style="color: #e74c3c; font-size: 14px; margin-top: 5px; display: block;">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            <div>
                <label for="phone" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333; font-size: 14px;">Phone Number</label>
                <input 
                    id="phone" 
                    type="tel" 
                    name="phone" 
                    value="{{ old('phone', $user->phone) }}" 
                    style="width: 100%; padding: 12px 16px; border: 2px solid #e1e5e9; border-radius: 10px; font-size: 16px; background: #f8f9fa; transition: all 0.3s ease;"
                    onfocus="this.style.outline='none'; this.style.borderColor='#667eea'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)';"
                    onblur="this.style.borderColor='#e1e5e9'; this.style.background='#f8f9fa'; this.style.boxShadow='none';"
                >
                @error('phone')
                    <span style="color: #e74c3c; font-size: 14px; margin-top: 5px; display: block;">{{ $message }}</span>
                @enderror
            </div>
        </div>
        
        <!-- Personal Details -->
        <div style="margin-bottom: 30px;">
            <h3 style="font-size: 18px; font-weight: 600; color: #333; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #e1e5e9;">Personal Details</h3>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label for="date_of_birth" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333; font-size: 14px;">Date of Birth</label>
                    <input 
                        id="date_of_birth" 
                        type="date" 
                        name="date_of_birth" 
                        value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}" 
                        style="width: 100%; padding: 12px 16px; border: 2px solid #e1e5e9; border-radius: 10px; font-size: 16px; background: #f8f9fa; transition: all 0.3s ease;"
                        onfocus="this.style.outline='none'; this.style.borderColor='#667eea'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)';"
                        onblur="this.style.borderColor='#e1e5e9'; this.style.background='#f8f9fa'; this.style.boxShadow='none';"
                    >
                    @error('date_of_birth')
                        <span style="color: #e74c3c; font-size: 14px; margin-top: 5px; display: block;">{{ $message }}</span>
                    @enderror
                </div>
                
                <div>
                    <label for="gender" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333; font-size: 14px;">Gender</label>
                    <select 
                        id="gender" 
                        name="gender" 
                        style="width: 100%; padding: 12px 16px; border: 2px solid #e1e5e9; border-radius: 10px; font-size: 16px; background: #f8f9fa; transition: all 0.3s ease;"
                        onfocus="this.style.outline='none'; this.style.borderColor='#667eea'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)';"
                        onblur="this.style.borderColor='#e1e5e9'; this.style.background='#f8f9fa'; this.style.boxShadow='none';"
                    >
                        <option value="">Select Gender</option>
                        <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ old('gender', $user->gender) == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('gender')
                        <span style="color: #e74c3c; font-size: 14px; margin-top: 5px; display: block;">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
        
        <!-- Address Information -->
        <div style="margin-bottom: 30px;">
            <h3 style="font-size: 18px; font-weight: 600; color: #333; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #e1e5e9;">Address Information</h3>
            
            <div style="margin-bottom: 20px;">
                <label for="address" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333; font-size: 14px;">Address</label>
                <textarea 
                    id="address" 
                    name="address" 
                    rows="3" 
                    style="width: 100%; padding: 12px 16px; border: 2px solid #e1e5e9; border-radius: 10px; font-size: 16px; background: #f8f9fa; transition: all 0.3s ease; resize: vertical;"
                    onfocus="this.style.outline='none'; this.style.borderColor='#667eea'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)';"
                    onblur="this.style.borderColor='#e1e5e9'; this.style.background='#f8f9fa'; this.style.boxShadow='none';"
                >{{ old('address', $user->address) }}</textarea>
                @error('address')
                    <span style="color: #e74c3c; font-size: 14px; margin-top: 5px; display: block;">{{ $message }}</span>
                @enderror
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label for="city" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333; font-size: 14px;">City</label>
                    <input 
                        id="city" 
                        type="text" 
                        name="city" 
                        value="{{ old('city', $user->city) }}" 
                        style="width: 100%; padding: 12px 16px; border: 2px solid #e1e5e9; border-radius: 10px; font-size: 16px; background: #f8f9fa; transition: all 0.3s ease;"
                        onfocus="this.style.outline='none'; this.style.borderColor='#667eea'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)';"
                        onblur="this.style.borderColor='#e1e5e9'; this.style.background='#f8f9fa'; this.style.boxShadow='none';"
                    >
                    @error('city')
                        <span style="color: #e74c3c; font-size: 14px; margin-top: 5px; display: block;">{{ $message }}</span>
                    @enderror
                </div>
                
                <div>
                    <label for="state" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333; font-size: 14px;">State/Province</label>
                    <input 
                        id="state" 
                        type="text" 
                        name="state" 
                        value="{{ old('state', $user->state) }}" 
                        style="width: 100%; padding: 12px 16px; border: 2px solid #e1e5e9; border-radius: 10px; font-size: 16px; background: #f8f9fa; transition: all 0.3s ease;"
                        onfocus="this.style.outline='none'; this.style.borderColor='#667eea'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)';"
                        onblur="this.style.borderColor='#e1e5e9'; this.style.background='#f8f9fa'; this.style.boxShadow='none';"
                    >
                    @error('state')
                        <span style="color: #e74c3c; font-size: 14px; margin-top: 5px; display: block;">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label for="country" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333; font-size: 14px;">Country</label>
                    <input 
                        id="country" 
                        type="text" 
                        name="country" 
                        value="{{ old('country', $user->country) }}" 
                        style="width: 100%; padding: 12px 16px; border: 2px solid #e1e5e9; border-radius: 10px; font-size: 16px; background: #f8f9fa; transition: all 0.3s ease;"
                        onfocus="this.style.outline='none'; this.style.borderColor='#667eea'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)';"
                        onblur="this.style.borderColor='#e1e5e9'; this.style.background='#f8f9fa'; this.style.boxShadow='none';"
                    >
                    @error('country')
                        <span style="color: #e74c3c; font-size: 14px; margin-top: 5px; display: block;">{{ $message }}</span>
                    @enderror
                </div>
                
                <div>
                    <label for="postal_code" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333; font-size: 14px;">Postal Code</label>
                    <input 
                        id="postal_code" 
                        type="text" 
                        name="postal_code" 
                        value="{{ old('postal_code', $user->postal_code) }}" 
                        style="width: 100%; padding: 12px 16px; border: 2px solid #e1e5e9; border-radius: 10px; font-size: 16px; background: #f8f9fa; transition: all 0.3s ease;"
                        onfocus="this.style.outline='none'; this.style.borderColor='#667eea'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)';"
                        onblur="this.style.borderColor='#e1e5e9'; this.style.background='#f8f9fa'; this.style.boxShadow='none';"
                    >
                    @error('postal_code')
                        <span style="color: #e74c3c; font-size: 14px; margin-top: 5px; display: block;">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
        
        <div style="display: flex; gap: 15px; justify-content: center; margin-top: 30px;">
            <button type="submit" class="btn btn-primary">Update Profile</button>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
