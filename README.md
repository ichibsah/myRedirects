# myRedirects
1. Updated redirect logic for your three domains
I've adapted the PHP redirect logic to your actual domain list from your earlier index:
opendotsolutions.com
opendotsolutions.de
opendotsolutions.shop
The goal is to redirect each root domain to its own www hostname, never to the first domain in the list.

2. Expected redirect behavior
Requested URL	Expected result
http://opendotsolutions.com	301 → http://www.opendotsolutions.com/
https://opendotsolutions.com	301 → https://www.opendotsolutions.com/
http://opendotsolutions.de	301 → http://www.opendotsolutions.de/
https://opendotsolutions.de	301 → https://www.opendotsolutions.de/
http://opendotsolutions.shop	301 → http://www.opendotsolutions.shop/
https://opendotsolutions.shop	301 → https://www.opendotsolutions.shop/
https://www.opendotsolutions.com	No redirect
https://www.opendotsolutions.de	No redirect
https://www.opendotsolutions.shop	No redirect
https://opendotsolutions.com/about	No redirect
https://opendotsolutions.de/page?id=123	No redirect
https://opendotsolutions.shop/?ref=123	301 → https://www.opendotsolutions.shop/?ref=123

5. Edge cases checked
Edge case	Handling
Multiple allowed domains	Matches the exact requested domain
Domain already has www	No redirect
Unknown hostname	HTTP 400
Uppercase hostname	Converted to lowercase
Trailing dot in hostname	Removed
Hostname containing a port	Rejected
Query parameters	Preserved
/about or /page	No redirect
Root path /	Redirects when www is missing
/index.php	No redirect
HTTP versus HTTPS	Preserved when correctly reported
Malformed request target	HTTP 400
Redirect loop	Prevented by checking www
Security note about Cloudflare
The PHP code cannot independently prove that CF-Visitor came from Cloudflare.
For production, configure your origin firewall to accept web traffic only from Cloudflare's published IP ranges, and ensure Cloudflare overwrites forwarded protocol headers.
Also, PHP can validate HTTP_HOST, but it cannot correct a hostname that Nginx or Plesk has already rewritten before passing the request to PHP.

