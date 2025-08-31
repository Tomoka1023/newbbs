<?php
// /delete.php
require __DIR__ . '/app/db.php';
require __DIR__ . '/app/csrf.php';
require __DIR__ . '/app/auth_admin.php';

require_admin(); // 管理者以外お断り

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405); exit('Method Not Allowed');
}
csrf_check($_POST['csrf'] ?? '');

$type = $_POST['type'] ?? '';
$id   = (int)($_POST['id'] ?? 0);
if (!$id || !in_array($type, ['thread','post'], true)) {
  http_response_code(400); exit('Bad Request');
}

if ($type === 'thread') {
    $st = $pdo->prepare('UPDATE threads SET is_deleted=1 WHERE id=?');
    $st->execute([$id]);
    header('Location: /newbbs/index.php');
    exit;
  }
  
  // 投稿の場合：リダイレクト先のために thread_id を取る
  $tidSt = $pdo->prepare('SELECT thread_id FROM posts WHERE id=?');
  $tidSt->execute([$id]);
  $thread_id = (int)$tidSt->fetchColumn();
  
  $st = $pdo->prepare('UPDATE posts SET is_deleted=1 WHERE id=?');
  $st->execute([$id]);
  
  header('Location: ' . ($thread_id ? "/newbbs/thread.php?id={$thread_id}" : '/newbbs/index.php'));
  exit;
