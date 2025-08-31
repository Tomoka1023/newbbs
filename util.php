<?php
function h($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

function ensure_like_token() {
    if (empty($_COOKIE['like_token'])) {
      $val = bin2hex(random_bytes(32));
      $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'); // ← ここ
      setcookie('like_token', $val, time()+60*60*24*365, '/', '', $secure, true);
      $_COOKIE['like_token'] = $val; // 同一リクエスト内で使えるように
    }
    return hash('sha256', $_COOKIE['like_token']);
  }  

function save_image($file): ?string {
  if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
  if ($file['error'] !== UPLOAD_ERR_OK) return null;

  $finfo = finfo_open(FILEINFO_MIME_TYPE);
  $mime = finfo_file($finfo, $file['tmp_name']);
  if (!in_array($mime, ['image/jpeg','image/png','image/webp'])) return null;

  if ($file['size'] > 5*1024*1024) return null;

  $ext = ['image/jpeg'=>'.jpg','image/png'=>'.png','image/webp'=>'.webp'][$mime];
  $dir = __DIR__.'/../uploads/'.date('Y-m');
  if (!is_dir($dir)) mkdir($dir, 0775, true);

  $name = bin2hex(random_bytes(16)).$ext;
  $path = $dir.'/'.$name;
  if (!move_uploaded_file($file['tmp_name'], $path)) return null;

  return '/uploads/'.date('Y-m').'/'.$name; // 表示用パス
}
