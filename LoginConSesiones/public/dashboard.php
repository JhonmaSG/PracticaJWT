<?php
require_once '../classes/SessionAuth.php';

$auth = new SessionAuth();
if (!$auth->isAuthenticated()) {
    header('Location: login.php');
    exit;
}

echo "Bienvenido, " . $_SESSION['user'];
