<?php
declare(strict_types=1);

/*
 * Multi-domain WWW Redirect
 *
 * - HTTP 301 permanent redirect
 * - Only redirects root path (/)
 * - Preserves HTTP/HTTPS
 * - Cloudflare compatible
 * - Prevents open redirects
 * - Supports multiple domains
 * - Preserves query strings
 * - Prevents redirect loops
 */

// Allowed domains
$allowedDomains = [
    'embik.com',
    'ibrahimsawadogo.pro',
    'imsawadogo.com',
    'imsawadogo.de',
    'kantamanto.trade',
    'mdglobalfoods.de',
    'opendotsolutions.com',
    'opendotsolutions.de',
    'perfumehubghana.com',
    'pure-heaven.de',
    'reddot.africa',
    'sawadogo.eu',
    'sawadogo.xyz',
    'skylinewebservice.com',
    'skylinewebservice.de',
    'skylinewebservice.uk',
    'sytreasure.com',
    'tulipa369.com',
    'waterservice.biz',
    'wifiboss.link',
];

// Normalize hostname
$host = strtolower(
    rtrim(trim($_SERVER['HTTP_HOST'] ?? ''), '.')
);

// Reject unexpected host formats, including ports
if (
    $host === '' ||
    !preg_match('/^[a-z0-9.-]+$/D', $host)
) {
    http_response_code(400);
    exit('Invalid hostname');
}

// Identify matching domain
$matchedDomain = null;
$hasWww = false;

foreach ($allowedDomains as $domain) {

    if ($host === $domain) {
        $matchedDomain = $domain;
        break;
    }

    if ($host === 'www.' . $domain) {
        $matchedDomain = $domain;
        $hasWww = true;
        break;
    }
}

// Reject unknown domains
if ($matchedDomain === null) {
    http_response_code(400);
    exit('Hostname not allowed');
}

// Determine HTTPS
$isHttps = isset($_SERVER['HTTPS'])
    && !in_array(
        strtolower((string) $_SERVER['HTTPS']),
        ['', 'off', '0'],
        true
    );

// Cloudflare protocol detection
// Only trust CF-Visitor when direct origin access
// is blocked and Cloudflare overwrites the header.
if (!empty($_SERVER['HTTP_CF_VISITOR'])) {

    $cfVisitor = json_decode(
        $_SERVER['HTTP_CF_VISITOR'],
        true
    );

    if (
        is_array($cfVisitor) &&
        isset($cfVisitor['scheme']) &&
        in_array(
            $cfVisitor['scheme'],
            ['http', 'https'],
            true
        )
    ) {
        $isHttps = $cfVisitor['scheme'] === 'https';
    }
}

$scheme = $isHttps ? 'https' : 'http';

// Requested URI
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';

// Validate request target
if (
    $requestUri === '' ||
    $requestUri[0] !== '/' ||
    str_starts_with($requestUri, '//') ||
    preg_match('/[\x00-\x1F\x7F]/', $requestUri)
) {
    http_response_code(400);
    exit('Invalid request URI');
}

// Extract path
$path = parse_url($requestUri, PHP_URL_PATH);

// Only redirect root requests without www
if ($path === '/' && !$hasWww) {

    $redirectUrl =
        $scheme .
        '://www.' .
        $matchedDomain .
        $requestUri;

    header('Location: ' . $redirectUrl, true, 301);
    exit;
}

// No redirect: normal application execution continues