<?php
require __DIR__.'/config/config.php'; require __DIR__.'/includes/functions.php'; verify_csrf();
if(current_user()) redirect(is_admin()?'admin/index.php':'index.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $email=strtolower(trim($_POST['email']??''));$pass=$_POST['password']??'';
 $st=$pdo->prepare("SELECT id,name,email,phone,password,role,status FROM users WHERE email=? LIMIT 1");$st->execute([$email]);$u=$st->fetch();
 if($u && password_verify($pass,$u['password']) && $u['status']==='active'){
   session_regenerate_id(true);unset($u['password']);$_SESSION['user']=$u;redirect($u['role']==='admin'?'admin/index.php':'index.php');
 } else $error='Email or password is incorrect, or this account is blocked.';
}
$pageTitle='Sign in';require __DIR__.'/includes/header.php'; ?>
<div class="container"><section class="form-shell reveal" style="max-width:560px"><div class="eyebrow">Welcome back</div><h1 class="section-title mt-2">Sign in</h1><p class="muted mb-4">Access your reservations and dining orders.</p><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><form method="post"><?= csrf_field() ?><div class="mb-3"><label class="form-label">Email address</label><input type="email" class="form-control" name="email" required autocomplete="username" value="<?= e($_POST['email']??'') ?>"></div><div class="mb-3"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required autocomplete="current-password"></div><button class="btn btn-gold w-100 mt-2">Sign in securely</button></form><p class="muted text-center mt-4">New to Royal Aurum? <a href="<?= e(url('register.php')) ?>">Create an account</a></p></section></div>
<?php require __DIR__.'/includes/footer.php'; ?>
