<?php
require_once '../classes/SessionAuth.php';

$auth = new SessionAuth();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($auth->login($_POST['user'], $_POST['pass'])) {
        header('Location: dashboard.php');
    } else {
        echo "Credenciales inválidas";
    }
}
//Form de login
?>
<form method='POST'>
    Usuario: <input type="text" name="user"><br>
    Contraseña: <input type="password" name="pass"><br>
    <button type="submit">Ingresar</button>
</form>