<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-content">
        <div style="margin-bottom: 2rem;">
            <img src="/spartan_portal_php/assets/images/Batangas_State_Logo.png" alt="Batangas State University" style="width: 100px; height: 100px; filter: drop-shadow(0 10px 15px rgba(0,0,0,0.15)); border-radius: 50%;">
        </div>
        <h1 class="hero-title">Spartan <span>Portal</span></h1>
        <p class="hero-subtitle">The National Engineering University</p>

        <div class="hero-cards">
            <a href="/spartan_portal_php/auth/login.php" class="hero-card">
                <div class="hero-card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 18v3c0 .6.4 1 1 1h4v-3h3v-3h2l1.4-1.4a6.5 6.5 0 1 0-4-4Z"/>
                        <circle cx="16.5" cy="7.5" r=".5" fill="currentColor"/>
                    </svg>
                </div>
                <h3>Sign In</h3>
                <p>Access student profile and records.</p>
                <div class="hero-card-action">
                    Enter Portal 
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                    </svg>
                </div>
            </a>

            <a href="/spartan_portal_php/auth/register.php" class="hero-card">
                <div class="hero-card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <line x1="19" x2="19" y1="8" y2="14"/>
                        <line x1="22" x2="16" y1="11" y2="11"/>
                    </svg>
                </div>
                <h3>Create Account</h3>
                <p>Apply to the Red Spartan monolithic network.</p>
                <div class="hero-card-action">
                    Get Started 
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                    </svg>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="features">
    <div class="features-container">
        <div class="features-header">
            <h2>Powerful Features</h2>
            <p>Everything you need for successful academic management</p>
        </div>

        <div class="features-grid">
            <div class="feature-card delay-1">
                <div class="feature-icon">📚</div>
                <h3>Easy Enrollment</h3>
                <p>Streamlined enrollment process with step-by-step guidance</p>
            </div>
            <div class="feature-card delay-2">
                <div class="feature-icon">📊</div>
                <h3>Grade Tracking</h3>
                <p>Real-time access to grades and academic performance</p>
            </div>
            <div class="feature-card delay-3">
                <div class="feature-icon">💳</div>
                <h3>Finance Management</h3>
                <p>Transparent fee structure and online payment options</p>
            </div>
            <div class="feature-card delay-4">
                <div class="feature-icon">📋</div>
                <h3>Document Management</h3>
                <p>Easy access to records, clearances, and certificates</p>
            </div>
            <div class="feature-card delay-5">
                <div class="feature-icon">🔔</div>
                <h3>Smart Notifications</h3>
                <p>Stay updated with important announcements and alerts</p>
            </div>
            <div class="feature-card delay-1">
                <div class="feature-icon">👥</div>
                <h3>Faculty Connection</h3>
                <p>Direct communication with your instructors and advisors</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta">
    <div class="cta-box">
        <?php if(isset($_SESSION['user_id'])): ?>
            <h2>Continue to your Dashboard</h2>
            <p>Access your modules, see your statements, and manage enrollments.</p>
            <a href="<?php echo isset($route) ? $route : '/spartan_portal_php/dashboard/index.php'; ?>" class="btn-cta">
                Go to Dashboard 
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                </svg>
            </a>
        <?php else: ?>
            <h2>Ready to Get Started?</h2>
            <p>Join thousands of students and educators using our modern enrollment system</p>
            <a href="/spartan_portal_php/auth/register.php" class="btn-cta">
                Create Account 
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                </svg>
            </a>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
