<?php
/**
 * SoleMate - Contact Page
 * Contact form, store information, and map
 */

require_once '../../includes/auth.php';
require_once '../../config/database.php';

$page_title = 'Contact Us - SoleMate';
$meta_description = 'Get in touch with SoleMate. Customer service, returns, inquiries - we\'re here to help!';

$success_message = '';
$error_message = '';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    $errors = [];
    
    if (empty($name)) $errors[] = 'Name is required';
    if (empty($email)) $errors[] = 'Email is required';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format';
    if (empty($subject)) $errors[] = 'Subject is required';
    if (empty($message)) $errors[] = 'Message is required';
    
    if (empty($errors)) {
        // Save to database or send email
        $conn = getConnection();
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message, created_at) VALUES (?, ?, ?, ?, NOW())");
        if ($stmt->execute([$name, $email, $subject, $message])) {
            $success_message = 'Thank you for your message! We\'ll get back to you within 24 hours.';
        } else {
            $error_message = 'Something went wrong. Please try again later.';
        }
    } else {
        $error_message = implode('<br>', $errors);
    }
}
?>

<?php include '../../includes/header.php'; ?>

<div class="contact-page">
    <!-- Hero Section -->
    <section class="contact-hero">
        <div class="container">
            <h1>Contact Us</h1>
            <p>We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
        </div>
    </section>

    <div class="container">
        <div class="contact-layout">
            <!-- Contact Information -->
            <div class="contact-info">
                <h2>Get in Touch</h2>
                
                <?php if ($success_message): ?>
                    <div class="alert alert-success"><?php echo $success_message; ?></div>
                <?php endif; ?>
                
                <?php if ($error_message): ?>
                    <div class="alert alert-error"><?php echo $error_message; ?></div>
                <?php endif; ?>
                
                <div class="info-cards">
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-details">
                            <h3>Visit Us</h3>
                            <p>123 Main Street<br>Windsor, ON N9A 1A1<br>Canada</p>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="info-details">
                            <h3>Call Us</h3>
                            <p>Customer Service: 1-800-555-SHOE<br>Mon-Fri: 9AM - 6PM EST<br>Sat: 10AM - 4PM EST</p>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="info-details">
                            <h3>Email Us</h3>
                            <p>General Inquiries: info@solemate.com<br>Orders: orders@solemate.com<br>Returns: returns@solemate.com</p>
                        </div>
                    </div>
                </div>
                
                <!-- Store Hours -->
                <div class="store-hours">
                    <h3>Store Hours</h3>
                    <ul>
                        <li><span>Monday - Friday:</span> <span>9:00 AM - 6:00 PM</span></li>
                        <li><span>Saturday:</span> <span>10:00 AM - 4:00 PM</span></li>
                        <li><span>Sunday:</span> <span>Closed</span></li>
                        <li><span>Holidays:</span> <span>Closed</span></li>
                    </ul>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="contact-form-container">
                <h2>Send Us a Message</h2>
                <form method="POST" class="contact-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Your Name *</label>
                            <input type="text" id="name" name="name" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <input type="text" id="subject" name="subject" required value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="6" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit">Send Message <i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </div>
        
        <!-- Map Section -->
        <div class="map-section">
            <h2>Find Us</h2>
            <div id="storeMap" class="map-container"></div>
        </div>
        
        <!-- FAQ Quick Links -->
        <div class="faq-quick">
            <h2>Frequently Asked Questions</h2>
            <div class="faq-grid">
                <div class="faq-item">
                    <i class="fas fa-question-circle"></i>
                    <div>
                        <h4>How do I track my order?</h4>
                        <p>Log into your account and visit the Orders section for tracking information.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <i class="fas fa-question-circle"></i>
                    <div>
                        <h4>What is your return policy?</h4>
                        <p>We offer 30-day easy returns. Visit our Shipping & Returns page for details.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <i class="fas fa-question-circle"></i>
                    <div>
                        <h4>Do you offer international shipping?</h4>
                        <p>Currently, we ship only within Canada. We're working on expanding!</p>
                    </div>
                </div>
                <div class="faq-item">
                    <i class="fas fa-question-circle"></i>
                    <div>
                        <h4>How do I change or cancel my order?</h4>
                        <p>Contact us within 2 hours of placing your order for changes or cancellations.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.contact-page {
    background: #fff;
}

.contact-hero {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    color: white;
    padding: 60px 0;
    text-align: center;
}

.contact-hero h1 {
    font-size: 42px;
    margin-bottom: 15px;
}

.contact-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    padding: 60px 0;
}

.contact-info h2,
.contact-form-container h2 {
    font-size: 28px;
    margin-bottom: 25px;
    color: #1e293b;
}

.info-cards {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-bottom: 30px;
}

.info-card {
    display: flex;
    gap: 15px;
    padding: 15px;
    background: #f8fafc;
    border-radius: 12px;
}

.info-icon {
    width: 50px;
    height: 50px;
    background: #eff6ff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.info-icon i {
    font-size: 20px;
    color: #3b82f6;
}

.info-details h3 {
    font-size: 16px;
    margin-bottom: 5px;
    color: #1e293b;
}

.info-details p {
    color: #64748b;
    font-size: 14px;
    line-height: 1.5;
}

.store-hours {
    background: #f8fafc;
    padding: 20px;
    border-radius: 12px;
}

.store-hours h3 {
    font-size: 18px;
    margin-bottom: 15px;
    color: #1e293b;
}

.store-hours ul {
    list-style: none;
    padding: 0;
}

.store-hours li {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid #e2e8f0;
    color: #64748b;
}

/* Contact Form */
.contact-form {
    background: #f8fafc;
    padding: 30px;
    border-radius: 16px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #1e293b;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 12px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 14px;
    transition: border-color 0.3s;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    outline: none;
    border-color: #3b82f6;
}

.btn-submit {
    background: #3b82f6;
    color: white;
    padding: 14px 30px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s;
}

.btn-submit:hover {
    background: #2563eb;
}

/* Alert Messages */
.alert {
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.alert-success {
    background: #d1fae5;
    color: #059669;
    border: 1px solid #a7f3d0;
}

.alert-error {
    background: #fee2e2;
    color: #dc2626;
    border: 1px solid #fecaca;
}

/* Map Section */
.map-section {
    padding: 40px 0;
    border-top: 1px solid #e2e8f0;
}

.map-section h2 {
    font-size: 28px;
    margin-bottom: 25px;
    text-align: center;
    color: #1e293b;
}

.map-container {
    height: 400px;
    border-radius: 16px;
    overflow: hidden;
}

/* FAQ Quick Links */
.faq-quick {
    padding: 40px 0 60px;
}

.faq-quick h2 {
    font-size: 28px;
    margin-bottom: 30px;
    text-align: center;
    color: #1e293b;
}

.faq-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.faq-item {
    display: flex;
    gap: 15px;
    padding: 20px;
    background: #f8fafc;
    border-radius: 12px;
}

.faq-item i {
    font-size: 24px;
    color: #3b82f6;
}

.faq-item h4 {
    margin-bottom: 8px;
    color: #1e293b;
}

.faq-item p {
    color: #64748b;
    font-size: 14px;
}

/* Responsive */
@media (max-width: 768px) {
    .contact-layout {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    .form-row {
        grid-template-columns: 1fr;
    }
    .faq-grid {
        grid-template-columns: 1fr;
    }
    .contact-hero h1 {
        font-size: 32px;
    }
}
</style>

<!-- Leaflet Map JavaScript -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Initialize map when page loads
    document.addEventListener('DOMContentLoaded', function() {
        var map = L.map('storeMap').setView([42.3149, -83.0364], 14);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);
        
        // Add marker for store location
        L.marker([42.3149, -83.0364]).addTo(map)
            .bindPopup('<b>SoleMate Store</b><br>123 Main Street<br>Windsor, ON N9A 1A1')
            .openPopup();
    });
</script>

<?php include '../../includes/footer.php'; ?>