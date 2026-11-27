<?php require_once 'includes.php'; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Register | Kaiser Mobiles</title><link rel="stylesheet" href="assets/style.css"></head><body class="dark">
<header><div class="container nav"><a class="brand" href="index.php">Kaiser Mobiles</a><nav class="navlinks"><a href="index.php">Home</a><a href="submit.php">Enquire</a><a href="dashboard.php">Dashboard</a><?php if(!empty($_SESSION['user_id'])): ?><a href="logout.php">Logout</a><?php else: ?><a href="login.php">Login</a><a href="register.php">Register</a><?php endif; ?></nav></div></header>

<main class="section"><div class="container" style="max-width:560px"><div class="panel"><h1>Create account</h1>
<?php
require_once 'config.php';
$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??''); $email=filter_var($_POST['email']??'',FILTER_VALIDATE_EMAIL); $pass=$_POST['password']??'';
 if(!$name || !$email || strlen($pass)<8){$message='Enter a name, valid email and password of at least 8 characters.';}
 else {try{$s=$pdo->prepare('INSERT INTO users(name,email,password_hash) VALUES(?,?,?)');$s->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]);$message='Account created. You can now log in.';}catch(PDOException $e){$message='This email may already be registered.';}}
}
if($message): ?><div class="notice"><?=h($message)?></div><?php endif; ?>
<form method="post" data-validate><label>Name<input name="name" required maxlength="120"></label><label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" minlength="8" required></label><button class="btn">Register</button></form>
<p class="muted small">For initial setup, register your account and promote it to admin using the SQL comment in database/schema.sql.</p></div></div></main>
<footer class="footer"><div class="container small">Web Technologies Project · HTML · CSS · JavaScript · PHP · MySQL</div></footer><script src="assets/app.js"></script></body></html>