<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    protected $except = [];

    protected function tokensMatch($request)
    {
        $requestToken = $this->getTokenFromRequest($request);
        $sessionToken = $request->session()->token();

        \Log::info('CSRF_CHECK', [
            'url'           => $request->fullUrl(),
            'method'        => $request->method(),
            'request_token' => $requestToken,
            'session_token' => $sessionToken,
            'match'         => is_string($sessionToken) && is_string($requestToken) && hash_equals($sessionToken, $requestToken),
            'session_id'    => $request->session()->getId(),
            'has_cookie'    => $request->cookies->has('laravel_session'),
        ]);

        return parent::tokensMatch($request);
    }
}