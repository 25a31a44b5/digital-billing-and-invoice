<?php
require_once 'config.php';

// Check if user is logged in to customize the navbar
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? ($_SESSION['full_name'] ?? $_SESSION['username']) : '';
$user_role = $is_logged_in ? ($_SESSION['role'] ?? 'staff') : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Billing System - Home</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f5f5f5;
        }

        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1rem 2rem;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .logo h2 {
            font-size: 24px;
            font-weight: 600;
        }

        .logo a {
            color: white;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 10px;
            padding: 8px 15px;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .nav-links a:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }

        .nav-links a.active {
            background: rgba(255,255,255,0.3);
            font-weight: 600;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-left: 20px;
            padding-left: 20px;
            border-left: 1px solid rgba(255,255,255,0.3);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .user-details {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            font-size: 14px;
        }

        .user-role {
            font-size: 12px;
            opacity: 0.8;
            text-transform: uppercase;
        }

        .auth-buttons {
            display: flex;
            gap: 10px;
        }

        .auth-buttons a {
            background: rgba(255,255,255,0.2);
            padding: 8px 20px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }

        .auth-buttons a:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }

        .auth-buttons a.register {
            background: white;
            color: #667eea;
        }

        .auth-buttons a.register:hover {
            background: #f0f0f0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .logout-btn {
            background: rgba(231, 76, 60, 0.8);
            color: white;
            padding: 8px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            background: #e74c3c;
            transform: translateY(-2px);
        }

        .dashboard-btn {
            background: rgba(46, 204, 113, 0.8);
            color: white;
            padding: 8px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }

        .dashboard-btn:hover {
            background: #2ecc71;
            transform: translateY(-2px);
        }

        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 20px;
            text-align: center;
        }

        .hero-content h1 {
            font-size: 48px;
            margin-bottom: 20px;
            animation: fadeInUp 1s ease;
        }

        .hero-content p {
            font-size: 20px;
            margin-bottom: 30px;
            opacity: 0.9;
            animation: fadeInUp 1s ease 0.2s both;
        }

        .cta-button {
            background: white;
            color: #667eea;
            padding: 15px 40px;
            border: none;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            animation: fadeInUp 1s ease 0.4s both;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .features-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            padding: 80px 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            background: white;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            transition: all 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .feature-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            font-size: 24px;
            color: #333;
            margin-bottom: 15px;
        }

        .feature-card p {
            color: #666;
            line-height: 1.6;
        }

        .stats-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 60px 40px;
            color: white;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 18px;
            opacity: 0.9;
        }

        .how-it-works {
            padding: 80px 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            font-size: 36px;
            color: #333;
            margin-bottom: 50px;
        }

        .steps-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .step {
            text-align: center;
            position: relative;
        }

        .step-number {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 700;
            margin: 0 auto 20px;
        }

        .step h4 {
            font-size: 20px;
            color: #333;
            margin-bottom: 10px;
        }

        .step p {
            color: #666;
            line-height: 1.6;
        }

        .testimonials {
            background: #f8f9fa;
            padding: 80px 40px;
        }

        .testimonials-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .testimonial-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .testimonial-text {
            color: #555;
            line-height: 1.6;
            margin-bottom: 20px;
            font-style: italic;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
        }

        .author-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }

        .author-info h5 {
            color: #333;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .author-info p {
            color: #666;
            font-size: 14px;
        }

        .footer {
            background: #333;
            color: white;
            padding: 60px 40px 20px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-section h4 {
            margin-bottom: 20px;
            font-size: 18px;
        }

        .footer-section p {
            color: #aaa;
            line-height: 1.6;
            margin-bottom: 10px;
        }

        .footer-section a {
            color: #aaa;
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
            transition: color 0.3s;
        }

        .footer-section a:hover {
            color: white;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #444;
            color: #aaa;
        }

        /* Alert Messages */
        .alert {
            padding: 15px 20px;
            margin: 20px auto;
            max-width: 1200px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            animation: slideDown 0.5s ease;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: inherit;
            opacity: 0.5;
        }

        .close-btn:hover {
            opacity: 1;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <?php
    // Check for session messages
    if (isset($_SESSION['welcome_message'])) {
        echo '<div class="alert alert-success">';
        echo $_SESSION['welcome_message'];
        echo '<button class="close-btn" onclick="this.parentElement.style.display=\'none\'">&times;</button>';
        echo '</div>';
        unset($_SESSION['welcome_message']);
    }
    
    if (isset($_GET['logout']) && $_GET['logout'] == 'success') {
        echo '<div class="alert alert-info">';
        echo 'You have been successfully logged out.';
        echo '<button class="close-btn" onclick="this.parentElement.style.display=\'none\'">&times;</button>';
        echo '</div>';
    }
    ?>
    
    <nav class="navbar">
        <div class="logo">
            <a href="index.php"><h2>Digital Billing System</h2></a>
        </div>
        <div class="nav-links">
            <a href="index.php" class="active">Home</a>
            <?php if($is_logged_in): ?>
                <a href="add-customer.php">Add Customer</a>
                <a href="add-product.php">Add Product</a>
                <a href="invoice.php">Invoice</a>
                <a href="about.php">About</a>
            <?php else: ?>
                <a href="about.php">About</a>
            <?php endif; ?>
            
            <?php if($is_logged_in): ?>
                <div class="user-menu">
                    <div class="user-info">
                        <div class="user-avatar">👤</div>
                        <div class="user-details">
                            <span class="user-name"><?php echo htmlspecialchars($user_name); ?></span>
                            <span class="user-role"><?php echo htmlspecialchars($user_role); ?></span>
                        </div>
                    </div>
                    <a href="dashboard.php" class="dashboard-btn">Dashboard</a>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            <?php else: ?>
                <div class="auth-buttons">
                    <a href="login.php">Login</a>
                    <a href="register.php" class="register">Register</a>
                </div>
            <?php endif; ?>
        </div>
    </nav>

    <section class="hero-section">
        <div class="hero-content">
            <h1>Smart Digital Billing Solution</h1>
            <p>Create professional invoices, manage customers, and grow your business with our easy-to-use platform</p>
            <?php if($is_logged_in): ?>
                <a href="invoice.php" class="cta-button">Create Your First Invoice</a>
            <?php else: ?>
                <a href="register.php" class="cta-button">Get Started Today</a>
            <?php endif; ?>
        </div>
    </section>

    <section class="features-section">
        <div class="feature-card">
            <div class="feature-icon">📊</div>
            <h3>Easy Invoicing</h3>
            <p>Create and send professional invoices in minutes with our intuitive interface</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">👥</div>
            <h3>Customer Management</h3>
            <p>Keep track of all your customers and their billing information in one place</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📦</div>
            <h3>Product Catalog</h3>
            <p>Manage your products and services with ease, including pricing and tax information</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📈</div>
            <h3>Analytics</h3>
            <p>Get insights into your business with detailed reports and analytics</p>
        </div>
    </section>

    <section class="stats-section">
        <?php
        // Get real stats from database if user is logged in
        if ($is_logged_in) {
            $customers_query = "SELECT COUNT(*) as total FROM customers";
            $customers_result = mysqli_query($conn, $customers_query);
            $customers_count = mysqli_fetch_assoc($customers_result)['total'];
            
            $invoices_query = "SELECT COUNT(*) as total FROM invoices";
            $invoices_result = mysqli_query($conn, $invoices_query);
            $invoices_count = mysqli_fetch_assoc($invoices_result)['total'];
        }
        ?>
        <div class="stat-item">
            <div class="stat-number"><?php echo $is_logged_in ? $customers_count : '10,000+'; ?></div>
            <div class="stat-label">Happy Customers</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo $is_logged_in ? $invoices_count : '50,000+'; ?></div>
            <div class="stat-label">Invoices Generated</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">99.9%</div>
            <div class="stat-label">Uptime</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">24/7</div>
            <div class="stat-label">Support</div>
        </div>
    </section>

    <section class="how-it-works">
        <h2 class="section-title">How It Works</h2>
        <div class="steps-container">
            <div class="step">
                <div class="step-number">1</div>
                <h4>Add Customers</h4>
                <p>Store your customer information securely for easy access when creating invoices</p>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <h4>Add Products</h4>
                <p>Build your product catalog with prices, taxes, and descriptions</p>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <h4>Create Invoice</h4>
                <p>Select customers and products to generate professional invoices instantly</p>
            </div>
            <div class="step">
                <div class="step-number">4</div>
                <h4>Get Paid</h4>
                <p>Send invoices to customers and track payments easily</p>
            </div>
        </div>
    </section>

    <section class="testimonials">
        <h2 class="section-title">What Our Customers Say</h2>
        <div class="testimonials-container">
            <div class="testimonial-card">
                <p class="testimonial-text">"This billing system has transformed how we manage our invoices. So easy to use and saves us hours of work every week!"</p>
                <div class="testimonial-author">
                    <div class="author-avatar">👤</div>
                    <div class="author-info">
                        <h5>John Smith</h5>
                        <p>Small Business Owner</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <p class="testimonial-text">"The customer management feature is fantastic. I can track all my clients and their payment history in one place."</p>
                <div class="testimonial-author">
                    <div class="author-avatar">👤</div>
                    <div class="author-info">
                        <h5>Sarah Johnson</h5>
                        <p>Freelancer</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <p class="testimonial-text">"Professional invoices, great analytics, and excellent customer support. Highly recommended!"</p>
                <div class="testimonial-author">
                    <div class="author-avatar">👤</div>
                    <div class="author-info">
                        <h5>Mike Chen</h5>
                        <p>Retail Store Manager</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>Digital Billing System</h4>
                <p>Your complete solution for digital billing and invoice management. Simplify your business finances today.</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <a href="index.php">Home</a>
                <?php if($is_logged_in): ?>
                    <a href="add-customer.php">Add Customer</a>
                    <a href="add-product.php">Add Product</a>
                    <a href="invoice.php">Invoice</a>
                <?php endif; ?>
                <a href="about.php">About Us</a>
            </div>
            <div class="footer-section">
                <h4>Contact Info</h4>
                <p>📞 +1 (555) 123-4567</p>
                <p>✉️ support@digitalbilling.com</p>
                <p>📍 123 Business Ave, Suite 100</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Digital Billing System. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>