<?php
/**
 * SoleMate - Shipping & Returns Policy
 */

require_once '../../includes/auth.php';

$page_title = 'Shipping & Returns - SoleMate';
$meta_description = 'SoleMate shipping policy - free shipping on orders over $50, fast delivery across Canada, and 30-day easy returns.';
?>

<?php include '../../includes/header.php'; ?>

<div class="policy-page">
    <div class="container">
        <div class="policy-header">
            <h1>Shipping & Returns</h1>
            <p>Everything you need to know about delivery and returns</p>
        </div>
        
        <div class="policy-content">
            <!-- Shipping Section -->
            <div class="policy-section">
                <h2><i class="fas fa-truck"></i> Shipping Information</h2>
                
                <div class="policy-card">
                    <h3>Delivery Options</h3>
                    <table class="policy-table">
                        <thead>
                            <tr><th>Shipping Method</th><th>Delivery Time</th><th>Cost</th><th>Details</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>Standard Shipping</td><td>3-7 business days</td><td>$9.99</td><td>Free on orders over $50</td></tr>
                            <tr><td>Express Shipping</td><td>1-3 business days</td><td>$19.99</td><td>Available for most locations</td></tr>
                            <tr><td>Priority Shipping</td><td>Next business day</td><td>$29.99</td><td>Order before 2 PM EST</td></tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="policy-card">
                    <h3>Free Shipping Details</h3>
                    <p>We offer <strong>free standard shipping</strong> on all orders over $50 (before tax). This offer applies to Canadian addresses only. No promo code needed - the discount will be automatically applied at checkout.</p>
                </div>
                
                <div class="policy-card">
                    <h3>Order Processing Time</h3>
                    <p>Orders are processed within 1-2 business days (excluding weekends and holidays). You will receive a confirmation email with tracking information once your order has been shipped.</p>
                </div>
                
                <div class="policy-card">
                    <h3>Delivery Areas</h3>
                    <p>We currently ship to <strong>all provinces and territories within Canada</strong>. We do not offer international shipping at this time.</p>
                    <ul>
                        <li>British Columbia</li>
                        <li>Alberta</li>
                        <li>Saskatchewan</li>
                        <li>Manitoba</li>
                        <li>Ontario</li>
                        <li>Quebec</li>
                        <li>New Brunswick</li>
                        <li>Nova Scotia</li>
                        <li>Prince Edward Island</li>
                        <li>Newfoundland and Labrador</li>
                        <li>Yukon, Northwest Territories, Nunavut (additional charges may apply)</li>
                    </ul>
                </div>
            </div>
            
            <!-- Returns Section -->
            <div class="policy-section">
                <h2><i class="fas fa-undo-alt"></i> Returns & Exchanges</h2>
                
                <div class="policy-card">
                    <h3>30-Day Return Policy</h3>
                    <p>We want you to love your SoleMate shoes. If you're not completely satisfied, you may return unworn, undamaged items within <strong>30 days of delivery</strong> for a full refund or exchange.</p>
                </div>
                
                <div class="policy-card">
                    <h3>Return Conditions</h3>
                    <ul>
                        <li>Shoes must be unworn and in original condition</li>
                        <li>Original packaging and tags must be intact</li>
                        <li>Proof of purchase (order number) is required</li>
                        <li>Sale items are final sale (unless defective)</li>
                        <li>Customer is responsible for return shipping costs unless the item is defective</li>
                    </ul>
                </div>
                
                <div class="policy-card">
                    <h3>How to Initiate a Return</h3>
                    <ol>
                        <li>Log into your account and go to "My Orders"</li>
                        <li>Select the order containing the item you wish to return</li>
                        <li>Click "Request Return" and follow the instructions</li>
                        <li>Print the prepaid return label (if eligible)</li>
                        <li>Package the item securely and attach the label</li>
                        <li>Drop off at any Canada Post location</li>
                    </ol>
                    <p class="note">Once we receive and inspect your return, refunds are processed within 5-7 business days.</p>
                </div>
                
                <div class="policy-card">
                    <h3>Exchanges</h3>
                    <p>For exchanges (different size or color), please initiate a return for the original item and place a new order for the desired item. This ensures you get your new item faster!</p>
                </div>
            </div>
            
            <!-- Damaged/Defective Items -->
            <div class="policy-section">
                <h2><i class="fas fa-exclamation-triangle"></i> Damaged or Defective Items</h2>
                <div class="policy-card">
                    <p>If you receive a damaged or defective item, please contact us within <strong>7 days of delivery</strong> at <a href="mailto:returns@solemate.com">returns@solemate.com</a> with:</p>
                    <ul>
                        <li>Your order number</li>
                        <li>Photos of the damage/defect</li>
                        <li>A brief description of the issue</li>
                    </ul>
                    <p>We will arrange a free return and send you a replacement immediately.</p>
                </div>
            </div>
            
            <!-- Contact for Issues -->
            <div class="contact-support">
                <h3>Need Help?</h3>
                <p>If you have any questions about shipping or returns, our customer service team is here to help.</p>
                <a href="/pages/static/contact.php" class="btn-primary">Contact Support</a>
            </div>
        </div>
    </div>
</div>

<style>
.policy-page {
    background: #fff;
    padding: 60px 0;
}

.policy-header {
    text-align: center;
    margin-bottom: 50px;
}

.policy-header h1 {
    font-size: 42px;
    color: #1e293b;
    margin-bottom: 15px;
}

.policy-header p {
    font-size: 18px;
    color: #64748b;
}

.policy-section {
    margin-bottom: 50px;
}

.policy-section h2 {
    font-size: 28px;
    color: #1e293b;
    margin-bottom: 25px;
    padding-bottom: 10px;
    border-bottom: 2px solid #3b82f6;
    display: inline-block;
}

.policy-section h2 i {
    color: #3b82f6;
    margin-right: 10px;
}

.policy-card {
    background: #f8fafc;
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 20px;
}

.policy-card h3 {
    font-size: 20px;
    color: #1e293b;
    margin-bottom: 15px;
}

.policy-card p {
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 15px;
}

.policy-card ul, 
.policy-card ol {
    color: #64748b;
    line-height: 1.8;
    margin-left: 20px;
}

.policy-card li {
    margin-bottom: 8px;
}

.policy-table {
    width: 100%;
    border-collapse: collapse;
}

.policy-table th,
.policy-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}

.policy-table th {
    background: #e2e8f0;
    font-weight: 600;
    color: #1e293b;
}

.policy-table td {
    color: #64748b;
}

.note {
    background: #fef3c7;
    padding: 12px;
    border-radius: 8px;
    color: #d97706;
    margin-top: 15px;
}

.contact-support {
    text-align: center;
    background: #f8fafc;
    padding: 40px;
    border-radius: 16px;
    margin-top: 40px;
}

.contact-support h3 {
    font-size: 24px;
    margin-bottom: 15px;
    color: #1e293b;
}

.contact-support p {
    color: #64748b;
    margin-bottom: 20px;
}

.btn-primary {
    display: inline-block;
    padding: 12px 30px;
    background: #3b82f6;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    transition: background 0.3s;
}

.btn-primary:hover {
    background: #2563eb;
}

@media (max-width: 768px) {
    .policy-header h1 {
        font-size: 32px;
    }
    .policy-table {
        display: block;
        overflow-x: auto;
    }
}
</style>

<?php include '../../includes/footer.php'; ?>