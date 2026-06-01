<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Edit Profile - SmartRepair</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    </head>
    <body>
        <!-- Navigation -->
        <nav class="nav-bar">
            <div class="nav-container">
                <a href="/" class="logo">
                    <span class="logo-accent">SMART</span><span class="logo-white">REPAIR</span>
                </a>
                <div class="nav-links">
                    <a href="/dashboard">Dashboard</a>
                    <span class="user-name">{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary" style="padding: 0.75rem 1.5rem; font-size: 0.875rem;">SIGN OUT</button>
                    </form>
                </div>
            </div>
        </nav>

        <!-- Edit Profile Content -->
        <div style="padding-top: 6rem; padding-bottom: 4rem;">
            <div class="container" style="max-width: 600px;">
                <!-- Back Link -->
                <a href="/profile" style="display: inline-block; margin-bottom: 2rem; color: var(--color-text-secondary); font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.05em; transition: color 0.2s ease;" onmouseover="this.style.color='var(--color-accent)'" onmouseout="this.style.color='var(--color-text-secondary)'">← BACK TO PROFILE</a>

                <!-- Edit Profile Header -->
                <div style="margin-bottom: 3rem;">
                    <h1 class="display-lg" style="margin-bottom: 1rem;">EDIT PROFILE</h1>
                    <p class="text-secondary">Update your personal information and profile picture</p>
                </div>

                <!-- Error Messages -->
                @if($errors->any())
                    <div style="background-color: rgba(255, 62, 0, 0.1); border: 1px solid var(--color-accent); border-left: 4px solid var(--color-accent); padding: 1.5rem; margin-bottom: 2rem; border-radius: 0;">
                        <p style="color: var(--color-accent); font-weight: bold; margin-bottom: 0.5rem;">❌ Errors:</p>
                        @foreach($errors->all() as $error)
                            <p style="color: var(--color-text-secondary); font-size: 0.875rem; margin-bottom: 0.25rem;">• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @if(session('success'))
                    <div style="background-color: rgba(76, 175, 80, 0.1); border: 1px solid #4caf50; border-left: 4px solid #4caf50; padding: 1.5rem; margin-bottom: 2rem; border-radius: 0;">
                        <p style="color: #4caf50; font-weight: bold;">✅ {{ session('success') }}</p>
                    </div>
                @endif

                <!-- Edit Profile Form -->
                <div class="profile-card" style="margin-bottom: 3rem;">
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 2rem;">
                        @csrf
                        @method('PUT')

                        <!-- Profile Picture Section -->
                        <div>
                            <h2 class="display-md" style="margin-bottom: 2rem; border-bottom: 1px solid var(--color-border-light); padding-bottom: 1.5rem;">PROFILE PICTURE</h2>
                            
                            <div style="display: flex; align-items: center; gap: 2rem;">
                                <!-- Current Picture -->
                                <div style="text-align: center;">
                                    @if(Auth::user()->profile_picture)
                                        <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" alt="Profile" style="width: 120px; height: 120px; border-radius: 8px; object-fit: cover; border: 2px solid var(--color-border-light);">
                                    @else
                                        <div style="width: 120px; height: 120px; border-radius: 8px; background-color: var(--color-dark-tertiary); border: 2px solid var(--color-border-light); display: flex; align-items: center; justify-content: center; font-size: 2.5rem; color: var(--color-text-secondary);">
                                            👤
                                        </div>
                                    @endif
                                    <p class="text-secondary" style="font-size: 0.75rem; margin-top: 0.5rem;">CURRENT PICTURE</p>
                                </div>

                                <!-- Upload Input -->
                                <div style="flex: 1;">
                                    <label for="profile_picture" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary); display: block; margin-bottom: 0.5rem;">UPLOAD NEW PICTURE</label>
                                    <input type="file" name="profile_picture" id="profile_picture" accept="image/*" style="display: block; width: 100%; padding: 1rem; background-color: var(--color-dark-tertiary); border: 2px dashed var(--color-border-light); color: var(--color-text-primary); font-size: 0.875rem; cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.borderColor='var(--color-accent)'" onmouseout="this.style.borderColor='var(--color-border-light)'">
                                    <p class="text-secondary" style="font-size: 0.75rem; margin-top: 0.5rem;">JPG, PNG, GIF (Max 2MB)</p>
                                    @error('profile_picture')
                                        <p style="color: var(--color-accent); font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Personal Information Section -->
                        <div>
                            <h2 class="display-md" style="margin-bottom: 2rem; border-bottom: 1px solid var(--color-border-light); padding-bottom: 1.5rem;">PERSONAL INFORMATION</h2>
                            
                            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                                <!-- Name Field -->
                                <div class="form-group">
                                    <label for="name" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary); display: block; margin-bottom: 0.5rem;">FULL NAME</label>
                                    <input type="text" name="name" id="name" value="{{ old('name', Auth::user()->name) }}" required style="width: 100%; background-color: var(--color-dark-tertiary); border: 1px solid var(--color-border-light); color: var(--color-text-primary); padding: 0.75rem 1rem; font-size: 1rem; transition: all 0.2s ease;">
                                    @error('name')
                                        <p style="color: var(--color-accent); font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Email Field -->
                                <div class="form-group">
                                    <label for="email" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary); display: block; margin-bottom: 0.5rem;">EMAIL ADDRESS</label>
                                    <input type="email" name="email" id="email" value="{{ old('email', Auth::user()->email) }}" required style="width: 100%; background-color: var(--color-dark-tertiary); border: 1px solid var(--color-border-light); color: var(--color-text-primary); padding: 0.75rem 1rem; font-size: 1rem; transition: all 0.2s ease;">
                                    @error('email')
                                        <p style="color: var(--color-accent); font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Phone Field -->
                                <div class="form-group">
                                    <label for="phone" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary); display: block; margin-bottom: 0.5rem;">PHONE NUMBER</label>
                                    <input type="tel" name="phone" id="phone" value="{{ old('phone', Auth::user()->phone) }}" style="width: 100%; background-color: var(--color-dark-tertiary); border: 1px solid var(--color-border-light); color: var(--color-text-primary); padding: 0.75rem 1rem; font-size: 1rem; transition: all 0.2s ease;">
                                    @error('phone')
                                        <p style="color: var(--color-accent); font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Address Field -->
                                <div class="form-group">
                                    <label for="address" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary); display: block; margin-bottom: 0.5rem;">ADDRESS</label>
                                    <textarea name="address" id="address" rows="2" placeholder="Street address, city, zip code..." style="width: 100%; background-color: var(--color-dark-tertiary); border: 1px solid var(--color-border-light); color: var(--color-text-primary); padding: 0.75rem 1rem; font-size: 1rem; font-family: var(--font-family); transition: all 0.2s ease;">{{ old('address', Auth::user()->address) }}</textarea>
                                    @error('address')
                                        <p style="color: var(--color-accent); font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Bio Field -->
                                <div class="form-group">
                                    <label for="bio" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary); display: block; margin-bottom: 0.5rem;">BIO</label>
                                    <textarea name="bio" id="bio" rows="3" placeholder="Tell us about yourself..." style="width: 100%; background-color: var(--color-dark-tertiary); border: 1px solid var(--color-border-light); color: var(--color-text-primary); padding: 0.75rem 1rem; font-size: 1rem; font-family: var(--font-family); transition: all 0.2s ease;">{{ old('bio', Auth::user()->bio) }}</textarea>
                                    @error('bio')
                                        <p style="color: var(--color-accent); font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div style="display: flex; gap: 1rem; justify-content: flex-end; border-top: 1px solid var(--color-border-light); padding-top: 2rem;">
                            <a href="/profile" class="btn btn-secondary">CANCEL</a>
                            <button type="submit" class="btn btn-primary">SAVE CHANGES</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer style="padding: 2rem 1.5rem; text-align: center; border-top: 1px solid var(--color-border-light); background-color: var(--color-dark-secondary);">
            <p class="text-secondary" style="font-size: 0.75rem;">&copy; 2024 SmartRepair. All rights reserved.</p>
        </footer>
    </body>
</html>
