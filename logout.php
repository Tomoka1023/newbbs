<?php
require_once __DIR__.'/../app/auth_admin.php';

admin_logout();
header('Location: /newbbs/index.php');
exit;