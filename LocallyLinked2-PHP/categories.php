<?php
require_once __DIR__ . '/config/app.php';

$params = [];
if (!empty($_GET['category'])) {
    $params['category'] = $_GET['category'];
}

redirectToView('categories', $params);
