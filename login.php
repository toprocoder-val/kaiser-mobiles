<?php require_once 'includes.php'; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login | Kaiser Mobiles</title><link rel="stylesheet" href="assets/style.css"></head><body class="dark">
<header><div class="container nav"><a class="brand" href="index.php">Kaiser Mobiles</a><nav class="navlinks"><a href="index.php">Home</a><a href="submit.php">Enquire</a><a href="dashboard.php">Dashboard</a><?php if(!empty($_SESSION['user_id'])): ?><a href="logout.php">Logout</a><?php else: ?><a href="login.php">Login</a><a href="register.php">Register</a><?php endif; ?></nav></div></header>

<main class="section"><div class="container" style="max-width:560px"><div class="panel"><h1>Login</h1>
<?php
require_once 'config.php'; $message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $s=$pdo->prepare('SELECT * FROM users WHERE email=?');$s->execute([trim($_POST['email']??'')]);$u=$s->fetch();
 if($u && password_verify($_POST['password']??'',$u['password_hash'])){session_regenerate_id(true);$_SESSION['user_id']=$u['id'];$_SESSION['name']=$u['name'];$_SESSION['role']=$u['role'];header('Location: dashboard.php');exit;}
 $message='Invalid email or password.';
}
if($message): ?><div class="notice error"><?=h($message)?></div><?php endif; ?>
<form method="post" data-validate><label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" required></label><button class="btn">Login</button></form></div></div></main>
<footer class="footer"><div class="container small">Web Technologies Project · HTML · CSS · JavaScript · PHP · MySQL</div></footer><script src="assets/app.js"></script></body></html>