<?php

namespace Custom\JwtSso;

use Psr\Http\Message\ServerRequestInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Flarum\User\User;

class JwtLoginController
{
    public function __invoke(ServerRequestInterface $request)
    {
        $token = $request->getQueryParams()['token'] ?? null;

        if (!$token) {
            return new \Flarum\Http\Response('Missing token', 400);
        }

        $secret = '15db885921cad1114ee209f48dc84e325f33983c12e1c68904160f70486ff1c7';

        $data = JWT::decode($token, new Key($secret, 'HS256'));

        $user = User::where('email', $data->email)->first();

        if (!$user) {
            $user = User::register($data->name, $data->email, uniqid());
            $user->activate();
            $user->save();
        }

        app('flarum.auth')->logIn($user);

        return redirect('/');
    }
}
