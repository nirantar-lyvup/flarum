<?php

use Flarum\Extend;
use Illuminate\Contracts\Events\Dispatcher;

return [
    (new Extend\Routes('forum'))
        ->get('/jwt-login', 'jwt.login', \Custom\JwtSso\JwtLoginController::class)
];
