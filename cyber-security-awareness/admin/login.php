<?php
require_once __DIR__.'/../includes/functions.php';
require_once __DIR__.'/../config/database.php';
if(is_array($_SESSION??null) && isset($_SESSION['admin_id'])) redirect('dashboard.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verifyCsrf()){$error='Invalid session. Refresh and try again.';}else{
  $username=trim((string)($_POST['username']??''));$password=(string)($_POST['password']??'');
  if($username===''||$password===''){$error='Enter both username and password.';}else{try{$pdo=databaseConnection();$stmt=$pdo->prepare('SELECT id,username,password_hash FROM admin WHERE username=? LIMIT 1');$stmt->execute([$username]);$admin=$stmt->fetch();if($admin&&password_verify($password,$admin['password_hash'])){session_regenerate_id(true);$_SESSION['admin_id']=$admin['id'];$_SESSION['admin_username']=$admin['username'];redirect('dashboard.php');}$error='Invalid username or password.';}catch(Throwable $e){$error='Unable to connect to the database.';}}}
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login | Cyber Security Awareness</title><link rel="stylesheet" href="../assets/css/style.css"></head><body class="login-page"><main class="login-shell"><a class="brand" href="../index.php"><span class="brand-mark">CS</span><span>Cyber Security <strong>Awareness</strong></span></a><form class="login-card" method="post"><h1>Admin Login</h1><?php if($error):?><div class="alert error" role="alert"><?=e($error)?></div><?php endif;?><input type="hidden" name="csrf_token" value="<?=e(csrfToken())?>"><div class="field"><label for="username">Username</label><input id="username" name="username" autocomplete="username" required value="<?=e((string)($_POST['username']??''))?>"></div><div class="field"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required></div><button class="btn primary" type="submit">Sign in</button><a href="../index.php">← Return to website</a></form></main></body></html>
