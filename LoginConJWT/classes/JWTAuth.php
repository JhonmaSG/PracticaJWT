<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JWTAuth {
    private $secret;

    public function __construct($secret) {
        $this->secret = $secret;
    }

    public function login($username, $password) {
        if ($username === 'jhon' && $password === '1234') {
            $payload = [
                'user' => $username,
                'iat' => time(),
                'exp' => time() + 3600
            ];
            return JWT::encode($payload, $this->secret, 'HS256');
        }
        return false;
    }

    public function verify($token) {
        try {
            $decode = JWT::decode($token, new Key($this->secret, 'HS256'));
            return $decode->user;
        } catch (Exception $e) {
            return false;
        }
    }
}
