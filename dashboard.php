<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get additional stats from digital_billing database
$user_id = $_SESSION['user_id'];

// Get total customers count
$customers_query = "SELECT COUNT(*) as total_customers FROM customers";
$customers_result = mysqli_query($conn, $customers_query);
$customers_count = mysqli_fetch_assoc($customers_result)['total_customers'];

// Get total products count
$products_query = "SELECT COUNT(*) as total_products FROM products";
$products_result = mysqli_query($conn, $products_query);
$products_count = mysqli_fetch_assoc($products_result)['total_products'];

// Get today's invoices count
$today = date('Y-m-d');
$invoices_query = "SELECT COUNT(*) as today_invoices, COALESCE(SUM(total_amount), 0) as today_revenue FROM invoices WHERE DATE(invoice_date) = '$today'";
$invoices_result = mysqli_query($conn, $invoices_query);
$invoice_data = mysqli_fetch_assoc($invoices_result);

// Get pending invoices (unpaid)
$pending_query = "SELECT COUNT(*) as pending_invoices, COALESCE(SUM(total_amount), 0) as pending_amount FROM invoices WHERE payment_status = 'unpaid'";
$pending_result = mysqli_query($conn, $pending_query);
$pending_data = mysqli_fetch_assoc($pending_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Digital Billing System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 0;
        }
        
        /* Navbar */
        .navbar {
            background: #2c3e50;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .navbar h2 {
            margin: 0;
            font-size: 24px;
        }
        
        .navbar h2 span {
            color: #3498db;
            font-size: 14px;
            margin-left: 10px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .user-info span {
            color: #ecf0f1;
        }
        
        .user-info .role-badge {
            background: #3498db;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            text-transform: uppercase;
        }
        
        .logout-btn {
            background: #e74c3c;
            color: white;
            padding: 8px 20px;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
            font-size: 14px;
        }
        
        .logout-btn:hover {
            background: #c0392b;
        }
        
        /* Main Container */
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        /* Welcome Card */
        .welcome-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .welcome-card h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .welcome-card p {
            opacity: 0.9;
            font-size: 16px;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        
        .stat-card h3 {
            color: #7f8c8d;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #95a5a6;
            font-size: 13px;
        }
        
        .stat-card.primary {
            border-left: 4px solid #3498db;
        }
        
        .stat-card.success {
            border-left: 4px solid #2ecc71;
        }
        
        .stat-card.warning {
            border-left: 4px solid #f1c40f;
        }
        
        .stat-card.danger {
            border-left: 4px solid #e74c3c;
        }
        
        /* Action Buttons */
        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 30px;
        }
        
        .action-btn {
            background: white;
            color: #2c3e50;
            padding: 20px;
            text-decoration: none;
            border-radius: 10px;
            text-align: center;
            transition: all 0.3s;
            border: 1px solid #e0e0e0;
            font-weight: 500;
        }
        
        .action-btn:hover {
            background: #3498db;
            color: white;
            border-color: #3498db;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
        }
        
        .action-btn i {
            display: block;
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        /* Quick Actions Section */
        .quick-actions {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-top: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .quick-actions h3 {
            color: #2c3e50;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f2f5;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
            
            .user-info {
                flex-direction: column;
                gap: 10px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <h2>Digital Billing System <span>v1.0</span></h2>
        <div class="user-info">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?></span>
            <span class="role-badge"><?php echo htmlspecialchars($_SESSION['role'] ?? 'staff'); ?></span>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
    
    <!-- Main Container -->
    <div class="container">
        <!-- Welcome Card -->
        <div class="welcome-card">
            <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?>! 👋</h1>
            <p>Here's what's happening with your business today, <?php echo date('l, F j, Y'); ?></p>
        </div>
        
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card primary">
                <h3><i class="fas fa-users"></i> Total Customers</h3>
                <div class="stat-number"><?php echo $customers_count; ?></div>
                <div class="stat-label">Registered in system</div>
            </div>
            
            <div class="stat-card success">
                <h3><i class="fas fa-box"></i> Total Products</h3>
                <div class="stat-number"><?php echo $products_count; ?></div>
                <div class="stat-label">Active products/services</div>
            </div>
            
            <div class="stat-card warning">
                <h3><i class="fas fa-file-invoice"></i> Today's Invoices</h3>
                <div class="stat-number"><?php echo $invoice_data['today_invoices']; ?></div>
                <div class="stat-label">Revenue: ₹<?php echo number_format($invoice_data['today_revenue'], 2); ?></div>
            </div>
            
            <div class="stat-card danger">
                <h3><i class="fas fa-clock"></i> Pending Invoices</h3>
                <div class="stat-number"><?php echo $pending_data['pending_invoices']; ?></div>
                <div class="stat-label">Amount: ₹<?php echo number_format($pending_data['pending_amount'], 2); ?></div>
            </div>
        </div>
        
        <!-- Main Action Buttons -->
        <div class="action-buttons">
            <a href="create_invoice.php" class="action-btn">
                <i class="fas fa-file-invoice"></i>
                Create New Invoice
            </a>
            <a href="manage_customers.php" class="action-btn">
                <i class="fas fa-user-plus"></i>
                Manage Customers
            </a>
            <a href="manage_products.php" class="action-btn">
                <i class="fas fa-cube"></i>
                Manage Products
            </a>
            <a href="view_invoices.php" class="action-btn">
                <i class="fas fa-search"></i>
                View All Invoices
            </a>
        </div>
        
        <!-- Quick Actions -->
        <div class="quick-actions">
            <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px;">
                <a href="reports.php" style="color: #3498db; text-decoration: none; padding: 10px; background: #f8f9fa; border-radius: 5px; text-align: center;">
                    <i class="fas fa-chart-bar"></i> Reports
                </a>
                <a href="payment_history.php" style="color: #3498db; text-decoration: none; padding: 10px; background: #f8f9fa; border-radius: 5px; text-align: center;">
                    <i class="fas fa-history"></i> Payment History
                </a>
                <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="company_settings.php" style="color: #3498db; text-decoration: none; padding: 10px; background: #f8f9fa; border-radius: 5px; text-align: center;">
                    <i class="fas fa-cog"></i> Company Settings
                </a>
                <a href="manage_users.php" style="color: #3498db; text-decoration: none; padding: 10px; background: #f8f9fa; border-radius: 5px; text-align: center;">
                    <i class="fas fa-user-shield"></i> Manage Users
                </a>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Recent Invoices Section (Optional) -->
        <?php
        $recent_query = "SELECT i.*, c.customer_name FROM invoices i 
                         JOIN customers c ON i.customer_id = c.id 
                         ORDER BY i.created_at DESC LIMIT 5";
        $recent_result = mysqli_query($conn, $recent_query);
        
        if (mysqli_num_rows($recent_result) > 0):
        ?>
        <div class="quick-actions" style="margin-top: 20px;">
            <h3><i class="fas fa-clock"></i> Recent Invoices</h3>
            <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th style="padding: 10px; text-align: left;">Invoice #</th>
                        <th style="padding: 10px; text-align: left;">Customer</th>
                        <th style="padding: 10px; text-align: left;">Date</th>
                        <th style="padding: 10px; text-align: right;">Amount</th>
                        <th style="padding: 10px; text-align: center;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($recent_result)): ?>
                    <tr style="border-bottom: 1px solid #e0e0e0;">
                        <td style="padding: 10px;"><?php echo $row['invoice_number']; ?></td>
                        <td style="padding: 10px;"><?php echo htmlspecialchars($row['customer_name']); ?></td>
                        <td style="padding: 10px;"><?php echo date('d-m-Y', strtotime($row['invoice_date'])); ?></td>
                        <td style="padding: 10px; text-align: right;">₹<?php echo number_format($row['total_amount'], 2); ?></td>
                        <td style="padding: 10px; text-align: center;">
                            <span style="padding: 5px 10px; border-radius: 15px; font-size: 12px; 
                                background: <?php echo $row['payment_status'] == 'paid' ? '#d4edda' : ($row['payment_status'] == 'partial' ? '#fff3cd' : '#f8d7da'); ?>;
                                color: <?php echo $row['payment_status'] == 'paid' ? '#155724' : ($row['payment_status'] == 'partial' ? '#856404' : '#721c24'); ?>;">
                                <?php echo ucfirst($row['payment_status']); ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>