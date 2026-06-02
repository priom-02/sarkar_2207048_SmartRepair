<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SmartRepair - Local Service Platform</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    </head>
    <body>
        <!-- Navigation -->
        <nav class="nav-bar">
            <div class="nav-container">
                <div class="logo">
                    <span class="logo-accent">SMART</span><span class="logo-white">REPAIR</span>
                </div>
                <div class="nav-links">
                    <a href="#services">Services</a>
                    <a href="#how-it-works">How It Works</a>
                    <a href="{{ route('emergency') }}">Emergency</a>
                    <a href="{{ route('technician.register') }}" style="color: var(--color-accent); text-decoration: none; font-weight: var(--font-weight-bold);">JOIN AS TECHNICIAN</a>
                    <a href="{{ route('login') }}" class="btn-secondary">Sign In</a>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-content">
                <h1 class="display-xl">EXPERT REPAIRS <br><span class="accent-text">AT YOUR DOOR</span></h1>
                <p class="hero-subtitle">Fast, reliable, verified technicians for all your repair needs</p>
                <div class="hero-cta">
                    <a href="#booking" class="btn btn-primary btn-large">BOOK NOW</a>
                    <a href="{{ route('emergency') }}" class="btn btn-secondary btn-large">EMERGENCY SERVICE</a>
                </div>
            </div>
        </section>

        <!-- Emergency Alert -->
        <section class="emergency-alert">
            <div class="emergency-content">
                <div class="emergency-text">
                    <h3>URGENT REPAIR NEEDED?</h3>
                    <p>Get immediate help with our 24/7 emergency service</p>
                </div>
                <a href="tel:+1234567890" class="btn btn-primary btn-large">CALL NOW</a>
            </div>
        </section>

        <!-- Services Section -->
        <section class="services-section" id="services">
            <div class="section-header">
                <h2 class="display-lg">OUR SERVICES</h2>
                <p>Professional repair solutions across multiple categories</p>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">🔧</div>
                    <h3>APPLIANCE REPAIR</h3>
                    <p>Fix your refrigerators, washers, dishwashers and more</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">💡</div>
                    <h3>ELECTRICAL</h3>
                    <p>Safe and certified electrical maintenance and repairs</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">🚰</div>
                    <h3>PLUMBING</h3>
                    <p>Emergency plumbing service for leaks and clogs</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">🏠</div>
                    <h3>HOME MAINTENANCE</h3>
                    <p>General maintenance and small repairs around your home</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">❄️</div>
                    <h3>HVAC SERVICE</h3>
                    <p>Heating, cooling, and air quality maintenance</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">🔐</div>
                    <h3>LOCKSMITH</h3>
                    <p>Lock installation, repair, and emergency lockout service</p>
                </div>
            </div>
        </section>

        <!-- How It Works -->
        <section class="how-it-works" id="how-it-works">
            <div class="section-header">
                <h2 class="display-lg">HOW IT WORKS</h2>
                <p>Simple steps to get your repair done</p>
            </div>
            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-number">01</div>
                    <h3>REQUEST SERVICE</h3>
                    <p>Tell us what you need and when - just 2 minutes</p>
                </div>
                <div class="step-card">
                    <div class="step-number">02</div>
                    <h3>GET ESTIMATES</h3>
                    <p>See prices from verified technicians instantly</p>
                </div>
                <div class="step-card">
                    <div class="step-number">03</div>
                    <h3>CHOOSE & BOOK</h3>
                    <p>Pick your technician and schedule the visit</p>
                </div>
                <div class="step-card">
                    <div class="step-number">04</div>
                    <h3>REPAIR COMPLETE</h3>
                    <p>Get instant receipt and guarantee with every repair</p>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="main-cta">
            <h2 class="display-md">READY TO GET STARTED?</h2>
            <p>Join thousands of customers who trust SmartRepair for quality service</p>
            <div class="cta-buttons">
                <a href="{{ route('register') }}" class="btn btn-primary btn-large">CREATE ACCOUNT</a>
                <a href="#services" class="btn btn-secondary btn-large">VIEW SERVICES</a>
            </div>
        </section>

        <!-- Footer -->
        <footer class="footer">
            <div class="footer-content">
                <div class="footer-column">
                    <h4>ABOUT</h4>
                    <p>SmartRepair connects you with verified, professional technicians for all your repair needs.</p>
                </div>
                <div class="footer-column">
                    <h4>SERVICES</h4>
                    <ul>
                        <li><a href="#services">Appliance Repair</a></li>
                        <li><a href="#services">Electrical</a></li>
                        <li><a href="#services">Plumbing</a></li>
                        <li><a href="#services">HVAC</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4>COMPANY</h4>
                    <ul>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Contact</a></li>
                        <li><a href="#">Careers</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4>LEGAL</h4>
                    <ul>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Cookie Policy</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 SmartRepair. All rights reserved.</p>
            </div>
        </footer>
    </body>
</html>
