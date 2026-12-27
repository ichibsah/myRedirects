Yes. Your old solution is actually more flexible than the current one, and we can combine both approaches.
After examining source and index 1, I found that your original system supported:
Mapping each source domain to a specific destination.
Redirecting to another domain or a particular page.
Adding default query parameters using key 2.
Selecting HTTPS using key 443.
Controlling whether a redirect tracking ID is appended using key 14.
Preserving incoming query parameters.
Optional statistics, logging, and debugging.
I recommend preserving those capabilities while modernizing the implementation for PHP 8, Plesk, Nginx, and Cloudflare.
1. Proposed structure
Keep the separation from your original design:
source.php: All redirect rules and settings.
index.php: Validates requests, matches rules, and performs redirects.
This lets you change redirect destinations without editing the redirect engine.

What you can control
Setting	Purpose
destination	Target hostname and optional path
scheme	http, https, or preserve
root_only	Redirect only / when true
preserve_query	Keep original URL parameters
default_query	Append predefined parameters
redirect_id	Generate a tracking identifier
status	Choose 301, 302, 307, or 308

4. How this improves your original solution
Your original index 1 used a Sourceurl class to look up the requested hostname, then constructed the destination using values returned by Search().
The merged approach keeps that idea but improves several areas:
Exact domain matching: Every domain gets its own destination.
Modern PHP: Uses current syntax and random_bytes() instead of older random-number generation.
Configurable redirects: Each domain can have different behavior.
Cloudflare support: Can preserve the visitor's original protocol.
Host validation: Rejects unrecognized hostnames.
No automatic redirect ID: Tracking is explicitly enabled per domain.
Root-only control: Your original requirement remains the default.


How it works
For example:
Incoming URL	Redirect destination
https://embik.com	https://www.embik.com/
https://imsawadogo.de	https://www.imsawadogo.de/
https://opendotsolutions.com	https://www.opendotsolutions.com/
https://reddot.africa	https://www.reddot.africa/
https://skylinewebservice.uk	https://www.skylinewebservice.uk/
https://waterservice.biz	https://www.waterservice.biz/
https://wifiboss.link	https://www.wifiboss.link/
Customize individual redirects
For example, to redirect embik.com to a different destination:
$rules['embik.com']['destination'] =
    'www.opendotsolutions.com/embik/';
Or force HTTPS for a specific domain:
$rules['imsawadogo.de']['scheme'] = 'https';
Or redirect every path rather than just the homepage:
$rules['waterservice.biz']['root_only'] = false;
These changes belong in the OPTIONAL DOMAIN OVERRIDES section.
Compatibility with your index.php
This configuration uses the same structure as the modernized index.php from our previous discussion.
You do not need to manually add all 20 domains to index.php. It reads the domain configuration directly from source.php.
One important improvement: I recommend keeping all domain-specific settings in source.php and leaving index.php as the redirect engine. This follows the central configuration approach from your original system while making it easier to manage additional domains.