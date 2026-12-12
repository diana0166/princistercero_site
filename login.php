<?php
require_once __DIR__.'/../includes/db.php'; require_once __DIR__.'/../includes/functions.php';
if(!empty($_SESSION['admin_id'])) redirect('dashboard.php');
$error='';
$person=$conn->query('SELECT * FROM personal_info ORDER BY id LIMIT 1')->fetch_assoc()?:[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $username=trim($_POST['username']??''); $password=$_POST['password']??'';
 $stmt=$conn->prepare('SELECT id, username, password FROM users WHERE username=? LIMIT 1'); $stmt->bind_param('s',$username); $stmt->execute(); $user=$stmt->get_result()->fetch_assoc(); $stmt->close();
 if($user && password_verify($password,$user['password'])){ session_regenerate_id(true); $_SESSION['admin_id']=$user['id']; $_SESSION['admin_username']=$user['username']; redirect('dashboard.php'); }
 $error='Incorrect username or password.';
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login</title><link rel="icon" href="<?= e(photo_url($person,'../',true)) ?>"><link rel="stylesheet" href="admin_style.css"></head><body class="login-page"><i class="blob b1"></i><i class="blob b2"></i><i class="blob b3"></i>
<form class="login-card" method="post"><div class="login-photo"><img src="<?= e(photo_url($person,'../',true)) ?>" alt=""><i></i></div><h1>Welcome back<?= !empty($person['full_name'])?', '.e(first_name($person['full_name'])):'' ?></h1><p>Sign in to manage your portfolio content.</p>
<?php if($error): ?><div class="alert error" role="alert">&#9888; <?= e($error) ?></div><?php endif; ?>
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<div class="field"><label for="u">USERNAME</label><input id="u" name="username" required autofocus autocomplete="username" value="<?= e($_POST['username']??'') ?>"></div>
<div class="field"><label for="p">PASSWORD</label><div class="pw-wrap"><input id="p" type="password" name="password" required autocomplete="current-password"><button type="button" class="pw-toggle" aria-label="Show or hide password"><svg class="ico" viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg></button></div></div>
<button class="btn" type="submit">Sign in to dashboard &rarr;</button>
<div class="hint">Administrator access only &middot; <a href="../index.php">Back to portfolio</a></div></form><script src="admin.js"></script></body></html>