<?php
declare(strict_types=1);

// Load redirect rules
$rules = require __DIR__ . '/source.php';

// Normalize and validate incoming hostname
$host = strtolower(trim($_SERVER['HTTP_HOST'] ?? ''));

if (str_ends_with($host, '.')) {
    $host = substr($host, 0, -1);
}

if (
    !preg_match(
        '/^(?=.{1,253}$)[a-z0-9.-]+$/D',
        $host
    )
) {
    http_response_code(400);
    exit('Invalid hostname');
}

// Allow configured sources and destinations only
$allowedHosts = [];

foreach ($rules as $source => $rule) {

    $allowedHosts[] = strtolower($source);

    $destinationHost = parse_url(
        'https://' . $rule['destination'],
        PHP_URL_HOST
    );

    if (is_string($destinationHost)) {
        $allowedHosts[] = strtolower($destinationHost);
    }
}

if (!in_array($host, $allowedHosts, true)) {
    http_response_code(400);
    exit('Hostname not allowed');
}

// If there is no redirect rule, continue normally
if (!isset($rules[$host])) {
    return;
}

$rule = $rules[$host];

// Determine original scheme
$isHttps = isset($_SERVER['HTTPS'])
    && !in_array(
        strtolower((string) $_SERVER['HTTPS']),
        ['', 'off', '0'],
        true
    );

// Cloudflare visitor protocol
// Trust this only when the origin is restricted
// to Cloudflare and the header is overwritten.
if (!empty($_SERVER['HTTP_CF_VISITOR'])) {

    $visitor = json_decode(
        $_SERVER['HTTP_CF_VISITOR'],
        true
    );

    if (
        is_array($visitor) &&
        isset($visitor['scheme']) &&
        in_array(
            $visitor['scheme'],
            ['http', 'https'],
            true
        )
    ) {
        $isHttps = $visitor['scheme'] === 'https';
    }
}

$scheme = match ($rule['scheme'] ?? 'preserve') {
    'http' => 'http',
    'https' => 'https',
    default => $isHttps ? 'https' : 'http',
};

// Validate request URI
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';

if (
    $requestUri === '' ||
    $requestUri[0] !== '/' ||
    str_starts_with($requestUri, '//') ||
    preg_match('/[\x00-\x1F\x7F]/', $requestUri)
) {
    http_response_code(400);
    exit('Invalid request URI');
}

$path = parse_url($requestUri, PHP_URL_PATH);

// Only root path when configured
if (
    ($rule['root_only'] ?? true) &&
    $path !== '/'
) {
    return;
}

// Build destination URL
$destination = $rule['destination'];

if (!preg_match('/^[a-z0-9.-]+(?:\/[^?#]*)?$/iD', $destination)) {
    http_response_code(500);
    exit('Invalid redirect configuration');
}

$destinationUrl = $scheme . '://' . $destination;

// Preserve path when redirecting all paths
if (!($rule['root_only'] ?? true)) {
    $destinationUrl .= $path === '/' ? '/' : $path;
} elseif (!str_contains($destination, '/')) {
    $destinationUrl .= '/';
}

// Build query parameters
$queryParts = [];

$defaultQuery = $rule['default_query'] ?? '';

if ($defaultQuery !== '') {
    $queryParts[] = ltrim($defaultQuery, '?&');
}

if ($rule['preserve_query'] ?? true) {

    $incomingQuery = parse_url(
        $requestUri,
        PHP_URL_QUERY
    );

    if (is_string($incomingQuery) && $incomingQuery !== '') {
        $queryParts[] = $incomingQuery;
    }
}

// Optional tracking ID
if ($rule['redirect_id'] ?? false) {
    $queryParts[] = 'redirectid=' . bin2hex(random_bytes(16));
}

if ($queryParts !== []) {
    $destinationUrl .= '?' . implode('&', $queryParts);
}

// Prevent redirects to the same URL
$currentUrl = ($isHttps ? 'https' : 'http')
    . '://' . $host . $requestUri;

if ($destinationUrl === $currentUrl) {
    return;
}

// Redirect
$status = (int) ($rule['status'] ?? 301);

if (!in_array($status, [301, 302, 307, 308], true)) {
    http_response_code(500);
    exit('Invalid redirect status');
}

header('Location: ' . $destinationUrl, true, $status);
exit;