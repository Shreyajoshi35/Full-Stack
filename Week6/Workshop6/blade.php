<?php

require_once __DIR__ . '/vendor/autoload.php';

use eftec\bladeone\BladeOne;

$views = __DIR__ . '/views';
$cache = __DIR__ . '/cache';

$blade = new BladeOne($views, $cache);

$blade->share('isLoggedIn', isset($_SESSION['user_id']));
$blade->share('username', $_SESSION['username'] ?? null);