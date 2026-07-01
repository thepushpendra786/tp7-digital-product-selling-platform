<?php
require_once '../includes/auth.php';
requireAdmin();

$db = getDB();
$message = '';
$error = '';

// Handle settings update
if (isset($_POST['update_settings'])) {
    requirePostCsrf();
    $settings = [
        'site_name' => trim($_POST['site_name'] ?? 'TP7 Digital'),
        'footer_text' => trim($_POST['footer_text'] ?? ''),
        'currency' => in_array($_POST['currency'] ?? 'INR', ['USD','EUR','GBP','INR'], true) ? $_POST['currency'] : 'INR',
        'tax_rate' => floatval($_POST['tax_rate'] ?? 0),
        'payment_gateway' => in_array($_POST['payment_gateway'] ?? 'demo', ['demo','stripe','razorpay','paypal'], true) ? $_POST['payment_gateway'] : 'demo',
        'stripe_publishable_key' => trim($_POST['stripe_publishable_key'] ?? ''),
        'stripe_secret_key' => trim($_POST['stripe_secret_key'] ?? ''),
        'razorpay_key_id' => trim($_POST['razorpay_key_id'] ?? ''),
        'razorpay_key_secret' => trim($_POST['razorpay_key_secret'] ?? ''),
        'paypal_client_id' => trim($_POST['paypal_client_id'] ?? ''),
        'paypal_client_secret' => trim($_POST['paypal_client_secret'] ?? '')
    ];
    
    $success = true;
    foreach ($settings as $key => $value) {
        if (!updateSetting($key, $value)) {
            $success = false;
        }
    }
    
    if ($success) {
        logAudit('settings_updated', 'settings', null, null, array_keys($settings));
        $message = "Settings updated successfully.";
    } else {
        $error = "Failed to update some settings.";
    }
    header("Location: settings.php?msg=" . urlencode($message) . "&err=" . urlencode($error));
    exit;
}

// Handle messages
if (isset($_GET['msg'])) $message = htmlspecialchars($_GET['msg']);
if (isset($_GET['err'])) $error = htmlspecialchars($_GET['err']);

// Get current settings
$site_name = getSetting('site_name') ?: 'TP7 Digital';
$footer_text = getSetting('footer_text') ?: '(c) 2026 TP7 Digital. All rights reserved.';
$currency = getSetting('currency') ?: 'INR';
$tax_rate = getSetting('tax_rate') ?: '0.00';
$payment_gateway = getSetting('payment_gateway') ?: 'demo';
$stripe_publishable_key = getSetting('stripe_publishable_key') ?: '';
$stripe_secret_key = getSetting('stripe_secret_key') ?: '';
$razorpay_key_id = getSetting('razorpay_key_id') ?: '';
$razorpay_key_secret = getSetting('razorpay_key_secret') ?: '';
$paypal_client_id = getSetting('paypal_client_id') ?: '';
$paypal_client_secret = getSetting('paypal_client_secret') ?: '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - TP7 Digital Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.min.css?v=enterprise3">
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
                    <li class="nav-item"><a class="nav-link" href="reports.php"><i class="fas fa-chart-line"></i> Reports</a></li>
                    <li class="nav-item"><a class="nav-link" href="support.php"><i class="fas fa-headset"></i> Support</a></li>
                    <li class="nav-item"><a class="nav-link active" href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">System Settings</h1>
                <button id="themeToggleDesktop" class="btn btn-sm btn-outline-secondary"><i class="fas fa-moon"></i> Theme</button>
            </div>

            <?php if ($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

            <form method="POST"><?php echo csrfField(); ?>
                <div class="row">
                    <!-- General Settings -->
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header">General Settings</div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Site Name</label>
                                    <input type="text" name="site_name" class="form-control" value="<?php echo htmlspecialchars($site_name); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Footer Text</label>
                                    <input type="text" name="footer_text" class="form-control" value="<?php echo htmlspecialchars($footer_text); ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Currency</label>
                                    <select name="currency" class="form-select">
                                        <option value="USD" <?php echo $currency == 'USD' ? 'selected' : ''; ?>>USD ($)</option>
                                        <option value="EUR" <?php echo $currency == 'EUR' ? 'selected' : ''; ?>>EUR (€)</option>
                                        <option value="GBP" <?php echo $currency == 'GBP' ? 'selected' : ''; ?>>GBP (£)</option>
                                        <option value="INR" <?php echo $currency == 'INR' ? 'selected' : ''; ?>>INR (₹)</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tax Rate (%)</label>
                                    <input type="number" step="0.01" name="tax_rate" class="form-control" value="<?php echo $tax_rate; ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Gateway Selection -->
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header">Payment Gateway</div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Default Gateway</label>
                                    <select name="payment_gateway" class="form-select">
                                        <option value="demo" <?php echo $payment_gateway == 'demo' ? 'selected' : ''; ?>>Demo Payment</option><option value="stripe" <?php echo $payment_gateway == 'stripe' ? 'selected' : ''; ?>>Stripe</option>
                                        <option value="razorpay" <?php echo $payment_gateway == 'razorpay' ? 'selected' : ''; ?>>Razorpay</option>
                                        <option value="paypal" <?php echo $payment_gateway == 'paypal' ? 'selected' : ''; ?>>PayPal</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Stripe Settings -->
                    <div class="col-md-12 mb-4">
                        <div class="card">
                            <div class="card-header">Stripe API Keys</div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Publishable Key</label>
                                    <input type="text" name="stripe_publishable_key" class="form-control" value="<?php echo htmlspecialchars($stripe_publishable_key); ?>">
                                    <small class="text-muted">Get from dashboard.stripe.com</small>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Secret Key</label>
                                    <input type="password" name="stripe_secret_key" class="form-control" value="<?php echo htmlspecialchars($stripe_secret_key); ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Razorpay Settings -->
                    <div class="col-md-12 mb-4">
                        <div class="card">
                            <div class="card-header">Razorpay API Keys</div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Key ID</label>
                                    <input type="text" name="razorpay_key_id" class="form-control" value="<?php echo htmlspecialchars($razorpay_key_id); ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Key Secret</label>
                                    <input type="password" name="razorpay_key_secret" class="form-control" value="<?php echo htmlspecialchars($razorpay_key_secret); ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PayPal Settings -->
                    <div class="col-md-12 mb-4">
                        <div class="card">
                            <div class="card-header">PayPal API Keys</div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Client ID</label>
                                    <input type="text" name="paypal_client_id" class="form-control" value="<?php echo htmlspecialchars($paypal_client_id); ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Client Secret</label>
                                    <input type="password" name="paypal_client_secret" class="form-control" value="<?php echo htmlspecialchars($paypal_client_secret); ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <button type="submit" name="update_settings" class="btn btn-primary btn-lg">Save All Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script>
<script src="../assets/js/main.min.js?v=enterprise3"></script>
</body>
</html>
