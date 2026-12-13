#!/bin/sh
# Zkopíruje šablonu a plugin do lokálního WordPressu pro vývoj.
D=/home/claude/wpdev/wp/wp-content
rm -rf "$D/themes/unlimitage" && cp -r "$(dirname "$0")/unlimitage" "$D/themes/unlimitage"
[ -d "$(dirname "$0")/unlimitage-tools" ] && { rm -rf "$D/plugins/unlimitage-tools"; cp -r "$(dirname "$0")/unlimitage-tools" "$D/plugins/unlimitage-tools"; }
echo synced
