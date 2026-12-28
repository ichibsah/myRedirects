<?php
declare(strict_types=1);

/*
 * Multi-Domain Redirect Configuration
 *
 * scheme:
 *   preserve = Keep HTTP or HTTPS
 *   https    = Force HTTPS
 *   http     = Force HTTP
 *
 * root_only:
 *   true  = Redirect only /
 *   false = Redirect all paths
 *
 * preserve_query:
 *   true  = Preserve incoming query parameters
 *   false = Discard incoming query parameters
 *
 * redirect_id:
 *   true  = Append tracking ID
 *   false = Disable tracking ID
 *
 * status:
 *   301 = Permanent redirect
 *   302 = Temporary redirect
 *   307 = Temporary redirect, preserve method
 *   308 = Permanent redirect, preserve method
 */

// All managed domains
$domains = [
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
    'skylinewebservice.co.uk',
    'skylinewebservice.uk',
    'sytreasure.com',
    'tulipa369.com',
    'waterservice.biz',
    'wifiboss.link',
];

// Default redirect settings
$defaults = [
    'scheme' => 'preserve',
    'root_only' => true,
    'preserve_query' => true,
    'default_query' => '',
    'redirect_id' => false,
    'status' => 301,
];

// Generate redirect rules
$rules = [];

foreach ($domains as $domain) {

    $rules[$domain] = array_merge(
        $defaults,
        [
            'destination' => 'www.' . $domain,
        ]
    );
}

$rules['attendance.waterservice.biz']['destination'] =
    'www.waterservice.biz/hr_attendance/d7acdfca-90ed-4085-ae95-51c7d4130150';
$rules['attendance.waterservice.biz']['scheme'] = 'https';

/*
 * OPTIONAL DOMAIN OVERRIDES
 *
 * Customize individual domains below.
 *
 * Uncomment examples to activate.
 */

// Example 1: Force HTTPS
/*
$rules['opendotsolutions.com']['scheme'] = 'https';
*/

// Example 2: Redirect to another website
/*
$rules['opendotsolutions.shop']['destination'] =
    'www.opendotsolutions.com/shop/';
*/

// Example 3: Redirect all paths
/*
$rules['embik.com']['root_only'] = false;
*/

// Example 4: Add default query parameters
/*
$rules['waterservice.biz']['default_query'] =
    'source=redirect';
*/

// Example 5: Enable redirect tracking
/*
$rules['reddot.africa']['redirect_id'] = true;
*/

// Example 6: Temporary redirect
/*
$rules['wifiboss.link']['status'] = 302;
*/

return $rules;