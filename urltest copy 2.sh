#!/usr/bin/env bash

script_dir="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
source_file="$script_dir/source.php"

if ! domain_list="$(awk '
    /^\$domains[[:space:]]*=[[:space:]]*\[/ { in_domains = 1; found = 1; next }
    in_domains && /^[[:space:]]*\];/ { closed = 1; exit }
    in_domains {
        start = index($0, "\047")
        if (start == 0) next
        value = substr($0, start + 1)
        end = index(value, "\047")
        if (end > 0) print substr(value, 1, end - 1)
    }
    END {
        if (!found || !closed) exit 2
    }
' "$source_file")"; then
    printf 'Error: could not read the $domains array from %s\n' "$source_file" >&2
    exit 1
fi

if [[ -z "$domain_list" ]]; then
    printf 'Error: no domains found in %s\n' "$source_file" >&2
    exit 1
fi

mapfile -t domains <<< "$domain_list"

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