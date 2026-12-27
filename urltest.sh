#!/usr/bin/env bash

domains=(
    "opendotsolutions.com"
    "opendotsolutions.de"
    "opendotsolutions.shop"
    "skylinewebservice.uk"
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