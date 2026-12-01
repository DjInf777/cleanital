<?php
// Looks up a mail credential without storing it in source control.
// Order: environment variable CLEANITAL_MAIL_<KEY>, then emails/secrets.php (git-ignored).
function mail_secret(string $key): string
{
    $env = getenv('CLEANITAL_MAIL_' . strtoupper($key));
    if ($env !== false && $env !== '') {
        return $env;
    }
    static $file = null;
    if ($file === null) {
        $path = __DIR__ . '/secrets.php';
        $file = is_file($path) ? (require $path) : [];
    }
    return (string)($file[$key] ?? '');
}
