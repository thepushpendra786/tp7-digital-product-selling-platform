<?php
require_once '../includes/auth.php';
requireAdmin();

$db = getDB();

// Get date range filters
$start_date = $_GET['start_date'] ?? date('Y-m-d', strtotime('-30 days'));
$end_date = $_GET['end_date'] ?? date('Y-m-d');

// Sales report
$sales_stmt = $db->prepare("
    SELECT 
        DATE(created_at) as sale_date,
        COUNT(*) as order_count,
        SUM(total_amount) as daily_total
    FROM orders 
    WHERE payment_status = 'paid' 
        AND DATE(created_at) BETWEEN ? AND ?
    GROUP BY DATE(created_at)
    ORDER BY sale_date DESC
");
$sales_stmt->execute([$start_date, $end_date]);
$sales_data = $sales_stmt->fetchAll(PDO::FETCH_ASSOC);

// Total revenue in period
$revenue_stmt = $db->prepare("
    SELECT SUM(total_amount) as total_revenue, 
           SUM(discount_amount) as total_discount,
           SUM(tax_amount) as total_tax,
           COUNT(*) as total_orders
    FROM orders 
    WHERE payment_status = 'paid' 
        AND DATE(created_at) BETWEEN ? AND ?
");
$revenue_stmt->execute([$start_date, $end_date]);
$totals = $revenue_stmt->fetch(PDO::FETCH_ASSOC);

// Top selling products
$top_products = $db->prepare("
    SELECT 
        p.id,
        p.title,
        COUNT(oi.id) as times_purchased,
        SUM(oi.price) as total_sales
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.payment_status = 'paid' 
        AND DATE(o.created_at) BETWEEN ? AND ?
    GROUP BY p.id
    ORDER BY total_sales DESC
    LIMIT 10
");
$top_products->execute([$start_date, $end_date]);
$top_products_data = $top_products->fetchAll(PDO::FETCH_ASSOC);

// Category sales
$category_sales = $db->prepare("
    SELECT 
        c.name as category_name,
        COUNT(oi.id) as items_sold,
        SUM(oi.price) as total_revenue
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN categories c ON p.category_id = c.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.payment_status = 'paid' 
        AND DATE(o.created_at) BETWEEN ? AND ?
    GROUP BY c.id
    ORDER BY total_revenue DESC
");
$category_sales->execute([$start_date, $end_date]);
$category_data = $category_sales->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - TP7 Digital Admin</title>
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
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.php"><i class="fas fa-box"></i> Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="users.php"><i class="fas fa-users"></i> Users</a></li>
                    <li class="nav-item"><a class="nav-link" href="coupons.php"><i class="fas fa-tag"></i> Coupons</a></li>
                    <li class="nav-item"><a class="nav-link active" href="reports.php"><i class="fas fa-chart-line"></i> Reports</a></li>
                    <li class="nav-item"><a class="nav-link" href="support.php"><i class="fas fa-headset"></i> Support</a></li>
                    <li class="nav-item"><a class="nav-link" href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Sales Reports</h1>
                <button id="themeToggleDesktop" class="btn btn-sm btn-outline-secondary"><i class="fas fa-moon"></i> Theme</button>
            </div>

            <!-- Date Range Filter -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="<?php echo $start_date; ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-control" value="<?php echo $end_date; ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">Generate Report</button>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <a href="reports.php" class="btn btn-secondary w-100">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <h5>Total Revenue</h5>
                            <h2><?php echo formatPrice($totals['total_revenue'] ?? 0); ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-success">
                        <div class="card-body">
                            <h5>Total Orders</h5>
                            <h2><?php echo $totals['total_orders'] ?? 0; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-info">
                        <div class="card-body">
                            <h5>Total Discount</h5>
                            <h2><?php echo formatPrice($totals['total_discount'] ?? 0); ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-warning">
                        <div class="card-body">
                            <h5>Tax Collected</h5>
                            <h2><?php echo formatPrice($totals['total_tax'] ?? 0); ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sales Chart -->
            <div class="card mb-4">
                <div class="card-header">Daily Sales (<?php echo date('M d, Y', strtotime($start_date)); ?> - <?php echo date('M d, Y', strtotime($end_date)); ?>)</div>
                <div class="card-body">
                    <canvas id="salesChart" height="100"></canvas>
                </div>
            </div>

            <div class="row">
                <!-- Top Products -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header">Top Selling Products</div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead><tr><th>Product</th><th>Times Purchased</th><th>Total Sales</th></tr></thead>
                                    <tbody>
                                        <?php if (empty($top_products_data)): ?>
                                        <tr><td colspan="3" class="text-center">No data</td></tr>
                                        <?php else: foreach ($top_products_data as $p): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($p['title']); ?></td>
                                            <td><?php echo $p['times_purchased']; ?></td>
                                            <td><?php echo formatPrice($p['total_sales']); ?></td>
                                        </tr>
                                        <?php endforeach; endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Category Sales -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header">Sales by Category</div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead><tr><th>Category</th><th>Items Sold</th><th>Revenue</th></tr></thead>
                                    <tbody>
                                        <?php if (empty($category_data)): ?>
                                        <tr><td colspan="3" class="text-center">No data</td></tr>
                                        <?php else: foreach ($category_data as $cat): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($cat['category_name']); ?></td>
                                            <td><?php echo $cat['items_sold']; ?></td>
                                            <td><?php echo formatPrice($cat['total_revenue']); ?></td>
                                        </tr>
                                        <?php endforeach; endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detailed Daily Sales Table -->
            <div class="card">
                <div class="card-header">Detailed Daily Sales</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead><tr><th>Date</th><th>Orders Count</th><th>Daily Revenue</th></tr></thead>
                            <tbody>
                                <?php if (empty($sales_data)): ?>
                                <tr><td colspan="3" class="text-center">No sales data for selected period</td></tr>
                                <?php else: foreach ($sales_data as $row): ?>
                                <tr>
                                    <td><?php echo date('M d, Y', strtotime($row['sale_date'])); ?></td>
                                    <td><?php echo $row['order_count']; ?></td>
                                    <td><?php echo formatPrice($row['daily_total']); ?></td>
                                </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script>
<script src="../assets/js/main.min.js?v=enterprise3"></script>
<script>
    // Prepare chart data
    const labels = <?php echo json_encode(array_reverse(array_column($sales_data, 'sale_date'))); ?>;
    const totals = <?php echo json_encode(array_reverse(array_column($sales_data, 'daily_total'))); ?>;
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels.map(d => new Date(d).toLocaleDateString()),
            datasets: [{
                label: 'Daily Sales (<?php echo getCurrencySymbol(); ?>)',
                data: totals,
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true
        }
    });
</script>
</body>
</html>
