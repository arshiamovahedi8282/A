<?php require __DIR__.'/../includes/bootstrap.php';admin_required();$id=(int)($_GET['id']??0);$s=$pdo->prepare('DELETE FROM products WHERE id=?');$s->execute([$id]);header('Location: index.php');
