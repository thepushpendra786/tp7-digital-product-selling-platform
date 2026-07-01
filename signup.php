<?php
require_once 'includes/auth.php';
if (isLoggedIn()) { header('Location: index.php'); exit; }
$error = '';
if (isset($_POST['signup'])) {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) $error = 'Security token expired. Please try again.';
    else {
        $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? ''); $password = $_POST['password'] ?? ''; $confirm = $_POST['confirm_password'] ?? '';
        $errors=[];
        if ($name==='') $errors[]='Full name is required';
        if (!isValidEmail($email)) $errors[]='Valid email is required';
        if (!isStrongPassword($password)) $errors[]='Password must be at least 6 characters';
        if ($password !== $confirm) $errors[]='Passwords do not match';
        if (!$errors) { $id=registerUser($name,$email,$password); if($id){ loginUser($email,$password); header('Location: index.php'); exit; } else $error='Email already registered.'; }
        else $error=implode('<br>',$errors);
    }
}
$pageTitle='Create Account';
$pageDescription='Create your TP7 Digital account to buy products, save wishlist items and access downloads.';
?>
<?php include 'includes/header.php'; ?>
<div class="container"><div class="row justify-content-center"><div class="col-lg-5"><div class="card auth-card p-4 fade-in"><div class="text-center mb-4"><span class="badge bg-primary mb-2">Join TP7 Digital</span><h1 class="h3">Create Account</h1><p class="text-muted">Start saving products and downloading premium assets.</p></div><?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?><form method="POST"><?php echo csrfField(); ?><div class="mb-3"><label class="form-label">Full Name</label><input type="text" name="name" class="form-control" required></div><div class="mb-3"><label class="form-label">Email Address</label><input type="email" name="email" class="form-control" required></div><div class="mb-3"><label class="form-label">Password</label><div class="input-group"><input type="password" name="password" id="signupPassword" class="form-control" required oninput="strength(this.value)"><button class="btn btn-outline-secondary" type="button" onclick="togglePassword('signupPassword')"><i class="fas fa-eye"></i></button></div><div class="progress mt-2" style="height:6px"><div id="strengthBar" class="progress-bar" style="width:0%"></div></div><small id="strengthText" class="text-muted">Minimum 6 characters</small></div><div class="mb-3"><label class="form-label">Confirm Password</label><input type="password" name="confirm_password" class="form-control" required></div><button type="submit" name="signup" class="btn btn-primary btn-lg w-100" onclick="this.innerHTML='Creating account...'">Register</button></form><div class="text-center mt-3">Already have an account? <a href="login.php">Login</a></div></div></div></div></div><script>function togglePassword(id){const el=document.getElementById(id);el.type=el.type==='password'?'text':'password';}function strength(v){let s=0;if(v.length>=6)s+=35;if(/[A-Z]/.test(v))s+=20;if(/[0-9]/.test(v))s+=20;if(/[^A-Za-z0-9]/.test(v))s+=25;document.getElementById('strengthBar').style.width=Math.min(100,s)+'%';document.getElementById('strengthText').textContent=s>75?'Strong password':(s>45?'Medium password':'Weak password');}</script><?php include 'footer.php'; ?>
