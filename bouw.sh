#!/bin/sh
# Maakt dist/zakelijk-bellen.zip en versie.json uit de map thema/
set -e
cd "$(dirname "$0")"
V=$(sed -n 's/^Version: *//p' thema/style.css)
rm -rf /tmp/zb && mkdir -p /tmp/zb && cp -r thema /tmp/zb/zakelijk-bellen
rm -f dist/zakelijk-bellen.zip && (cd /tmp/zb && zip -qr -9 -X "$OLDPWD/dist/zakelijk-bellen.zip" zakelijk-bellen)
printf '{"version":"%s","package":"https://raw.githubusercontent.com/aabcommunity-lgtm/zakelijk-bellen-thema/main/dist/zakelijk-bellen.zip"}\n' "$V" > versie.json
echo "versie $V"
