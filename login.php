<?php
require __DIR__.'/../app/db.php';
require __DIR__.'/../app/auth_admin.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $u = trim($_POST['username'] ?? '');
  $p = $_POST['password'] ?? '';

  $st = $pdo->prepare("SELECT * FROM admins WHERE username=?");
  $st->execute([$u]);
  $admin = $st->fetch();

  if ($admin && password_verify($p, $admin['password_hash'])) {
    admin_login((int)$admin['id']);
    header('Location: /newbbs/index.php'); // ←ここ重要
    exit;
  }
  $err = 'ログインに失敗しました';
}
?>
<!doctype html>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&family=DotGothic16&family=Hachi+Maru+Pop&family=Hina+Mincho&family=Kaisei+Decol&family=M+PLUS+Rounded+1c&family=Yomogi&display=swap" rel="stylesheet">
<form method="post">
  <input name="username" placeholder="ユーザー名" required>
  <input name="password" type="password" placeholder="パスワード" required>
  <button>ログイン</button>
  <?php if ($err) echo '<p>'.$err.'</p>'; ?>
</form>
