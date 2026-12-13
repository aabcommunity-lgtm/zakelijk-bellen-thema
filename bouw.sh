#!/bin/sh
# Maakt dist/weerladen.zip en versie.json uit de map thema/
set -e
cd "$(dirname "$0")"
V=$(sed -n 's/^Version: *//p' thema/style.css)
rm -rf /tmp/wlb && mkdir -p /tmp/wlb && cp -r thema /tmp/wlb/weerladen
rm -f dist/weerladen.zip && (cd /tmp/wlb && zip -qr -9 -X "$OLDPWD/dist/weerladen.zip" weerladen)
printf '{"version":"%s","package":"https://raw.githubusercontent.com/aabcommunity-lgtm/zakelijk-bellen-thema/weerladen/dist/weerladen.zip"}\n' "$V" > versie.json
echo "versie $V"
