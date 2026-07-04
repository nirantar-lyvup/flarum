<?php
require __DIR__ . '/../vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
$secret = "15db885921cad1114ee209f48dc84e325f33983c12e1c68904160f70486ff1c7";

$payload = [
    "sub" => 1,
    "email" => "raj.patidar@gmail.com",
    "name" => "raj patidar",
    "iat" => time(),
    "exp" => time() + 300
];

$jwt = JWT::encode($payload, $secret, 'HS256');

echo $jwt;
