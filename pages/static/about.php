<?php
/**
 * SoleMate - About Us Page
 * Company information, mission, and team
 */

require_once '../../includes/auth.php';
require_once '../../config/database.php';

$page_title = 'About Us - SoleMate';
$meta_description = 'Learn about SoleMate - premium footwear for every step. Our mission is to provide quality shoes at affordable prices with exceptional customer service.';

// Get company info from settings
$conn = getConnection();
$settings = [];
if ($conn) {
    $stmt = $conn->query("SELECT setting_key, setting_value FROM site_settings");
    while ($row = $stmt->fetch()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}
?>

<?php include '../../includes/header.php'; ?>

<div class="about-page">
    <!-- Hero Section -->
    <section class="about-hero">
        <div class="container">
            <div class="about-hero-content">
                <h1>About SoleMate</h1>
                <p>Premium footwear for every step of your journey</p>
            </div>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="our-story">
        <div class="container">
            <div class="story-grid">
                <div class="story-content">
                    <h2>Our Story</h2>
                    <p class="story-subtitle">Founded in 2020 with a simple mission</p>
                    <p>SoleMate was born from a simple observation: finding quality footwear shouldn't be complicated or expensive. Our founders, passionate about both style and comfort, set out to create a shopping experience that puts customers first.</p>
                    <p>What started as a small online store in Windsor, Ontario, has grown into a trusted destination for shoe lovers across Canada. We curate collections from the world's best brands while maintaining affordable prices and exceptional service.</p>
                    <p>Today, SoleMate serves thousands of happy customers, offering everything from athletic performance shoes to casual everyday wear and rugged outdoor boots.</p>
                </div>
                <div class="story-image">
                    <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=600" alt="Our Store">
                </div>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="mission-section">
        <div class="container">
            <div class="mission-grid">
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3>Our Mission</h3>
                    <p>To provide premium footwear that combines style, comfort, and durability - all at prices that respect your budget.</p>
                </div>
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3>Our Vision</h3>
                    <p>To become Canada's most trusted online destination for quality footwear and exceptional customer service.</p>
                </div>
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Our Values</h3>
                    <p>Quality, integrity, customer-first approach, and a passion for helping you find your perfect fit.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="why-choose-us">
        <div class="container">
            <h2>Why Choose SoleMate?</h2>
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h4>100% Authentic Products</h4>
                    <p>We source directly from authorized distributors. No counterfeits, ever.</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h4>Free Shipping Over $50</h4>
                    <p>Fast and reliable delivery across Canada.</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-undo-alt"></i>
                    </div>
                    <h4>30-Day Easy Returns</h4>
                    <p>Not satisfied? Return within 30 days for a full refund.</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h4>24/7 Customer Support</h4>
                    <p>Our team is always here to help with any questions.</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h4>Secure Payments</h4>
                    <p>Your transactions are safe with our SSL encryption.</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-gift"></i>
                    </div>
                    <h4>Loyalty Rewards</h4>
                    <p>Earn points on every purchase and unlock exclusive discounts.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <h2>Meet Our Team</h2>
            <p class="team-subtitle">Passionate people dedicated to your comfort</p>
            <div class="team-grid">
                <div class="team-card">
                    <div class="team-image">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Team Member">
                    </div>
                    <h4>Michael Chen</h4>
                    <p class="team-title">Founder & CEO</p>
                    <p>Former footwear designer with 15+ years of industry experience.</p>
                </div>
                <div class="team-card">
                    <div class="team-image">
                        <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Team Member">
                    </div>
                    <h4>Sarah Johnson</h4>
                    <p class="team-title">Head of Operations</p>
                    <p>Ensuring your orders arrive quickly and safely.</p>
                </div>
                <div class="team-card">
                    <div class="team-image">
                        <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Team Member">
                    </div>
                    <h4>David Kim</h4>
                    <p class="team-title">Customer Experience</p>
                    <p>Making sure every customer leaves happy.</p>
                </div>
                <div class="team-card">
                    <div class="team-image">
                        <img src="https://randomuser.me/api/portraits/women/45.jpg" alt="Team Member">
                    </div>
                    <h4>Emily Rodriguez</h4>
                    <p class="team-title">Product Curator</p>
                    <p>Finding the best styles from top brands worldwide.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat">
                    <span class="stat-number">5,000+</span>
                    <span class="stat-label">Happy Customers</span>
                </div>
                <div class="stat">
                    <span class="stat-number">20+</span>
                    <span class="stat-label">Top Brands</span>
                </div>
                <div class="stat">
                    <span class="stat-number">200+</span>
                    <span class="stat-label">Products</span>
                </div>
                <div class="stat">
                    <span class="stat-number">98%</span>
                    <span class="stat-label">Satisfaction Rate</span>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.about-page {
    background: #fff;
}

/* Hero Section */
.about-hero {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    color: white;
    padding: 80px 0;
    text-align: center;
}

.about-hero h1 {
    font-size: 48px;
    margin-bottom: 20px;
}

.about-hero p {
    font-size: 20px;
    opacity: 0.9;
}

/* Our Story */
.our-story {
    padding: 70px 0;
}

.story-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    align-items: center;
}

.story-content h2 {
    font-size: 36px;
    margin-bottom: 15px;
    color: #1e293b;
}

.story-subtitle {
    font-size: 18px;
    color: #3b82f6;
    margin-bottom: 20px;
}

.story-content p {
    color: #64748b;
    line-height: 1.8;
    margin-bottom: 15px;
}

.story-image img {
    width: 100%;
    border-radius: 16px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

/* Mission Section */
.mission-section {
    background: #f8fafc;
    padding: 70px 0;
}

.mission-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}

.mission-card {
    text-align: center;
    padding: 30px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
}

.mission-icon {
    width: 70px;
    height: 70px;
    background: #eff6ff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.mission-icon i {
    font-size: 30px;
    color: #3b82f6;
}

.mission-card h3 {
    font-size: 22px;
    margin-bottom: 15px;
    color: #1e293b;
}

.mission-card p {
    color: #64748b;
    line-height: 1.6;
}

/* Why Choose Us */
.why-choose-us {
    padding: 70px 0;
}

.why-choose-us h2 {
    text-align: center;
    font-size: 36px;
    margin-bottom: 50px;
    color: #1e293b;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}

.feature-item {
    text-align: center;
    padding: 25px;
}

.feature-icon {
    width: 60px;
    height: 60px;
    background: #eff6ff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
}

.feature-icon i {
    font-size: 24px;
    color: #3b82f6;
}

.feature-item h4 {
    font-size: 18px;
    margin-bottom: 10px;
    color: #1e293b;
}

.feature-item p {
    color: #64748b;
    font-size: 14px;
}

/* Team Section */
.team-section {
    background: #f8fafc;
    padding: 70px 0;
    text-align: center;
}

.team-section h2 {
    font-size: 36px;
    margin-bottom: 15px;
    color: #1e293b;
}

.team-subtitle {
    color: #64748b;
    margin-bottom: 50px;
}

.team-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 30px;
}

.team-card {
    background: white;
    border-radius: 16px;
    padding: 25px;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
}

.team-image {
    width: 120px;
    height: 120px;
    margin: 0 auto 15px;
    border-radius: 50%;
    overflow: hidden;
}

.team-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.team-card h4 {
    font-size: 18px;
    margin-bottom: 5px;
    color: #1e293b;
}

.team-title {
    color: #3b82f6;
    font-size: 14px;
    margin-bottom: 10px;
}

.team-card p:last-child {
    color: #64748b;
    font-size: 14px;
}

/* Stats Section */
.stats-section {
    padding: 70px 0;
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    color: white;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 30px;
    text-align: center;
}

.stat {
    text-align: center;
}

.stat-number {
    display: block;
    font-size: 42px;
    font-weight: bold;
    margin-bottom: 10px;
}

.stat-label {
    font-size: 16px;
    opacity: 0.8;
}

/* Responsive */
@media (max-width: 1024px) {
    .team-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .story-grid {
        grid-template-columns: 1fr;
    }
    .mission-grid {
        grid-template-columns: 1fr;
    }
    .features-grid {
        grid-template-columns: 1fr;
    }
    .team-grid {
        grid-template-columns: 1fr;
    }
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .about-hero h1 {
        font-size: 32px;
    }
}
</style>

<?php include '../../includes/footer.php'; ?>