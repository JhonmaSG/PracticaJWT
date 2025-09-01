<?php
require_once '../classes/JWTAuth.php';
require_once '../config/config.php';

$auth = new JWTAuth(JWT_SECRET);

$token = $_GET['token'] ?? '';
$user = $auth->verify($token);

if ($user) {
    echo "Bienvenido, $user";
} else {
    echo "Token inválido o expirado";
}
