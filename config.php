<?php declare(strict_types=1);
    session_start();
    date_default_timezone_set('Asia/Kolkata');
    const ROOT = __DIR__.'/';
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
           || ($_SERVER['SERVER_PORT'] ?? null) == 443
           || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    $protocol = $isHttps ? 'https://' : 'http://';

    define("BASE_URL", $protocol.$_SERVER['HTTP_HOST'].'/');

    $defined_role = [
       'superUser' => 'Super User',
       'admin' => 'Admin',
    ];
    define('DEFINED_ROLE', $defined_role);

    define('DB_SERVER', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', 'PappuPassHoGaya2245');
    define('DB_NAME', 'exp_mgr');
