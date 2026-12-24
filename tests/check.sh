#!/bin/sh
# Usage: tests/check.sh <WordPress folder> <site URL> [debug.log]
# The site must be running with the demo content. Exit code 0 means everything passed.
dir=$(cd "$(dirname "$0")/.." && pwd)
log=${3:-$1/wp-content/debug.log}
fail=0

for f in $(find "$dir" -name '*.php' -not -path '*/node_modules/*'); do php -l "$f" >/dev/null || fail=1; done
php "$dir/tests/files.php" || fail=1

built() { find "$dir/assets" "$dir/shaderbit-dev-blocks" \( -name '*.css' -o -name '*.min.js' -o -name versions.php \) -exec cat {} + | cksum; }
if [ -d "$dir/node_modules" ]; then
	before=$(built)
	(cd "$dir" && npm run -s build >/dev/null 2>&1 && npm run -s lint 2>/dev/null) || { echo 'FAIL build or lint'; fail=1; }
	after=$(built)
	[ "$before" = "$after" ] || { echo 'FAIL a built file was older than its source, commit the build'; fail=1; }
fi

: > "$log"
wp --path="$1" --url="$2" eval-file "$dir/tests/site.php" || fail=1
wp --path="$1" --url="$2" --skip-plugins=easy-fields eval-file "$dir/tests/site.php" || fail=1
wp --path="$1" --url="$2" --skip-plugins eval-file "$dir/tests/theme-only.php" || fail=1
if [ -s "$log" ]; then echo 'FAIL debug.log is not empty:'; head -20 "$log"; fail=1; fi

[ $fail = 0 ] && echo 'All checks passed.'
exit $fail
