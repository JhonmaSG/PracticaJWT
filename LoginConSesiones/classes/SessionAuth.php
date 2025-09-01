<?php
class SessionAuth {
    public function login($username, $password) {
        if ($username === 'jhon' && $password === '1234') {
            session_start();
            $_SESSION['user'] = $username;
            return true;
        }
    }

    public function isAuthenticated() {
        session_start();
        return isset($_SESSION['user']);
    }
}
