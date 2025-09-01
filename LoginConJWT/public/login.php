<?php
require_once '../classes/JWTAuth.php';
require_once '../config/config.php';

$auth = new JWTAuth(JWT_SECRET);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $auth->login($_POST['user'], $_POST['pass']);
    if ($token) {
        echo "Tu token es: <br><textarea rows='5' cols='60'>$token</textarea>";
    } else {
        echo "Credenciales inválidas";
    }
}
?>

<form method="POST">
    Usuario: <input type="text" name="user"><br>
    Contraseña: <input type="password" name="pass"><br>
    <button type="submit">Generar Token</button>
</form>