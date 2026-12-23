<?php
require __DIR__.'/config/config.php'; require __DIR__.'/includes/functions.php'; verify_csrf();
if(current_user()) redirect('index.php');
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=trim($_POST['name']??'');$email=strtolower(trim($_POST['email']??''));$phone=trim($_POST['phone']??'');$pass=$_POST['password']??'';$confirm=$_POST['confirm_password']??'';
  if(strlen($name)<2||strlen($name)>120)$errors[]='Enter a name between 2 and 120 characters.';
  if(!filter_var($email,FILTER_VALIDATE_EMAIL))$errors[]='Enter a valid email address.';
  if(strlen($pass)<8)$errors[]='Password must be at least 8 characters.';
  if($pass!==$confirm)$errors[]='Passwords do not match.';
  $st=$pdo->prepare('SELECT id FROM users WHERE email=?');$st->execute([$email]);if($st->fetch())$errors[]='An account with this email already exists.';
  if(!$errors){$st=$pdo->prepare("INSERT INTO users(name,email,phone,password,role) VALUES(?,?,?,?, 'user')");$st->execute([$name,$email,$phone,password_hash($pass,PASSWORD_DEFAULT)]);flash('success','Account created. Please sign in.');redirect('login.php');}
}
$pageTitle='Create account';require __DIR__.'/includes/header.php'; ?>
<div class="container"><section class="form-shell reveal"><div class="eyebrow">Become a guest</div><h1 class="section-title mt-2 mb-2">Create your account</h1><p class="muted mb-4">Your next exceptional stay begins here.</p><?php foreach($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
<form method="post"><?= csrf_field() ?><div class="mb-3"><label class="form-label">Full name</label><input class="form-control" name="name" required maxlength="120" value="<?= e($_POST['name']??'') ?>"></div><div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" required value="<?= e($_POST['email']??'') ?>"></div><div class="mb-3"><label class="form-label">Phone (optional)</label><input class="form-control" name="phone" maxlength="30" value="<?= e($_POST['phone']??'') ?>"></div><div class="row"><div class="col-md-6 mb-3"><label class="form-label">Password</label><input type="password" class="form-control" name="password" minlength="8" required autocomplete="new-password"></div><div class="col-md-6 mb-3"><label class="form-label">Confirm password</label><input type="password" class="form-control" name="confirm_password" minlength="8" required autocomplete="new-password"></div></div><button class="btn btn-gold w-100 mt-2">Create account</button></form><p class="muted text-center mt-4 mb-0">Already registered? <a href="<?= e(url('login.php')) ?>">Sign in</a></p></section></div>
<?php require __DIR__.'/includes/footer.php'; ?>
