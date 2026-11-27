<?php
require_once 'includes.php'; require_once 'config.php'; require_admin();
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
if($id){$s=$pdo->prepare('DELETE FROM `enquiries` WHERE id=?');$s->execute([$id]);}
header('Location: dashboard.php');exit;
?>