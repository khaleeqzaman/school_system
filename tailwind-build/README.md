# Tailwind CSS Build

This folder contains the Tailwind CSS build configuration for the School Management System.

## Pre-built files (ready to use)

The compiled CSS files are already in `public/css/`:
- `tailwind.min.css` — minified production build (use this in production)
- `tailwind.css` — unminified development build (easier to debug)

## Rebuilding (when you add new Tailwind classes)

If you add new Tailwind classes to any PHP file, rebuild the CSS:

### Option 1: Using npm (recommended)
```bash
cd tailwind-build
npm install
npm run build
```

### Option 2: Watch mode (auto-rebuild on save)
```bash
cd tailwind-build
npm install
npm run watch
```

### Option 3: Using globally installed tailwindcss
```bash
cd tailwind-build
tailwindcss -c tailwind.config.js -i input.css -o ../public/css/tailwind.min.css --minify
```

## How it works

1. `tailwind.config.js` — tells Tailwind to scan `../modules/**/*.php` for class names
2. `input.css` — contains the three Tailwind directives (@base, @components, @utilities)
3. Tailwind scans all PHP files, extracts only used classes, outputs a purged CSS
4. The output `tailwind.min.css` (32KB) is referenced in `layout.php` and `login.php`

## Adding new classes

Simply add any Tailwind class in a PHP file and rebuild. The CSS file will only include
classes actually used in the codebase (tree-shaking / purging).

**Important:** Dynamic class names (built via PHP string concatenation) won't be detected.
Use full class names in PHP, e.g.:
  ✅  `'bg-red-500'`      (detected)
  ❌  `'bg-' . $color . '-500'`  (NOT detected — add to safelist)

To add classes to safelist, edit tailwind.config.js:
```js
module.exports = {
  content: ["../modules/**/*.php"],
  safelist: [
    'bg-red-500', 'bg-green-500', 'bg-blue-500', 'bg-yellow-500',
    // add any dynamically-built classes here
  ],
}
```
