<?php require_once 'includes.php'; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Submit | Kaiser Mobiles</title><link rel="stylesheet" href="assets/style.css"></head><body class="dark">
<header><div class="container nav"><a class="brand" href="index.php">Kaiser Mobiles</a><nav class="navlinks"><a href="index.php">Home</a><a href="submit.php">Enquire</a><a href="dashboard.php">Dashboard</a><?php if(!empty($_SESSION['user_id'])): ?><a href="logout.php">Logout</a><?php else: ?><a href="login.php">Login</a><a href="register.php">Register</a><?php endif; ?></nav></div></header>

<main class="section"><div class="container" style="max-width:680px"><div class="panel"><h1>Product enquiry</h1>
<?php require_once 'config.php'; $message='';
if($_SERVER['REQUEST_METHOD']==='POST') {
 $values=[]; foreach(["customer_name", "email", "phone", "product", "message"] as $key) {$values[$key]=trim($_POST[$key]??'');}
 $valid=true; foreach($values as $v){if($v==='')$valid=false;}
 if(!$valid){$message='Please complete all fields.';}
 else { $keys=array_keys($values);$sql='INSERT INTO `enquiries` (`'.implode('`,`',$keys).'`) VALUES ('.implode(',',array_fill(0,count($keys),'?')).')';$st=$pdo->prepare($sql);$st->execute(array_values($values));$message='Your submission was saved successfully.';}
}
if($message): ?><div class="notice"><?=h($message)?></div><?php endif; ?>
<form method="post" data-validate><label>Customer name<input name="customer_name" required maxlength="200"></label><label>Email<input name="email" required maxlength="200"></label><label>Phone<input name="phone" required maxlength="200"></label><label>Product of interest<input name="product" required maxlength="200"></label><label>Message<input name="message" required maxlength="200"></label><button class="btn">Submit</button></form></div></div></main>
<footer class="footer"><div class="container small">Web Technologies Project · HTML · CSS · JavaScript · PHP · MySQL</div></footer><script src="assets/app.js"></script></body></html>