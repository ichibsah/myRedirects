# WWW Redirects

This repository contains PHP scripts that redirect requests from an allowed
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

The scripts are alternatives; deploy the one whose allowlist and behavior you
want:

### `index.php`

This is the current entry point and allowlists:

- `embik.com`
- `ibrahimsawadogo.pro`
- `imsawadogo.com`
- `imsawadogo.de`
- `kantamanto.trade`
- `mdglobalfoods.de`
- `opendotsolutions.com`
- `opendotsolutions.de`
- `perfumehubghana.com`
- `pure-heaven.de`
- `reddot.africa`
- `sawadogo.eu`
- `sawadogo.xyz`
- `skylinewebservice.com`
- `skylinewebservice.de`
- `skylinewebservice.uk`
- `sytreasure.com`
- `tulipa369.com`
- `waterservice.biz`
- `wifiboss.link`

`pure-heaven.de` is included in the allowlist, but its nameserver/DNS issue must
be fixed before requests for it can reach this script.

### Other scripts

- `index1.php` is a simpler implementation for
  `opendotsolutions.com`, `opendotsolutions.de`, and `opendotsolutions.shop`.
  It explicitly sets the response status to `200` when it does not redirect.
- `index2.php` allows those same three domains plus
  `skylinewebservice.uk`. It validates the hostname and request URI; requests
  that do not redirect continue through the application.

If deploying an alternative, configure the web server to use that file as the
site's entry point.

## Redirect examples

| Request | Result |
| --- | --- |
| `http://opendotsolutions.com/` | `301` to `http://www.opendotsolutions.com/` |
| `https://opendotsolutions.de/?ref=123` | `301` to `https://www.opendotsolutions.de/?ref=123` |
| `https://www.sawadogo.eu/` | No redirect |
| `https://opendotsolutions.com/about` | No redirect |
| `https://skylinewebservice.uk/` | `301` to `https://www.skylinewebservice.uk/` |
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
