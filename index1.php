<?php
declare(strict_types=1);

// Allowed domains
$allowedDomains = [
    'opendotsolutions.com',
    'opendotsolutions.de',
    'opendotsolutions.shop',
];

// Get requested hostname
$host = strtolower(trim($_SERVER['HTTP_HOST'] ?? ''));

// Remove trailing dot
$host = rtrim($host, '.');

// Find the matching domain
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
    exit('Invalid hostname');
}

// Determine HTTPS
$isHttps = !empty($_SERVER['HTTPS'])
    && $_SERVER['HTTPS'] !== 'off'
    && $_SERVER['HTTPS'] !== '0';

// Cloudflare protocol detection
if (!empty($_SERVER['HTTP_CF_VISITOR'])) {

    $cfVisitor = json_decode(
        $_SERVER['HTTP_CF_VISITOR'],
        true
    );

    if (is_array($cfVisitor)) {

        $scheme = $cfVisitor['scheme'] ?? null;

        if ($scheme === 'https') {
            $isHttps = true;
        } elseif ($scheme === 'http') {
            $isHttps = false;
        }
    }
}

$protocol = $isHttps ? 'https' : 'http';

// Get request URI
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';

$path = parse_url($requestUri, PHP_URL_PATH);

// Redirect only the root path without www
if ($path === '/' && !$hasWww) {

    // Always redirect to the MATCHED domain
    $redirectUrl = $protocol
        . '://www.'
        . $matchedDomain
        . $requestUri;

    header('Location: ' . $redirectUrl, true, 301);
    exit;
}

// No redirect required
http_response_code(200);