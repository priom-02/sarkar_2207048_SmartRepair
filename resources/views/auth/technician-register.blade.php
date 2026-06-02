<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Technician Registration - SmartRepair</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <style>
            .tech-form-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 1.5rem;
            }
            
            @media (max-width: 767px) {
                .tech-form-grid {
                    grid-template-columns: 1fr;
                }
            }
            
            .form-section {
                margin-bottom: 2rem;
                padding-bottom: 2rem;
                border-bottom: 1px solid var(--color-border-light);
            }
            
            .form-section:last-child {
                border-bottom: none;
            }
            
            .section-title {
                text-transform: uppercase;
                font-size: 0.875rem;
                color: var(--color-accent);
                font-weight: var(--font-weight-bold);
                margin-bottom: 1.5rem;
                letter-spacing: 0.05em;
            }
            
            .skills-container {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }
            
            @media (max-width: 767px) {
                .skills-container {
                    grid-template-columns: 1fr;
                }
            }
            
            .skill-checkbox {
                display: flex;
                align-items: center;
                gap: 0.75rem;
            }
            
            .skill-checkbox input[type="checkbox"] {
                width: 1.25rem;
                height: 1.25rem;
                accent-color: var(--color-accent);
                cursor: pointer;
            }
            
            .skill-checkbox label {
                cursor: pointer;
                font-size: 0.95rem;
            }
            
            .range-input-group {
                display: flex;
                align-items: center;
                gap: 1rem;
            }
            
            .range-input-group input[type="range"] {
                flex: 1;
                height: 4px;
                cursor: pointer;
            }
            
            .range-value {
                min-width: 3rem;
                text-align: right;
                color: var(--color-accent);
                font-weight: var(--font-weight-bold);
            }
        </style>
    </head>
    <body style="background-color: var(--color-dark-base);">
        <!-- Navigation -->
        <nav class="nav-bar">
            <div class="nav-container">
                <a href="/" class="logo">
                    <span class="logo-accent">SMART</span><span class="logo-white">REPAIR</span>
                </a>
                <div class="nav-links">
                    <a href="{{ route('login') }}" class="btn btn-secondary" style="padding: 0.75rem 1.5rem; font-size: 0.875rem;">SIGN IN</a>
                </div>
            </div>
        </nav>

        <!-- Registration Form -->
        <div style="min-height: 100vh; display: flex; align-items: center; padding: 2rem; padding-top: 8rem;">
            <div class="container" style="max-width: 800px;">
                <!-- Header -->
                <div style="margin-bottom: 3rem; text-align: center;">
                    <h1 class="display-lg" style="margin-bottom: 1rem;">JOIN AS A TECHNICIAN</h1>
                    <p class="text-secondary" style="font-size: 1rem;">Create your professional account and start accepting repair requests</p>
                </div>

                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="card" style="padding: 1.5rem; margin-bottom: 2rem; background-color: rgba(255, 62, 0, 0.1); border: 1px solid var(--color-accent);">
                        <p style="color: var(--color-accent); font-weight: var(--font-weight-bold); margin-bottom: 1rem;">Please fix the following errors:</p>
                        <ul style="list-style: none; padding: 0;">
                            @foreach ($errors->all() as $error)
                                <li style="padding: 0.5rem 0; color: var(--color-text-secondary);">• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Registration Form -->
                <form action="{{ route('technician.register.store') }}" method="POST" class="card" style="padding: 2.5rem;">
                    @csrf

                    <!-- SECTION 1: BASIC INFORMATION -->
                    <div class="form-section">
                        <h3 class="section-title">Basic Information</h3>
                        
                        <div class="tech-form-grid">
                            <div class="form-group">
                                <label for="name" style="text-transform: uppercase; font-size: 0.875rem;">Full Name</label>
                                <input 
                                    type="text" 
                                    id="name" 
                                    name="name" 
                                    value="{{ old('name') }}"
                                    required 
                                    style="width: 100%; padding: 0.875rem; border: 1px solid var(--color-border-light); background-color: var(--color-dark-secondary); color: var(--color-text-primary);"
                                    placeholder="Your full name"
                                />
                            </div>

                            <div class="form-group">
                                <label for="email" style="text-transform: uppercase; font-size: 0.875rem;">Email Address</label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    value="{{ old('email') }}"
                                    required 
                                    style="width: 100%; padding: 0.875rem; border: 1px solid var(--color-border-light); background-color: var(--color-dark-secondary); color: var(--color-text-primary);"
                                    placeholder="you@example.com"
                                />
                            </div>

                            <div class="form-group">
                                <label for="phone" style="text-transform: uppercase; font-size: 0.875rem;">Phone Number</label>
                                <input 
                                    type="tel" 
                                    id="phone" 
                                    name="phone" 
                                    value="{{ old('phone') }}"
                                    required 
                                    style="width: 100%; padding: 0.875rem; border: 1px solid var(--color-border-light); background-color: var(--color-dark-secondary); color: var(--color-text-primary);"
                                    placeholder="+1 (555) 000-0000"
                                />
                            </div>

                            <div class="form-group">
                                <label for="address" style="text-transform: uppercase; font-size: 0.875rem;">Service Area Address</label>
                                <input 
                                    type="text" 
                                    id="address" 
                                    name="address" 
                                    value="{{ old('address') }}"
                                    required 
                                    style="width: 100%; padding: 0.875rem; border: 1px solid var(--color-border-light); background-color: var(--color-dark-secondary); color: var(--color-text-primary);"
                                    placeholder="Your primary service location"
                                />
                            </div>
                        </div>

                        <div class="form-group" style="margin-top: 1.5rem;">
                            <label for="bio" style="text-transform: uppercase; font-size: 0.875rem;">Professional Bio (Optional)</label>
                            <textarea 
                                id="bio" 
                                name="bio" 
                                rows="3"
                                style="width: 100%; padding: 0.875rem; border: 1px solid var(--color-border-light); background-color: var(--color-dark-secondary); color: var(--color-text-primary); font-family: inherit;"
                                placeholder="Tell customers about your experience and expertise..."
                            >{{ old('bio') }}</textarea>
                        </div>
                    </div>

                    <!-- SECTION 2: PROFESSIONAL CREDENTIALS -->
                    <div class="form-section">
                        <h3 class="section-title">Professional Credentials</h3>
                        
                        <div class="tech-form-grid">
                            <div class="form-group">
                                <label for="years_of_experience" style="text-transform: uppercase; font-size: 0.875rem;">Years of Experience</label>
                                <input 
                                    type="number" 
                                    id="years_of_experience" 
                                    name="years_of_experience" 
                                    value="{{ old('years_of_experience', 0) }}"
                                    min="0" 
                                    max="70" 
                                    required 
                                    style="width: 100%; padding: 0.875rem; border: 1px solid var(--color-border-light); background-color: var(--color-dark-secondary); color: var(--color-text-primary);"
                                />
                            </div>

                            <div class="form-group">
                                <label for="license_number" style="text-transform: uppercase; font-size: 0.875rem;">License/Certification Number (Optional)</label>
                                <input 
                                    type="text" 
                                    id="license_number" 
                                    name="license_number" 
                                    value="{{ old('license_number') }}"
                                    style="width: 100%; padding: 0.875rem; border: 1px solid var(--color-border-light); background-color: var(--color-dark-secondary); color: var(--color-text-primary);"
                                    placeholder="e.g., LIC-12345"
                                />
                            </div>
                        </div>

                        <div class="form-group" style="margin-top: 1.5rem;">
                            <label for="hourly_rate" style="text-transform: uppercase; font-size: 0.875rem;">Hourly Rate: $<span id="rateDisplay">50</span>/hour</label>
                            <input 
                                type="range" 
                                id="hourly_rate" 
                                name="hourly_rate" 
                                min="10" 
                                max="500" 
                                step="5" 
                                value="{{ old('hourly_rate', 50) }}"
                                style="width: 100%; height: 4px; cursor: pointer;"
                                oninput="document.getElementById('rateDisplay').textContent = this.value"
                            />
                            <p style="font-size: 0.875rem; color: var(--color-text-secondary); margin-top: 0.5rem;">Set your hourly service rate</p>
                        </div>
                    </div>

                    <!-- SECTION 3: SKILLS -->
                    <div class="form-section">
                        <h3 class="section-title">Service Skills (Select At Least 1)</h3>
                        
                        <div class="skills-container">
                            @foreach (['Plumbing', 'Appliance Repair', 'Electrical', 'Locksmith'] as $skill)
                                <div class="skill-checkbox">
                                    <input 
                                        type="checkbox" 
                                        id="skill_{{ str_replace(' ', '_', $skill) }}" 
                                        name="skills[]" 
                                        value="{{ $skill }}"
                                        {{ in_array($skill, old('skills', [])) ? 'checked' : '' }}
                                    />
                                    <label for="skill_{{ str_replace(' ', '_', $skill) }}">{{ $skill }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- SECTION 4: SECURITY -->
                    <div class="form-section">
                        <h3 class="section-title">Security</h3>
                        
                        <div class="tech-form-grid">
                            <div class="form-group">
                                <label for="password" style="text-transform: uppercase; font-size: 0.875rem;">Password</label>
                                <input 
                                    type="password" 
                                    id="password" 
                                    name="password" 
                                    required 
                                    style="width: 100%; padding: 0.875rem; border: 1px solid var(--color-border-light); background-color: var(--color-dark-secondary); color: var(--color-text-primary);"
                                    placeholder="Min. 8 characters"
                                />
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation" style="text-transform: uppercase; font-size: 0.875rem;">Confirm Password</label>
                                <input 
                                    type="password" 
                                    id="password_confirmation" 
                                    name="password_confirmation" 
                                    required 
                                    style="width: 100%; padding: 0.875rem; border: 1px solid var(--color-border-light); background-color: var(--color-dark-secondary); color: var(--color-text-primary);"
                                    placeholder="Confirm password"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                        <button 
                            type="submit" 
                            class="btn btn-primary" 
                            style="flex: 1; padding: 1rem; font-size: 1rem;"
                        >
                            CREATE TECHNICIAN ACCOUNT
                        </button>
                    </div>

                    <!-- Sign In Link -->
                    <div style="text-align: center; margin-top: 1.5rem;">
                        <p class="text-secondary">
                            Already have an account? 
                            <a href="{{ route('login') }}" style="color: var(--color-accent); text-decoration: none; font-weight: var(--font-weight-bold);">SIGN IN HERE</a>
                        </p>
                    </div>
                </form>

                <!-- Customer Registration Link -->
                <div style="text-align: center; margin-top: 2rem;">
                    <p class="text-secondary">
                        Looking to book repairs instead? 
                        <a href="{{ route('register') }}" style="color: var(--color-accent); text-decoration: none; font-weight: var(--font-weight-bold);">SIGN UP AS A CUSTOMER</a>
                    </p>
                </div>
            </div>
        </div>
    </body>
</html>
