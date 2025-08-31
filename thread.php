<?php
require __DIR__.'/app/db.php';
require __DIR__.'/app/csrf.php';
require __DIR__.'/app/util.php';
require __DIR__.'/app/auth_admin.php';

$BASE = '/newbbs';
$tid = (int)($_GET['id'] ?? 0);

// 自分のlike識別トークン（クッキー→ハッシュ）
$myTokenHash = ensure_like_token();

$st = $pdo->prepare("SELECT * FROM threads WHERE id=? AND is_deleted=0");
$st->execute([$tid]);
$thread = $st->fetch();
if (!$thread) { http_response_code(404); exit('Thread not found'); }

$st = $pdo->prepare("
  SELECT
	p.*,
    (SELECT COUNT(*) FROM likes l WHERE l.post_id = p.id) AS like_count,
    EXISTS(
      SELECT 1 FROM likes l2
      WHERE l2.post_id = p.id AND l2.token_hash = ?
    ) AS liked
  FROM posts p
  WHERE p.thread_id = ? AND p.is_deleted = 0
  ORDER BY p.id ASC
");
$st->execute([$myTokenHash, $tid]);
$posts = $st->fetchAll();

$token = csrf_token();
$isAdmin = admin_logged_in();
?>
<!doctype html><meta charset="utf-8">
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
<h1 class="site-title"><?=h($thread['title'])?></h1>
<div class="header-actions">
<a href="<?=$BASE?>/">← スレッド一覧へ</a>

<?php if ($isAdmin): ?>
  <!-- スレッド削除 -->
  <form action="<?=$BASE?>/delete.php" method="post" style="display:inline">
    <input type="hidden" name="csrf" value="<?=h($token)?>">
    <input type="hidden" name="type" value="thread">
    <input type="hidden" name="id" value="<?=$thread['id']?>">
    <button onclick="return confirm('このスレッドを削除しますか？');">[スレ削除]</button>
  </form>
<?php endif; ?>
</div>
</header>

<section class="posts">
  <?php foreach($posts as $p): ?>
		<?php $liked = !empty($p['liked']); ?>
    <article class="post" id="p<?=$p['id']?>">
      <header>
        <strong><?=h($p['display_name'] ?: '名無し')?></strong>
        <small><?=h($p['created_at'])?></small>
      </header>
      <p><?=nl2br(h($p['body']))?></p>
      <?php if ($p['image_path']): ?>
        <figure class="post-image">
					<img src="<?=$BASE . h($p['image_path'])?>" alt="" class="post-img">
				</figure>
      <?php endif; ?>

			<button
				class="like-btn<?= $p['liked'] ? ' liked' : '' ?>"
				data-post-id="<?=$p['id']?>"
				aria-pressed="<?= $p['liked'] ? 'true' : 'false' ?>">
				いいね (<span><?=$p['like_count']?></span>)
      </button>

      <?php if ($isAdmin): ?>
        <!-- 投稿削除 -->
        <form action="<?=$BASE?>/delete.php" method="post" style="display:inline">
          <input type="hidden" name="csrf" value="<?=h($token)?>">
          <input type="hidden" name="type" value="post">
          <input type="hidden" name="id" value="<?=$p['id']?>">
          <button onclick="return confirm('この投稿を削除しますか？');">[削除]</button>
        </form>
      <?php endif; ?>
    </article>
  <?php endforeach; ?>
</section>

<section>
  <h2>投稿する</h2>
  <form action="<?=$BASE?>/post_create.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?=h($token)?>">
    <input type="hidden" name="thread_id" value="<?=$tid?>">
    <input name="display_name" maxlength="40" placeholder="名前（省略可）">
    <textarea name="body" rows="5" placeholder="本文"></textarea>
    <input type="file" name="image" accept="/image/*">
    <button>送信</button>
  </form>
</section>
</div>
<script>window.CSRF="<?=$token?>";</script>
<script src="<?=$BASE?>/assets/app.js?v=4"></script>
    <script>
      if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
          navigator.serviceWorker.register('<?=$BASE?>/sw.js').catch(console.error);
        });
      }
    </script>
