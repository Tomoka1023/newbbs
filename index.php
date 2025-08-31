<?php
// 開発中はエラー表示ON（原因をすぐ出す）
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require __DIR__.'/app/db.php';
require __DIR__.'/app/csrf.php';
require __DIR__.'/app/util.php';

require __DIR__.'/app/auth_admin.php';
$isAdmin = admin_logged_in();

$st = $pdo->query("SELECT id, title, created_at FROM threads WHERE is_deleted=0 ORDER BY id DESC");
$threads = $st->fetchAll();

$BASE = '/newbbs'; // MAMPでは絶対パスはこれで統一
?>
<!doctype html>
<meta charset="utf-8">
<title>匿名掲示板-まさばん-</title>
<link rel="icon" href="favicon.png" type="image/png">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
<link rel="stylesheet" href="<?=$BASE?>/assets/style.css">
<meta name="theme-color" content="#6c5ce7">
  <link rel="manifest" href="<?=$BASE?>/manifest.webmanifest">
  <link rel="apple-touch-icon" href="<?=$BASE?>/assets/icons/icon-192.png">
  <meta name="apple-mobile-web-app-capable" content="yes">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&family=DotGothic16&family=Hachi+Maru+Pop&family=Hina+Mincho&family=Kaisei+Decol&family=M+PLUS+Rounded+1c&family=Yomogi&display=swap" rel="stylesheet">

<div class="container">
  <header class="site-header">
  	<h1 class="site-title">まさばん</h1>
			<div class="header-actions">
				<?php if ($isAdmin): ?>
					<a href="<?=$BASE?>/admin/logout.php">ログアウト</a>
				<?php else: ?>
					<!-- 必要なら管理者ログインへのリンクを出す -->
					<a href="<?=$BASE?>/admin/login.php">管理者ログイン</a>
				<?php endif; ?>
    	</div>
  </header>

<section>
  <h2>新規スレッド作成</h2>
  <form action="<?=$BASE?>/thread_create.php" method="post">
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <input name="title" maxlength="120" required placeholder="スレッドタイトル">
    <button>作成</button>
  </form>
</section>

<section>
  <h2>スレッド一覧</h2>
  <?php if (!$threads): ?>
    <p>まだスレッドがありません。</p>
  <?php else: ?>
    <ul>
      <?php foreach($threads as $t): ?>
        <li>
          <a href="<?=$BASE?>/thread.php?id=<?=$t['id']?>"><?=h($t['title'])?></a>
          <span class="thread-meta"><?=h($t['created_at'])?></span>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>

<script src="<?=$BASE?>/assets/app.js?v=4"></script>
    <script>
      if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
          navigator.serviceWorker.register('<?=$BASE?>/sw.js').catch(console.error);
        });
      }
    </script>
</div>
