<?php
require_once __DIR__ . '/../includes/init.php';

session_destroy();
session_start();
setFlash('Signed out successfully!');
redirectToView('profile');
exit;
