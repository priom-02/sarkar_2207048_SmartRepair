<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Register - SmartRepair</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    </head>
    <body>
        <div class="auth-container">
            <div class="auth-box">
                <div class="auth-header">
                    <h1 class="display-lg">CREATE ACCOUNT</h1>
                    <p>Join thousands of users finding trusted repair services</p>
                </div>

                <form method="POST" action="{{ route('register.store') }}" class="auth-form">
                    @csrf

                    @if ($errors->any())
                        <div class="error-box" style="background-color: rgba(255, 62, 0, 0.1); border: 1px solid var(--color-accent); padding: 1rem; margin-bottom: 1.5rem; color: var(--color-accent); font-size: 0.875rem;">
                            <strong>Registration failed:</strong>
                            <ul style="list-style: none; padding: 0.5rem 0 0 0; margin: 0;">
                                @foreach ($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="name">FULL NAME</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            placeholder="John Doe"
                            value="{{ old('name') }}"
                            required
                            autofocus
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">EMAIL ADDRESS</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            placeholder="your@email.com"
                            value="{{ old('email') }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="phone">PHONE NUMBER</label>
                        <input 
                            type="tel" 
                            id="phone" 
                            name="phone" 
                            placeholder="(123) 456-7890"
                            value="{{ old('phone') }}"
                        >
                    </div>

                    <div class="form-group">
                        <label for="address">ADDRESS</label>
                        <textarea 
                            id="address" 
                            name="address" 
                            placeholder="Street address, city, zip code..."
                            rows="2"
                        >{{ old('address') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="password">PASSWORD</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="••••••••"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">CONFIRM PASSWORD</label>
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            placeholder="••••••••"
                            required
                        >
                    </div>

                    <div class="form-group checkbox">
                        <input type="checkbox" id="terms" name="terms" required>
                        <label for="terms">I agree to <a href="#" class="link-accent">Terms of Service</a> and <a href="#" class="link-accent">Privacy Policy</a></label>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">CREATE ACCOUNT</button>
                </form>

                <div class="auth-footer">
                    <p>Already have an account? <a href="{{ route('login') }}" class="accent-text">Sign in</a></p>
                </div>
            </div>
        </div>
    </body>
</html>
