#!/bin/sh
# Builds shaderbit-dev.zip and shaderbit-dev-blocks.zip from the last commit, without the files marked export-ignore in .gitattributes.
cd "$(dirname "$0")/.." || exit 1
if [ -n "$(git status --porcelain)" ]; then
	echo 'Commit your changes first, the ZIP files are made from the last commit.'
	exit 1
fi
rm -f shaderbit-dev.zip shaderbit-dev-blocks.zip
git archive --format=zip --prefix=shaderbit-dev/ -o shaderbit-dev.zip HEAD || exit 1
# As a tree of its own, because the theme leaves out this folder.
git archive --format=zip --prefix=shaderbit-dev-blocks/ -o shaderbit-dev-blocks.zip HEAD:shaderbit-dev-blocks || exit 1
unzip -Z1 shaderbit-dev-blocks.zip | grep -q '/shaderbit-dev-blocks.php$' || { echo 'The plugin is missing in its ZIP.'; exit 1; }
for zip in shaderbit-dev.zip shaderbit-dev-blocks.zip; do
	if unzip -Z1 "$zip" | grep -E '/(demo|tests|node_modules)/|\.git|\.claude'; then
		echo "These files do not belong into $zip."
		exit 1
	fi
	for file in LICENSE.md licenses/GPL-2.0.txt THIRD-PARTY.md; do
		unzip -Z1 "$zip" | grep -qx "${zip%.zip}/$file" || { echo "$file is missing in $zip."; exit 1; }
	done
	ls -l "$zip"
done
