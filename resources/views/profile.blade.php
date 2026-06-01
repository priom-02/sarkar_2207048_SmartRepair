<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Profile - SmartRepair</title>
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

        <!-- Profile Content -->
        <div class="profile-container" style="padding-top: 6rem; padding-bottom: 4rem;">
            <div class="container">
                <!-- Success/Error Messages -->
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

                <!-- Back to Dashboard -->
                <a href="/dashboard" style="display: inline-block; margin-bottom: 2rem; color: var(--color-text-secondary); font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.05em; transition: color 0.2s ease;" onmouseover="this.style.color='var(--color-accent)'" onmouseout="this.style.color='var(--color-text-secondary)'">← BACK TO DASHBOARD</a>

                <!-- Profile Header -->
                <div style="margin-bottom: 3rem;">
                    <h1 class="display-lg" style="margin-bottom: 1rem;">YOUR PROFILE</h1>
                    <p class="text-secondary">Manage your account settings and view your service history</p>
                </div>

                <!-- Two Column Layout -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; margin-bottom: 3rem;">
                    <!-- Left Column: Personal Information -->
                    <div>
                        <!-- Profile Card with Orange Border -->
                        <div class="profile-card">
                            <div style="display: flex; align-items: flex-start; gap: 2rem; margin-bottom: 2rem;">
                                <!-- Avatar -->
                                <div style="text-align: center; min-width: fit-content;">
                                    @if(Auth::user()->profile_picture)
                                        <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" alt="Profile" style="width: 100px; height: 100px; border-radius: 8px; object-fit: cover; border: 2px solid var(--color-accent);">
                                    @else
                                        <div style="width: 100px; height: 100px; border-radius: 8px; background-color: var(--color-dark-tertiary); border: 2px solid var(--color-border-light); display: flex; align-items: center; justify-content: center; font-size: 2.5rem; color: var(--color-text-secondary);">
                                            👤
                                        </div>
                                    @endif
                                </div>

                                <!-- Info -->
                                <div style="flex: 1;">
                                    <h2 class="display-md" style="margin-bottom: 1rem;">PERSONAL INFORMATION</h2>
                                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                                        <div class="profile-info-item">
                                            <label style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary); display: block; margin-bottom: 0.5rem;">Full Name</label>
                                            <p style="font-size: 1rem; color: var(--color-text-primary);">{{ Auth::user()->name }}</p>
                                        </div>

                                        <div class="profile-info-item">
                                            <label style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary); display: block; margin-bottom: 0.5rem;">Email Address</label>
                                            <p style="font-size: 1rem; color: var(--color-text-primary);">{{ Auth::user()->email }}</p>
                                        </div>

                                        @if(Auth::user()->phone)
                                            <div class="profile-info-item">
                                                <label style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary); display: block; margin-bottom: 0.5rem;">Phone</label>
                                                <p style="font-size: 1rem; color: var(--color-text-primary);">{{ Auth::user()->phone }}</p>
                                            </div>
                                        @endif

                                        @if(Auth::user()->address)
                                            <div class="profile-info-item">
                                                <label style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary); display: block; margin-bottom: 0.5rem;">Address</label>
                                                <p style="font-size: 1rem; color: var(--color-text-primary);">{{ Auth::user()->address }}</p>
                                            </div>
                                        @endif

                                        <div class="profile-info-item">
                                            <label style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary); display: block; margin-bottom: 0.5rem;">Member Since</label>
                                            <p style="font-size: 1rem; color: var(--color-text-primary);">{{ Auth::user()->created_at->format('M d, Y') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <a href="{{ route('profile.edit') }}" class="btn btn-primary" style="align-self: flex-start;">EDIT PROFILE</a>
                        </div>

                        <!-- Diagnostic Metrics Card -->
                        <div class="profile-card" style="margin-top: 2rem;">
                            <h2 class="display-md" style="margin-bottom: 2rem; border-bottom: 1px solid var(--color-border-light); padding-bottom: 1.5rem;">ACCOUNT METRICS</h2>
                            
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                                <div class="metric-box">
                                    <div style="font-size: 1.5rem; font-weight: var(--font-weight-bold); color: var(--color-accent); margin-bottom: 0.5rem;">{{ $totalRequests }}</div>
                                    <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary);">Total Requests</div>
                                </div>
                                <div class="metric-box">
                                    <div style="font-size: 1.5rem; font-weight: var(--font-weight-bold); color: var(--color-accent); margin-bottom: 0.5rem;">{{ $completedRequests }}</div>
                                    <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary);">Completed</div>
                                </div>
                                <div class="metric-box">
                                    <div style="font-size: 1.5rem; font-weight: var(--font-weight-bold); color: var(--color-accent); margin-bottom: 0.5rem;">{{ $inProgressRequests }}</div>
                                    <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary);">In Progress</div>
                                </div>
                                <div class="metric-box">
                                    <div style="font-size: 1.5rem; font-weight: var(--font-weight-bold); color: var(--color-accent); margin-bottom: 0.5rem;">{{ number_format($avgRating, 1) }}</div>
                                    <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary);">Avg Rating</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Photos & Reviews -->
                    <div>
                        <!-- Photo Gallery -->
                        <div class="profile-card">
                            <h2 class="display-md" style="margin-bottom: 2rem; border-bottom: 1px solid var(--color-border-light); padding-bottom: 1.5rem;">SERVICE PHOTOS</h2>
                            
                            <div class="photo-gallery" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                                <div class="photo-item">
                                    <div style="width: 100%; aspect-ratio: 1; background: linear-gradient(135deg, #2d2d2d, #1a1a1a); border: 1px solid var(--color-border-light); display: flex; align-items: center; justify-content: center; font-size: 3rem; filter: grayscale(100%); cursor: pointer; transition: filter 0.3s ease; overflow: hidden;">
                                        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect fill='%23444' width='100' height='100'/%3E%3Ccircle cx='50' cy='30' r='15' fill='%23888'/%3E%3Cpath d='M0 70 L25 50 L50 70 L75 40 L100 60 L100 100 L0 100' fill='%23888'/%3E%3C/svg%3E" alt="Service Photo" style="width: 100%; height: 100%; object-fit: cover; filter: grayscale(100%); transition: filter 0.3s ease;">
                                    </div>
                                </div>
                                <div class="photo-item">
                                    <div style="width: 100%; aspect-ratio: 1; background: linear-gradient(135deg, #2d2d2d, #1a1a1a); border: 1px solid var(--color-border-light); display: flex; align-items: center; justify-content: center; font-size: 3rem; filter: grayscale(100%); cursor: pointer; transition: filter 0.3s ease; overflow: hidden;">
                                        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect fill='%23444' width='100' height='100'/%3E%3Ccircle cx='30' cy='25' r='12' fill='%23888'/%3E%3Cpath d='M0 50 L15 35 L40 55 L70 30 L100 50 L100 100 L0 100' fill='%23888'/%3E%3C/svg%3E" alt="Service Photo" style="width: 100%; height: 100%; object-fit: cover; filter: grayscale(100%); transition: filter 0.3s ease;">
                                    </div>
                                </div>
                                <div class="photo-item">
                                    <div style="width: 100%; aspect-ratio: 1; background: linear-gradient(135deg, #2d2d2d, #1a1a1a); border: 1px solid var(--color-border-light); display: flex; align-items: center; justify-content: center; font-size: 3rem; filter: grayscale(100%); cursor: pointer; transition: filter 0.3s ease; overflow: hidden;">
                                        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect fill='%23444' width='100' height='100'/%3E%3Ccircle cx='60' cy='28' r='14' fill='%23888'/%3E%3Cpath d='M0 60 L20 40 L50 70 L80 35 L100 55 L100 100 L0 100' fill='%23888'/%3E%3C/svg%3E" alt="Service Photo" style="width: 100%; height: 100%; object-fit: cover; filter: grayscale(100%); transition: filter 0.3s ease;">
                                    </div>
                                </div>
                                <div class="photo-item">
                                    <div style="width: 100%; aspect-ratio: 1; background: linear-gradient(135deg, #2d2d2d, #1a1a1a); border: 1px solid var(--color-border-light); display: flex; align-items: center; justify-content: center; font-size: 3rem; filter: grayscale(100%); cursor: pointer; transition: filter 0.3s ease; overflow: hidden;">
                                        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect fill='%23444' width='100' height='100'/%3E%3Ccircle cx='45' cy='32' r='13' fill='%23888'/%3E%3Cpath d='M0 55 L18 38 L45 62 L75 28 L100 48 L100 100 L0 100' fill='%23888'/%3E%3C/svg%3E" alt="Service Photo" style="width: 100%; height: 100%; object-fit: cover; filter: grayscale(100%); transition: filter 0.3s ease;">
                                    </div>
                                </div>
                            </div>

                            <p class="text-secondary" style="margin-top: 1.5rem; font-size: 0.875rem;">Hover over photos to see in color. Photos from your completed service requests.</p>
                        </div>
                    </div>
                </div>

                <!-- Reviews Section -->
                <div class="profile-card" style="margin-bottom: 3rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; border-bottom: 1px solid var(--color-border-light); padding-bottom: 1.5rem;">
                        <h2 class="display-md">YOUR REVIEWS</h2>
                        <button onclick="openReviewModal()" class="btn btn-primary">WRITE REVIEW</button>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                        @forelse($reviews as $review)
                            <div class="review-item">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                                    <div>
                                        <h3 style="font-size: 1rem; text-transform: uppercase; margin-bottom: 0.25rem;">{{ $review->reviewer->name }}</h3>
                                        <p class="text-secondary" style="font-size: 0.75rem;">Reviewed on {{ $review->created_at->format('M d, Y') }}</p>
                                    </div>
                                    <div style="font-size: 0.875rem; color: var(--color-accent);">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $review->rating)★@else☆@endif
                                        @endfor
                                        {{ number_format($review->rating, 1) }}
                                    </div>
                                </div>
                                <p style="color: var(--color-text-secondary); font-size: 0.875rem; line-height: 1.6;">{{ $review->comment }}</p>
                            </div>
                        @empty
                            <p class="text-secondary" style="text-align: center; padding: 2rem; font-size: 0.875rem;">No reviews yet. Complete a service request to receive reviews!</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Review Modal -->
        <div id="reviewModal" class="modal" style="display: none;">
            <div class="modal-content">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; border-bottom: 1px solid var(--color-border-light); padding-bottom: 1.5rem;">
                    <h2 class="display-md">SUBMIT REVIEW</h2>
                    <button onclick="closeReviewModal()" style="background: none; border: none; font-size: 1.5rem; color: var(--color-text-secondary); cursor: pointer; transition: color 0.2s ease;" onmouseover="this.style.color='var(--color-accent)'" onmouseout="this.style.color='var(--color-text-secondary)'">✕</button>
                </div>

                <form action="{{ route('reviews.store') }}" method="POST" style="display: flex; flex-direction: column; gap: 1.5rem;">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    
                    <div class="form-group">
                        <label for="comment" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary); display: block; margin-bottom: 0.5rem;">YOUR REVIEW</label>
                        <textarea name="comment" id="comment" rows="4" placeholder="Share your experience..." required style="width: 100%; background-color: var(--color-dark-tertiary); border: 1px solid var(--color-border-light); color: var(--color-text-primary); padding: 0.75rem 1rem; font-size: 1rem; font-family: var(--font-family); transition: all 0.2s ease; min-length: 10;"></textarea>
                        @error('comment')
                            <p style="color: var(--color-accent); font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="rating" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary); display: block; margin-bottom: 0.5rem;">RATING</label>
                        <select name="rating" id="rating" required style="width: 100%; background-color: var(--color-dark-tertiary); border: 1px solid var(--color-border-light); color: var(--color-text-primary); padding: 0.75rem 1rem; font-size: 1rem; transition: all 0.2s ease;">
                            <option value="">Select rating...</option>
                            <option value="5">★★★★★ 5.0 - Excellent</option>
                            <option value="4">★★★★☆ 4.0 - Good</option>
                            <option value="3">★★★☆☆ 3.0 - Average</option>
                            <option value="2">★★☆☆☆ 2.0 - Fair</option>
                            <option value="1">★☆☆☆☆ 1.0 - Poor</option>
                        </select>
                        @error('rating')
                            <p style="color: var(--color-accent); font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                        <button type="button" onclick="closeReviewModal()" class="btn btn-secondary">CANCEL</button>
                        <button type="submit" class="btn btn-primary">SUBMIT REVIEW</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Footer -->
        <footer style="padding: 2rem 1.5rem; text-align: center; border-top: 1px solid var(--color-border-light); background-color: var(--color-dark-secondary);">
            <p class="text-secondary" style="font-size: 0.75rem;">&copy; 2024 SmartRepair. All rights reserved.</p>
        </footer>

        <script>
            function openReviewModal() {
                document.getElementById('reviewModal').style.display = 'flex';
            }

            function closeReviewModal() {
                document.getElementById('reviewModal').style.display = 'none';
                // Reset form
                document.querySelector('#reviewModal form').reset();
            }

            // Grayscale to color transition on hover
            document.querySelectorAll('.photo-item img').forEach(img => {
                img.addEventListener('mouseenter', function() {
                    this.style.filter = 'grayscale(0%)';
                });
                img.addEventListener('mouseleave', function() {
                    this.style.filter = 'grayscale(100%)';
                });
            });

            // Close modal when clicking outside
            document.getElementById('reviewModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeReviewModal();
                }
            });

            // Handle form submission
            document.querySelector('#reviewModal form').addEventListener('submit', function(e) {
                // Form will submit normally and page will reload
                // The modal will close when page refreshes
            });
        </script>
    </body>
</html>
