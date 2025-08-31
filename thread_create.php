<?php
require __DIR__.'/app/db.php';
require __DIR__.'/app/csrf.php';
csrf_check($_POST['csrf'] ?? '');
$title = trim($_POST['title'] ?? '');
if ($title === '') { header('Location: /newbbs/index.php'); exit; }
$st = $pdo->prepare("INSERT INTO threads (title) VALUES (?)");
$st->execute([$title]);
$id = $pdo->lastInsertId();
header("Location: /newbbs/thread.php?id=".$id);
