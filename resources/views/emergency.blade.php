<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Emergency Service - SmartRepair</title>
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
                    <a href="/#services">Services</a>
                    <a href="/#how-it-works">How It Works</a>
                    <a href="{{ route('login') }}" class="btn-secondary">Sign In</a>
                </div>
            </div>
        </nav>

        <!-- Emergency Hero -->
        <section class="hero-section" style="padding-top: 8rem;">
            <div class="hero-content">
                <h1 class="display-xl">URGENT REPAIR NEEDED?</h1>
                <p class="hero-subtitle">24/7 Emergency Service - Fast Response Guaranteed</p>
                <div class="hero-cta">
                    <a href="tel:+1234567890" class="btn-primary btn-large">CALL NOW</a>
                </div>
            </div>
        </section>

        <!-- Service Request Form -->
        <section class="emergency-form-section" style="padding: 4rem 1.5rem; background-color: var(--color-dark-secondary);">
            <div class="container">
                <div class="form-box" style="max-width: 32rem; margin: 0 auto;">
                    <h2 class="display-md" style="margin-bottom: 1.5rem;">DESCRIBE YOUR EMERGENCY</h2>
                    
                    <form class="auth-form" style="gap: 1.5rem;">
                        <div class="form-group">
                            <label for="service-type">SERVICE TYPE</label>
                            <select id="service-type" name="service_type" required>
                                <option value="">Select a service...</option>
                                <option value="plumbing">Plumbing</option>
                                <option value="electrical">Electrical</option>
                                <option value="appliance">Appliance Repair</option>
                                <option value="hvac">HVAC Service</option>
                                <option value="locksmith">Locksmith</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="description">DESCRIBE THE ISSUE</label>
                            <textarea id="description" name="description" rows="4" placeholder="Tell us what's wrong..." required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="location">YOUR LOCATION</label>
                            <input type="text" id="location" name="location" placeholder="Enter your address" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">PHONE NUMBER</label>
                            <input type="tel" id="phone" name="phone" placeholder="+1 (555) 000-0000" required>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">SEND EMERGENCY REQUEST</button>
                    </form>

                    <div class="divider-text" style="margin-top: 2rem;">
                        <span>OR CALL IMMEDIATELY</span>
                    </div>
                    
                    <a href="tel:+1234567890" class="btn btn-secondary" style="width: 100%; text-align: center; padding: 1rem;">📞 +1 (555) 0000</a>
                </div>
            </div>
        </section>

        <!-- Why Choose Us -->
        <section style="padding: 4rem 1.5rem;">
            <div class="container">
                <h2 class="display-lg" style="text-align: center; margin-bottom: 3rem;">WHY CHOOSE SMARTREPAIR FOR EMERGENCIES</h2>
                <div class="grid grid-cols-3" style="gap: 2rem;">
                    <div class="card" style="padding: 2rem;">
                        <div class="service-icon" style="font-size: 3rem; margin-bottom: 1rem;">⚡</div>
                        <h3 style="margin-bottom: 1rem;">FAST RESPONSE</h3>
                        <p>Average response time under 30 minutes in your area</p>
                    </div>
                    <div class="card" style="padding: 2rem;">
                        <div class="service-icon" style="font-size: 3rem; margin-bottom: 1rem;">✓</div>
                        <h3 style="margin-bottom: 1rem;">VERIFIED EXPERTS</h3>
                        <p>All technicians are fully licensed and insured</p>
                    </div>
                    <div class="card" style="padding: 2rem;">
                        <div class="service-icon" style="font-size: 3rem; margin-bottom: 1rem;">💰</div>
                        <h3 style="margin-bottom: 1rem;">TRANSPARENT PRICING</h3>
                        <p>No hidden fees - instant quotes before work begins</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Back to Home -->
        <section style="padding: 3rem 1.5rem; text-align: center; border-top: 1px solid var(--color-border-light);">
            <a href="/" class="btn btn-secondary">← BACK TO HOME</a>
        </section>

        <!-- Footer -->
        <footer style="padding: 2rem 1.5rem; text-align: center; border-top: 1px solid var(--color-border-light); background-color: var(--color-dark-secondary);">
            <p class="text-secondary" style="font-size: 0.875rem;">&copy; 2024 SmartRepair. All rights reserved. Emergency Services Available 24/7</p>
        </footer>
    </body>
</html>
