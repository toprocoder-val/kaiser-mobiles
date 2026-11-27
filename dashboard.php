<?php require_once 'includes.php'; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dashboard | Kaiser Mobiles</title><link rel="stylesheet" href="assets/style.css"></head><body class="dark">
<header><div class="container nav"><a class="brand" href="index.php">Kaiser Mobiles</a><nav class="navlinks"><a href="index.php">Home</a><a href="submit.php">Enquire</a><a href="dashboard.php">Dashboard</a><?php if(!empty($_SESSION['user_id'])): ?><a href="logout.php">Logout</a><?php else: ?><a href="login.php">Login</a><a href="register.php">Register</a><?php endif; ?></nav></div></header>

<main class="section"><div class="container"><h1>Management dashboard</h1>
<?php require_once 'config.php'; require_admin();
$rows=$pdo->query('SELECT * FROM `enquiries` ORDER BY id DESC')->fetchAll();
?>
<div class="grid"><div class="card"><div class="muted">Total records</div><div class="stat"><?=count($rows)?></div></div><div class="card"><div class="muted">Signed in as</div><strong><?=h($_SESSION['name'])?></strong><p class="small muted">Administrator</p></div></div>
<div class="panel" style="margin-top:20px"><h2>Customer Enquiries</h2><div class="table-wrap"><table><thead><tr><th>ID</th><th>Customer name</th><th>Email</th><th>Phone</th><th>Product of interest</th><th>Message</th><th>Created</th><th>Action</th></tr></thead><tbody>
<?php foreach($rows as $row): ?><tr><td><?=$row['id']?></td><td><?=h($row['customer_name'])?></td><td><?=h($row['email'])?></td><td><?=h($row['phone'])?></td><td><?=h($row['product'])?></td><td><?=h($row['message'])?></td><td><?=h($row['created_at'])?></td><td><a class="btn secondary small" href="edit.php?id=<?=$row['id']?>">Edit</a> <a class="btn danger small" href="delete.php?id=<?=$row['id']?>" onclick="return confirm('Delete this record?')">Delete</a></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="8">No records yet.</td></tr><?php endif; ?></tbody></table></div></div></div></main>
<footer class="footer"><div class="container small">Web Technologies Project · HTML · CSS · JavaScript · PHP · MySQL</div></footer><script src="assets/app.js"></script></body></html>