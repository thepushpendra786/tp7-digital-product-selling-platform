<?php
require_once '../includes/auth.php';
requireAdmin();

$db = getDB();

// Get statistics
$totalProducts = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalOrders = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalUsers = $db->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$totalRevenue = $db->query("SELECT SUM(total_amount) FROM orders WHERE payment_status = 'paid'")->fetchColumn();

// Monthly sales for chart
$monthlySales = $db->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total_amount) as total 
    FROM orders 
    WHERE payment_status = 'paid' 
    GROUP BY DATE_FORMAT(created_at, '%Y-%m') 
    ORDER BY month DESC LIMIT 6
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TP7 Digital Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.min.css?v=enterprise3">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="light-mode">
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse" style="min-height: 100vh;">
            <div class="position-sticky pt-3">
                <h5 class="text-center py-3">TP7 Digital Admin</h5>
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link active" href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.php"><i class="fas fa-box"></i> Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="users.php"><i class="fas fa-users"></i> Users</a></li>
                    <li class="nav-item"><a class="nav-link" href="coupons.php"><i class="fas fa-tag"></i> Coupons</a></li>
                    <li class="nav-item"><a class="nav-link" href="reports.php"><i class="fas fa-chart-line"></i> Reports</a></li>
                    <li class="nav-item"><a class="nav-link" href="support.php"><i class="fas fa-headset"></i> Support</a></li>
                    <li class="nav-item"><a class="nav-link" href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Dashboard</h1>
                <button id="themeToggleDesktop" class="btn btn-sm btn-outline-secondary"><i class="fas fa-moon"></i> Theme</button>
            </div>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3"><div class="card text-white bg-primary"><div class="card-body"><h5>Products</h5><h2><?php echo $totalProducts; ?></h2></div></div></div>
                <div class="col-md-3 mb-3"><div class="card text-white bg-success"><div class="card-body"><h5>Orders</h5><h2><?php echo $totalOrders; ?></h2></div></div></div>
                <div class="col-md-3 mb-3"><div class="card text-white bg-info"><div class="card-body"><h5>Users</h5><h2><?php echo $totalUsers; ?></h2></div></div></div>
                <div class="col-md-3 mb-3"><div class="card text-white bg-warning"><div class="card-body"><h5>Revenue</h5><h2><?php echo formatPrice($totalRevenue ?: 0); ?></h2></div></div></div>
            </div>

            <!-- Chart -->
            <div class="card mb-4">
                <div class="card-header">Monthly Sales (Last 6 Months)</div>
                <div class="card-body">
                    <canvas id="salesChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script>
<script src="../assets/js/main.min.js?v=enterprise3"></script>
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    const months = <?php echo json_encode(array_reverse(array_column($monthlySales, 'month'))); ?>;
    const totals = <?php echo json_encode(array_reverse(array_column($monthlySales, 'total'))); ?>;
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Sales (USD)',
                data: totals,
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                fill: true
            }]
        }
    });
</script>
</body>
</html>
