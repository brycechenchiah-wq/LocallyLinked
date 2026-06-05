<?php
require_once __DIR__ . '/config/app.php';

$params = [];
if (!empty($_GET['id'])) {
    $params['id'] = (int) $_GET['id'];
}

redirectToView('product', $params);
