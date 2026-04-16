    <footer class="footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div>
                    <div class="footer-brand">
                        <div class="footer-brand-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--gold);">
                                <path d="M21.42 10.922a2 2 0 0 0-.019-3.838L12.83 4.3a2 2 0 0 0-1.66 0L2.6 7.08a2 2 0 0 0 0 3.832l8.57 3.698a2 2 0 0 0 1.66 0z"/>
                                <path d="M22 10v6"/>
                                <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/>
                            </svg>
                        </div>
                        <h3>Spartan Portal</h3>
                    </div>
                    <p class="footer-desc">Modern enrollment management for educational institutions</p>
                </div>
                
                <div>
                    <h4 class="footer-title">For Students</h4>
                    <ul class="footer-links">
                        <li><a href="#">Enroll in Courses</a></li>
                        <li><a href="#">View Grades</a></li>
                        <li><a href="#">Pay Fees</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="footer-title">For Faculty</h4>
                    <ul class="footer-links">
                        <li><a href="#">Manage Classes</a></li>
                        <li><a href="#">Submit Grades</a></li>
                        <li><a href="#">View Roster</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="footer-title">Support</h4>
                    <ul class="footer-links">
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2024 Spartan Portal. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Intersection Observer for animations
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationPlayState = 'running';
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Pause animations initially if they are off-screen (mostly for features)
        document.querySelectorAll('.feature-card').forEach(el => {
            // we use animation fill-mode forwards in CSS, so we just set visibility
            el.style.animationPlayState = 'paused';
            observer.observe(el);
        });
    </script>
</body>
</html>
