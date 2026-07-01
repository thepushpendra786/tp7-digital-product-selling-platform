<?php
require_once 'includes/auth.php';
if (isLoggedIn()) { header('Location: index.php'); exit; }
$error = '';
if (isset($_POST['login'])) {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) $error = 'Security token expired. Please try again.';
    else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        if (!isValidEmail($email) || $password === '') $error = 'Please enter a valid email and password.';
        elseif (loginUser($email, $password, isset($_POST['remember']))) { header('Location: index.php'); exit; }
        else $error = 'Invalid email or password.';
    }
}
$pageTitle='Login';
$pageDescription='Login to TP7 Digital to access downloads, invoices, wishlist and notifications.';
?>
<?php include 'includes/header.php'; ?>
<div class="container"><div class="row justify-content-center"><div class="col-lg-5"><div class="card auth-card p-4 fade-in"><div class="text-center mb-4"><span class="badge bg-primary mb-2">Welcome back</span><h1 class="h3">Login to TP7 Digital</h1><p class="text-muted">Access your downloads, invoices and saved products.</p></div><?php if($error): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?><form method="POST"><?php echo csrfField(); ?><div class="mb-3"><label class="form-label">Email Address</label><input type="email" name="email" class="form-control" required autocomplete="email"></div><div class="mb-3"><label class="form-label">Password</label><div class="input-group"><input type="password" name="password" id="loginPassword" class="form-control" required autocomplete="current-password"><button class="btn btn-outline-secondary" type="button" onclick="togglePassword('loginPassword')"><i class="fas fa-eye"></i></button></div></div><div class="d-flex justify-content-between align-items-center mb-3"><div class="form-check"><input type="checkbox" class="form-check-input" name="remember" id="remember"><label class="form-check-label" for="remember">Remember me</label></div><a href="forgot-password.php">Forgot password?</a></div><button type="submit" name="login" class="btn btn-primary btn-lg w-100" onclick="this.innerHTML='Signing in...'">Login</button></form><div class="text-center mt-3">New here? <a href="signup.php">Create account</a></div><div class="text-center text-muted small mt-3">Social login ready architecture</div></div></div></div></div><script>function togglePassword(id){const el=document.getElementById(id);el.type=el.type==='password'?'text':'password';}</script><?php include 'footer.php'; ?>

