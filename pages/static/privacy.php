<?php
/**
 * SoleMate - Privacy Policy
 */

require_once '../../includes/auth.php';

$page_title = 'Privacy Policy - SoleMate';
$meta_description = 'SoleMate privacy policy - how we collect, use, and protect your personal information.';
?>

<?php include '../../includes/header.php'; ?>

<div class="privacy-page">
    <div class="container">
        <div class="privacy-header">
            <h1>Privacy Policy</h1>
            <p>Last updated: January 1, 2026</p>
        </div>
        
        <div class="privacy-content">
            <div class="privacy-intro">
                <p>At SoleMate, we respect your privacy and are committed to protecting your personal information. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website or make a purchase.</p>
            </div>
            
            <div class="privacy-section">
                <h2>1. Information We Collect</h2>
                <div class="privacy-card">
                    <h3>Personal Information You Provide</h3>
                    <ul>
                        <li><strong>Account Information:</strong> Name, email address, password, phone number</li>
                        <li><strong>Shipping Information:</strong> Address, postal code, city, province</li>
                        <li><strong>Payment Information:</strong> Credit card details (processed securely by our payment processor)</li>
                        <li><strong>Order History:</strong> Products purchased, order dates, amounts</li>
                        <li><strong>Communications:</strong> Messages you send to customer service</li>
                    </ul>
                    
                    <h3>Automatically Collected Information</h3>
                    <ul>
                        <li><strong>Device Information:</strong> IP address, browser type, operating system</li>
                        <li><strong>Usage Data:</strong> Pages visited, time spent, referral source</li>
                        <li><strong>Cookies:</strong> Shopping cart contents, login status, preferences</li>
                    </ul>
                </div>
            </div>
            
            <div class="privacy-section">
                <h2>2. How We Use Your Information</h2>
                <div class="privacy-card">
                    <ul>
                        <li><strong>Process Orders:</strong> To fulfill and deliver your purchases</li>
                        <li><strong>Account Management:</strong> To create and maintain your user account</li>
                        <li><strong>Customer Service:</strong> To respond to your inquiries and requests</li>
                        <li><strong>Order Updates:</strong> To send order confirmations, shipping notifications, and tracking information</li>
                        <li><strong>Marketing:</strong> To send promotional offers (you may opt out at any time)</li>
                        <li><strong>Improvement:</strong> To analyze usage and improve our website and services</li>
                        <li><strong>Security:</strong> To detect and prevent fraud or unauthorized activity</li>
                    </ul>
                </div>
            </div>
            
            <div class="privacy-section">
                <h2>3. Information Sharing</h2>
                <div class="privacy-card">
                    <p>We do not sell your personal information to third parties. We may share your information only in these limited circumstances:</p>
                    <ul>
                        <li><strong>Service Providers:</strong> Payment processors, shipping carriers, and email service providers who help us operate our business</li>
                        <li><strong>Legal Requirements:</strong> When required by law or to protect our rights</li>
                        <li><strong>Business Transfers:</strong> In the event of a merger, acquisition, or sale of assets</li>
                    </ul>
                </div>
            </div>
            
            <div class="privacy-section">
                <h2>4. Data Security</h2>
                <div class="privacy-card">
                    <p>We implement industry-standard security measures to protect your personal information:</p>
                    <ul>
                        <li><strong>SSL Encryption:</strong> All data transmitted between your browser and our website is encrypted</li>
                        <li><strong>Secure Payment Processing:</strong> Payment information is processed by PCI-compliant payment gateways</li>
                        <li><strong>Access Controls:</strong> Only authorized personnel have access to customer data</li>
                        <li><strong>Regular Updates:</strong> We keep our systems updated with the latest security patches</li>
                    </ul>
                </div>
            </div>
            
            <div class="privacy-section">
                <h2>5. Your Rights</h2>
                <div class="privacy-card">
                    <p>You have the following rights regarding your personal information:</p>
                    <ul>
                        <li><strong>Access:</strong> Request a copy of your personal data</li>
                        <li><strong>Correction:</strong> Update or correct inaccurate information</li>
                        <li><strong>Deletion:</strong> Request deletion of your account and data</li>
                        <li><strong>Opt-Out:</strong> Unsubscribe from marketing communications</li>
                        <li><strong>Data Portability:</strong> Receive your data in a structured format</li>
                    </ul>
                    <p>To exercise these rights, please contact us at <a href="mailto:privacy@solemate.com">privacy@solemate.com</a>.</p>
                </div>
            </div>
            
            <div class="privacy-section">
                <h2>6. Cookies</h2>
                <div class="privacy-card">
                    <p>We use cookies to enhance your browsing experience. Cookies are small text files stored on your device. Types of cookies we use:</p>
                    <ul>
                        <li><strong>Essential Cookies:</strong> Required for shopping cart and login functionality</li>
                        <li><strong>Preference Cookies:</strong> Remember your settings and preferences</li>
                        <li><strong>Analytics Cookies:</strong> Help us understand how visitors use our site</li>
                        <li><strong>Marketing Cookies:</strong> Used to show relevant advertisements</li>
                    </ul>
                    <p>You can disable cookies in your browser settings, but this may affect website functionality.</p>
                </div>
            </div>
            
            <div class="privacy-section">
                <h2>7. Children's Privacy</h2>
                <div class="privacy-card">
                    <p>Our website is not intended for children under 13. We do not knowingly collect personal information from children under 13. If you believe a child has provided us with personal information, please contact us.</p>
                </div>
            </div>
            
            <div class="privacy-section">
                <h2>8. Changes to This Policy</h2>
                <div class="privacy-card">
                    <p>We may update this Privacy Policy from time to time. We will notify you of any material changes by posting the new policy on this page and updating the "Last updated" date.</p>
                </div>
            </div>
            
            <div class="privacy-section">
                <h2>9. Contact Us</h2>
                <div class="privacy-card">
                    <p>If you have any questions about this Privacy Policy or our data practices, please contact us:</p>
                    <ul>
                        <li><strong>Email:</strong> <a href="mailto:privacy@solemate.com">privacy@solemate.com</a></li>
                        <li><strong>Mail:</strong> SoleMate Privacy, 123 Main Street, Windsor, ON N9A 1A1</li>
                        <li><strong>Phone:</strong> 1-800-555-SHOE</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.privacy-page {
    background: #fff;
    padding: 60px 0;
}

.privacy-header {
    text-align: center;
    margin-bottom: 40px;
}

.privacy-header h1 {
    font-size: 42px;
    color: #1e293b;
    margin-bottom: 10px;
}

.privacy-header p {
    color: #64748b;
}

.privacy-intro {
    background: #eff6ff;
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 40px;
    border-left: 4px solid #3b82f6;
}

.privacy-intro p {
    color: #1e293b;
    line-height: 1.6;
}

.privacy-section {
    margin-bottom: 40px;
}

.privacy-section h2 {
    font-size: 24px;
    color: #1e293b;
    margin-bottom: 20px;
    padding-bottom: 8px;
    border-bottom: 2px solid #e2e8f0;
}

.privacy-card {
    background: #f8fafc;
    padding: 25px;
    border-radius: 12px;
}

.privacy-card h3 {
    font-size: 18px;
    color: #1e293b;
    margin: 20px 0 15px 0;
}

.privacy-card h3:first-of-type {
    margin-top: 0;
}

.privacy-card ul {
    color: #64748b;
    line-height: 1.8;
    margin-left: 20px;
}

.privacy-card li {
    margin-bottom: 8px;
}

.privacy-card p {
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 15px;
}

.privacy-card a {
    color: #3b82f6;
    text-decoration: none;
}

.privacy-card a:hover {
    text-decoration: underline;
}

@media (max-width: 768px) {
    .privacy-header h1 {
        font-size: 32px;
    }
}
</style>

<?php include '../../includes/footer.php'; ?>