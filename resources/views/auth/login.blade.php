<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login - SmartRepair</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    </head>
    <body>
        <div class="auth-container">
            <div class="auth-box">
                <div class="auth-header">
                    <h1 class="display-lg">SIGN IN</h1>
                    <p>Access your account to manage repairs</p>
                </div>

                <form method="POST" action="{{ route('login.store') }}" class="auth-form">
                    @csrf

                    @if ($errors->any())
                        <div class="error-box" style="background-color: rgba(255, 62, 0, 0.1); border: 1px solid var(--color-accent); padding: 1rem; margin-bottom: 1.5rem; color: var(--color-accent); font-size: 0.875rem;">
                            <strong>Login failed:</strong>
                            <ul style="list-style: none; padding: 0.5rem 0 0 0; margin: 0;">
                                @foreach ($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="email">EMAIL ADDRESS</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            placeholder="your@email.com"
                            value="{{ old('email') }}"
                            required
                            autofocus
                        >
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

                    <div class="form-group checkbox">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Remember me</label>
                    </div>

                    <div class="form-group link">
                        <a href="#" class="link-accent">Forgot password?</a>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">SIGN IN</button>
                </form>

                <div class="auth-footer">
                    <p>Don't have an account? <a href="{{ route('register') }}" class="accent-text">Create one</a></p>
                </div>
            </div>
        </div>
    </body>
</html>
