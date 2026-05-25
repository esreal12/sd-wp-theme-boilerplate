#!/bin/bash
# SD WordPress Theme Initializer
# Run once after cloning sd-wp-theme-boilerplate to personalize the theme.
set -euo pipefail

echo ""
echo "=== SD WordPress Theme Initializer ==="
echo ""

read -rp "Theme display name (e.g. Custom Homes): " INPUT_THEME_NAME
read -rp "Theme slug — kebab-case (e.g. custom-homes): " INPUT_THEME_SLUG
read -rp "Function prefix — snake_case (e.g. custom_homes): " INPUT_THEME_PREFIX
read -rp "Theme version [1.0.0]: " INPUT_VERSION
INPUT_VERSION="${INPUT_VERSION:-1.0.0}"

echo ""
echo "Replacing placeholders in all project files..."

# Target all source files, skip build output and dependencies.
find . -type f \( \
  -name "*.php" \
  -o -name "*.js" \
  -o -name "*.json" \
  -o -name "*.css" \
  -o -name "*.scss" \
  -o -name "*.md" \
  -o -name "*.sh" \
\) \
  ! -path "./node_modules/*" \
  ! -path "./assets/dist/*" \
  ! -path "./vendor/*" \
  ! -path "./.git/*" \
  -exec sed -i '' \
    -e "s/THEME_NAME/$INPUT_THEME_NAME/g" \
    -e "s/THEME_SLUG/$INPUT_THEME_SLUG/g" \
    -e "s/THEME_PREFIX_/${INPUT_THEME_PREFIX}_/g" \
    -e "s/THEME_TEXTDOMAIN/$INPUT_THEME_SLUG/g" \
    -e "s/THEME_VERSION/$INPUT_VERSION/g" \
  {} +

echo ""
echo "Done! Next steps:"
echo ""
echo "  1. npm install"
echo "  2. npm run dev"
echo "  3. Activate the theme in WordPress admin"
echo "  4. Fill in project-context/PROJECT-README.md"
echo "  5. Run /sd-wp-project-driver in Claude Code to start the pipeline"
echo ""
