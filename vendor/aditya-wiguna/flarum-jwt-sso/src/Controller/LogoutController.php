<?php

namespace AdityaWiguna\JwtSSO\Controller;

use Flarum\Http\SessionAuthenticator;
use Flarum\Settings\SettingsRepositoryInterface;
use Laminas\Diactoros\Response\RedirectResponse;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Log\LoggerInterface;

class LogoutController implements RequestHandlerInterface
{
    protected $settings;
    protected $logger;
    protected $authenticator;

    public function __construct(
        SettingsRepositoryInterface $settings,
        LoggerInterface $logger,
        SessionAuthenticator $authenticator
    ) {
        $this->settings = $settings;
        $this->logger = $logger;
        $this->authenticator = $authenticator;
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $clientIp = $this->getClientIp($request);
        $session = $request->getAttribute('session');

        $this->logger->info('SSO logout', [
            'access_token' => $session->get('access_token'),
            'ip' => $clientIp,
        ]);

        $this->authenticator->logOut($session);

        $mainSiteUrl = $this->settings->get('jwt-sso.main_site_url');
        $logoutUrl = $this->settings->get('jwt-sso.logout_url');

        if (!$logoutUrl) {
            $logoutUrl = $mainSiteUrl ? $mainSiteUrl . '/logout' : 'http://localhost/flarum/public';
        }

        return new RedirectResponse($logoutUrl);
    }

    protected function getClientIp(ServerRequestInterface $request): string
    {
        $serverParams = $request->getServerParams();

        $headers = [
            'HTTP_CF_CONNECTING_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_REAL_IP',
            'REMOTE_ADDR',
        ];

        foreach ($headers as $header) {
            if (!empty($serverParams[$header])) {
                $ip = trim(explode(',', $serverParams[$header])[0]);
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }

        return isset($serverParams['REMOTE_ADDR']) ? $serverParams['REMOTE_ADDR'] : 'unknown';
    }
}
