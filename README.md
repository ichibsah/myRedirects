# WWW Redirects

This repository contains two PHP scripts that redirect requests from an allowed
domain's root URL to the matching `www` hostname. For example,
`https://opendotsolutions.de/` redirects to
`https://www.opendotsolutions.de/`.

## What the scripts do

Both scripts:

- Allow only the domains listed in their `$allowedDomains` array.
- Redirect only requests for `/` that do not already use `www`.
- Use a permanent `301` redirect and preserve the request's scheme and URI,
  including query parameters.
- Send requests for unknown hostnames a `400` response.
- Build the redirect hostname from the allowlist, rather than from arbitrary
  request input.

Requests for `www` hostnames or non-root paths are not redirected.

## Choosing a script

The scripts are alternatives; choose the one whose allowlist and behavior you
want to deploy:

| File | Allowed domains | Additional behavior |
| --- | --- | --- |
| `index1.php` | `opendotsolutions.com`, `opendotsolutions.de`, `opendotsolutions.shop` | A simpler implementation. Non-redirect requests are explicitly given a `200` status. |
| `index2.php` | The same three domains, plus `skylinewebservice.uk` | Validates the hostname and request URI before redirecting. Non-redirect requests continue through the rest of the application. |

For the script to run as the site's front controller, deploy the chosen file as
the entry point configured by your web server (commonly `index.php`).

## Redirect examples

| Request | Result |
| --- | --- |
| `http://opendotsolutions.com/` | `301` to `http://www.opendotsolutions.com/` |
| `https://opendotsolutions.de/?ref=123` | `301` to `https://www.opendotsolutions.de/?ref=123` |
| `https://www.opendotsolutions.shop/` | No redirect |
| `https://opendotsolutions.com/about` | No redirect |
| `https://skylinewebservice.uk/` with `index2.php` | `301` to `https://www.skylinewebservice.uk/` |
| A hostname not in the selected script's allowlist | `400 Bad Request` |

The destination scheme is determined from PHP's HTTPS setting. When a valid
`CF-Visitor` header is present, its `scheme` value takes precedence.

## Cloudflare note

The PHP code cannot prove that a `CF-Visitor` header came from Cloudflare.
For production, block direct web access to the origin and allow traffic only
from Cloudflare's published IP ranges. Configure Cloudflare to overwrite
forwarded protocol headers. Also ensure the web server passes the original
hostname to PHP; PHP cannot recover a hostname that Nginx or Plesk has already
rewritten.
