<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
//echo 'hi';
require __DIR__ . '/../vendor/autoload.php';
//$app = require __DIR__ . '/../flarum/bootstrap.php';
//$app->boot();
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Flarum\User\User;

$token = $_GET['token'] ?? null;
//echo 'here';

if (!$token) {
    die('Missing token');
}

$secret = '15db885921cad1114ee209f48dc84e325f33983c12e1c68904160f70486ff1c7';

try{
//echo 'before try';
$data = JWT::decode($token, new Key($secret, 'HS256'));
echo '<pre>';
print_r($data);
//echo 'after ';
$email = $data->email;
    $name = $data->name ?? 'User';

    $user = User::where('email', $email)->first();
	print_r($user);
    if (!$user) {
        //$user = User::register($name, $email, uniqid());
       // $user->activate();
      //  $user->save();
    }

    // login user session
    //app('flarum.auth')->logIn($user);

    //header("Location: /");
    exit;

} catch (Exception $e) {
    die('Invalid token: ' . $e->getMessage());


} catch (\Firebase\JWT\ExpiredException $e) {
    die("Token expired");

} catch (\Firebase\JWT\SignatureInvalidException $e) {
    die("Invalid token signature");

} catch (\UnexpectedValueException $e) {
    die("Invalid token");

} catch (\Exception $e) {
    die("Token invalid");
}?>
