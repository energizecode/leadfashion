<?php
$page_title = 'Home - Lead Fashion Model Application';
include 'includes/header.php';
?>

<main>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <div class="brand-logo">
                    <h1>Lead Fashion</h1>
                    <span class="tagline">Elite Model Agency</span>
                </div>
                <h2>Discover Your Star Potential</h2>
                <p>Transform your passion into a successful modeling career. Join the elite ranks of professional models at Lead Fashion.</p>
                <div class="requirements-box">
                    <h3>Application Requirements</h3>
                    <ul>
                        <li>✓ Age 18+</li>
                        <li>✓ Minimum height requirements</li>
                        <li>✓ Confidence & professionalism</li>
                        <li>✓ Passion for fashion</li>
                    </ul>
                </div>
                <div class="cta-buttons">
                    <a href="apply.php" class="btn btn-primary btn-large">Apply Now</a>
                    <a href="#featured" class="btn btn-secondary">View Our Models</a>
                </div>
            </div>
        </div>
        <div class="hero-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="section-header">
                <h2>Why Choose Lead Fashion?</h2>
                <p>Your gateway to the world of professional modeling</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🎯</div>
                    <h3>Expert Guidance</h3>
                    <p>Work with industry professionals who understand the fashion world inside out.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🌍</div>
                    <h3>Global Opportunities</h3>
                    <p>Access international brands, fashion shows, and modeling contracts worldwide.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📸</div>
                    <h3>Portfolio Development</h3>
                    <p>Build a stunning professional portfolio with our expert photographers.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">💼</div>
                    <h3>Career Support</h3>
                    <p>Comprehensive career guidance, contract negotiation, and ongoing support.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📈</div>
                    <h3>Growth & Development</h3>
                    <p>Continuous training, workshops, and opportunities to enhance your skills.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🤝</div>
                    <h3>Network Building</h3>
                    <p>Connect with top designers, photographers, and industry influencers.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Models Section -->
    <section id="featured" class="featured-models">
        <div class="container">
            <div class="section-header">
                <h2>Our Featured Models</h2>
                <p>Meet some of our successful models who started their journey with Lead Fashion</p>
            </div>
            <div class="models-grid">
                <div class="model-card">
                    <div class="model-image">
                        <img src="assets/images/images (9).jpeg" alt="Featured Model">
                        <div class="model-overlay">
                            <div class="model-info">
                                <h4>Sarah Johnson</h4>
                                <p>Runway</p>
                                <span class="category">Fashion</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="model-card">
                    <div class="model-image">
                        <img src="assets/images/images (6).jpeg" alt="Featured Model">
                        <div class="model-overlay">
                            <div class="model-info">
                                <h4>Michael Chen</h4>
                                <p>Commercial Model</p>
                                <span class="category">Commercial</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="model-card">
                    <div class="model-image">
                        <img src="assets/images/young-sensitive-man-thinking_23-2149459719.jpg" alt="Featured Model">
                        <div class="model-overlay">
                            <div class="model-info">
                                <h4>Emma Rodriguez</h4>
                                <p>Fashion Model</p>
                                <span class="category">Runway</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="cta-section">
                <h3>Ready to Join Our Family?</h3>
                <p>Take the first step towards your modeling career today.</p>
                <a href="apply.php" class="btn btn-primary btn-large">Start Your Application</a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Successful Models</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Brand Partnerships</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">1000+</div>
                    <div class="stat-label">Applications Reviewed</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">25+</div>
                    <div class="stat-label">Years Experience</div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
