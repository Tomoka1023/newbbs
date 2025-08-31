<?php
require __DIR__.'/app/db.php';
require __DIR__.'/app/csrf.php';
require __DIR__.'/app/util.php';
header('Content-Type: application/json; charset=utf-8');

csrf_check($_POST['csrf'] ?? '');
$post_id = (int)($_POST['post_id'] ?? 0);
if (!$post_id) { echo json_encode(['ok'=>false, 'msg'=>'bad post_id']); exit; }

$token_hash = ensure_like_token();

try {
  // まずはINSERTしてみる（同一 (post_id, token_hash) は一意制約で例外になる想定）
  $st = $pdo->prepare("INSERT INTO likes (post_id, token_hash) VALUES (?, ?)");
  $st->execute([$post_id, $token_hash]);
  $status = 'inserted';
} catch (PDOException $e) {
  // 23000系（ユニーク違反）は「既にいいね済み」とみなす。それ以外は再スロー。
  if ($e->getCode() === '23000') {
    $status = 'already';
  } else {
    throw $e;
  }
}

// 常に最新カウントを返す
$st2 = $pdo->prepare("SELECT COUNT(*) FROM likes WHERE post_id=?");
$st2->execute([$post_id]);
$cnt = (int)$st2->fetchColumn();

echo json_encode([
  'ok'      => $status === 'inserted',
  'already' => $status === 'already',
  'likes'   => $cnt,
  'msg'     => $status === 'already' ? '既にいいね済みです' : null
]);
