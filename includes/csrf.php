<?php
declare(strict_types=1);

/**
 * Stateless Double-Submit CSRF Token Helper
 * Works reliably across both local PHP servers and ephemeral Vercel serverless containers.
 */
function sheild_get_or_issue_csrf_token(): string
{
    $existing = (string) ($_COOKIE['sheild_csrf'] ?? '');
    if (preg_match('/^[a-f0-9]{64}$/', $existing) === 1) {
        return $existing;
    }

    $token = bin2hex(random_bytes(32));
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    if (!headers_sent()) {
        setcookie('sheild_csrf', $token, [
            'expires' => 0,
            'path' => '/',
            'secure' => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    $_COOKIE['sheild_csrf'] = $token;
    return $token;
}

function sheild_verify_csrf_token(string $submittedToken): bool
{
    $cookieToken = (string) ($_COOKIE['sheild_csrf'] ?? '');
    if (preg_match('/^[a-f0-9]{64}$/', $cookieToken) !== 1) {
        return false;
    }
    if (preg_match('/^[a-f0-9]{64}$/', $submittedToken) !== 1) {
        return false;
    }

    return hash_equals($cookieToken, $submittedToken);
}
