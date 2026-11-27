<?php
require_once 'includes.php'; require_once 'config.php'; require_admin();
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT); if(!$id){header('Location: dashboard.php');exit;}
$st=$pdo->prepare('SELECT * FROM `enquiries` WHERE id=?');$st->execute([$id]);$record=$st->fetch();
if(!$record){http_response_code(404);exit('Record not found.');}
$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $keys=['customer_name', 'email', 'phone', 'product', 'message']; $values=[]; foreach($keys as $key){$values[$key]=trim($_POST[$key]??'');}
 $valid=true;foreach($values as $v){if($v==='')$valid=false;}
 if(!$valid){$message='All fields are required.';}
 else {$sets=implode(',',array_map(fn($k)=>"`$k`=?",array_keys($values)));$params=array_values($values);$params[]=$id;$pdo->prepare('UPDATE `enquiries` SET '.$sets.' WHERE id=?')->execute($params);header('Location: dashboard.php');exit;}
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Edit record</title><link rel="stylesheet" href="assets/style.css"></head><body class="dark"><header><div class="container nav"><a class="brand" href="dashboard.php">Management dashboard</a><a href="logout.php">Logout</a></div></header><main class="section"><div class="container" style="max-width:680px"><div class="panel"><h1>Edit record #<?=$id?></h1><?php if($message): ?><div class="notice error"><?=h($message)?></div><?php endif; ?><form method="post" data-validate><label>Customer name<input name="customer_name" value="<?=h($record['customer_name'])?>" required maxlength="200"></label><label>Email<input name="email" value="<?=h($record['email'])?>" required maxlength="200"></label><label>Phone<input name="phone" value="<?=h($record['phone'])?>" required maxlength="200"></label><label>Product of interest<input name="product" value="<?=h($record['product'])?>" required maxlength="200"></label><label>Message<input name="message" value="<?=h($record['message'])?>" required maxlength="200"></label><button class="btn">Save changes</button><a class="btn secondary" href="dashboard.php">Cancel</a></form></div></div></main><script src="assets/app.js"></script></body></html>