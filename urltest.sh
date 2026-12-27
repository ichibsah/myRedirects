#!/usr/bin/env bash

domains=(
    "embik.com"
    "ibrahimsawadogo.pro"
    "imsawadogo.com"
    "imsawadogo.de"
    "kantamanto.trade"
    "mdglobalfoods.de"
    "opendotsolutions.com"
    "opendotsolutions.de"
    "perfumehubghana.com"
    "pure-heaven.de"
    "reddot.africa"
    "sawadogo.eu"
    "sawadogo.xyz"
    "skylinewebservice.com"
    "skylinewebservice.de"
    "skylinewebservice.uk"
    "sytreasure.com"
    "tulipa369.com"
    "waterservice.biz"
    "wifiboss.link"
)

for domain in "${domains[@]}"; do

    echo "================================"
    echo "Testing: $domain"
    echo "================================"

    for protocol in http https; do

        url="${protocol}://${domain}/"

        echo
        echo "Request: $url"

        curl -sS -o /dev/null \
            -w 'HTTP Status: %{http_code}\nRedirect: %{redirect_url}\n' \
            "$url"

    done

done