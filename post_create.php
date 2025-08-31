<?php
require __DIR__.'/app/db.php';
require __DIR__.'/app/csrf.php';
require __DIR__.'/app/util.php';
session_start();

csrf_check($_POST['csrf'] ?? '');
$thread_id = (int)($_POST['thread_id'] ?? 0);
$name = trim($_POST['display_name'] ?? '');
$body = trim($_POST['body'] ?? '');

if (!$thread_id || ($name==='' && $body==='' && empty($_FILES['image']))) {
  header("Location: /newbbs/thread.php?id=".$thread_id); exit;
}

$image_path = save_image($_FILES['image'] ?? []);

$st = $pdo->prepare("INSERT INTO posts (thread_id, display_name, body, image_path) VALUES (?,?,?,?)");
$st->execute([$thread_id, $name ?: '名無し', $body, $image_path]);

header("Location: /newbbs/thread.php?id=".$thread_id."#p".$pdo->lastInsertId());
