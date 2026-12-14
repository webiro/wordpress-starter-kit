#!/usr/bin/env node
/**
 * Builds production assets for the Webiro Starter Kit theme.
 *
 * Inputs (source, never shipped in the ZIP):
 *   theme/webiro-starter-kit/assets/src/css/tailwind.css   -> assets/css/app.css
 *   theme/webiro-starter-kit/assets/src/css/editor.css     -> assets/css/editor.css
 *   theme/webiro-starter-kit/assets/src/css/woocommerce.css -> assets/css/woocommerce.css
 *   theme/webiro-starter-kit/assets/src/css/ui-kit.css      -> assets/css/ui-kit.css
 *   theme/webiro-starter-kit/assets/src/js/app.js          -> assets/js/app.js
 *
 * assets/custom/app.css and assets/custom/app.js are NEVER touched by this script.
 */
import { execFileSync } from 'node:child_process';
import { existsSync } from 'node:fs';
import { join } from 'node:path';
import { build } from 'esbuild';
import { ROOT, THEME_DIR, ensureExists } from './shared.mjs';

const binary = process.platform === 'win32' ? 'tailwindcss.cmd' : 'tailwindcss';
const tailwind = join(ROOT, 'node_modules', '.bin', binary);

ensureExists([
  'theme/webiro-starter-kit/assets/src/css/tailwind.css',
  'theme/webiro-starter-kit/assets/src/css/editor.css',
  'theme/webiro-starter-kit/assets/src/css/woocommerce.css',
  'theme/webiro-starter-kit/assets/src/css/ui-kit.css',
  'theme/webiro-starter-kit/assets/src/js/app.js',
  'node_modules/.bin/tailwindcss',
]);

function runTailwind(input, output) {
  execFileSync(tailwind, ['--input', input, '--output', output, '--minify'], {
    cwd: THEME_DIR,
    stdio: 'inherit',
  });
}

runTailwind('assets/src/css/tailwind.css', 'assets/css/app.css');
runTailwind('assets/src/css/editor.css', 'assets/css/editor.css');

await build({
  entryPoints: [join(THEME_DIR, 'assets/src/js/app.js')],
  outfile: join(THEME_DIR, 'assets/js/app.js'),
  bundle: true,
  minify: true,
  format: 'iife',
  target: ['es2020'],
  legalComments: 'none',
  logLevel: 'info',
});

await build({
  entryPoints: [join(THEME_DIR, 'assets/src/css/woocommerce.css')],
  outfile: join(THEME_DIR, 'assets/css/woocommerce.css'),
  bundle: true,
  minify: true,
  loader: { '.css': 'css' },
  legalComments: 'none',
  logLevel: 'info',
});

await build({
  entryPoints: [join(THEME_DIR, 'assets/src/css/ui-kit.css')],
  outfile: join(THEME_DIR, 'assets/css/ui-kit.css'),
  bundle: true,
  minify: true,
  loader: { '.css': 'css' },
  legalComments: 'none',
  logLevel: 'info',
});

console.log('✓ Theme assets built (app.css, editor.css, woocommerce.css, ui-kit.css, app.js). Custom assets untouched.');
