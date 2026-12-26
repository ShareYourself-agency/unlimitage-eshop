#!/bin/sh
# Zabalí šablonu a plugin do ZIP souborů pro nahrání do WordPressu.
set -e
cd "$(dirname "$0")"
rm -rf dist && mkdir -p dist
zip -qr dist/unlimitage.zip unlimitage -x '*.DS_Store'
zip -qr dist/unlimitage-tools.zip unlimitage-tools -x '*.DS_Store'
cp NASAZENI.md dist/NASAZENI.md
ls -la dist | awk '{print $5, $9}'
