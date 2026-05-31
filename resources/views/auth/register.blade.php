<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SmartRepair</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @endif
</head>
<body style="min-height: 100vh; display: flex; align-items: center; justify-content: center;">
    <div style="width: 100%; max-width: 28rem; padding: 1.5rem;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 class="display-md mb-4"><span class="text-accent">SMART</span>REPAIR</h1>
            <p class="text-secondary">Create your account</p>
        </div>
        
        <form class="card p-8" style="display: flex; flex-direction: column; gap: 1.5rem;">
            <div>
                <label class="font-semibold uppercase mb-2" style="display: block; font-size: 0.875rem; margin-bottom: 0.5rem;">Full Name</label>
                <input type="text" required style="width: 100%; background-color: var(--color-dark-secondary); border: 1px solid var(--color-border-light); padding: 0.5rem 1rem; color: var(--color-text-primary);" placeholder="Your Name">
            </div>
            
            <div>
                <label class="font-semibold uppercase mb-2" style="display: block; font-size: 0.875rem; margin-bottom: 0.5rem;">Email</label>
                <input type="email" required style="width: 100%; background-color: var(--color-dark-secondary); border: 1px solid var(--color-border-light); padding: 0.5rem 1rem; color: var(--color-text-primary);" placeholder="your@email.com">
            </div>
            
            <div>
                <label class="font-semibold uppercase mb-2" style="display: block; font-size: 0.875rem; margin-bottom: 0.5rem;">Password</label>
                <input type="password" required style="width: 100%; background-color: var(--color-dark-secondary); border: 1px solid var(--color-border-light); padding: 0.5rem 1rem; color: var(--color-text-primary);" placeholder="••••••••">
            </div>
            
            <button type="submit" class="btn btn-primary btn-large" style="width: 100%;">
                CREATE ACCOUNT
            </button>
        </form>
        
        <div style="text-align: center; margin-top: 1.5rem;">
            <p class="text-secondary">
                Already have an account? 
                <a href="{{ route('login') }}" class="text-accent font-semibold">SIGN IN</a>
            </p>
        </div>
    </div>
</body>
</html>
