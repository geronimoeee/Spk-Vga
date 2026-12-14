<?php
require __DIR__ . '/lib/app.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    $_SESSION = [];
    session_destroy();
}
pergi('login.php');
