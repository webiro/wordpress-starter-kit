#!/usr/bin/env node
/**
 * Builds production assets for the Webiro Core plugin.
 *
 * Inputs (source, never shipped in the ZIP):
 *   plugin/webiro-core/admin/assets/src/css/*.css -> admin/assets/css/*.css
 *   plugin/webiro-core/admin/assets/src/js/*.js   -> admin/assets/js/*.js
 */
import { join } from 'node:path';
import { build } from 'esbuild';
import { PLUGIN_DIR, ensureExists } from './shared.mjs';

const entries = [
  ['admin/assets/src/css/dashboard.css', 'admin/assets/css/dashboard.css'],
  ['admin/assets/src/css/login.css', 'admin/assets/css/login.css'],
  ['admin/assets/src/js/dashboard.js', 'admin/assets/js/dashboard.js'],
  ['admin/assets/src/js/login.js', 'admin/assets/js/login.js'],
];

ensureExists(entries.map(([input]) => `plugin/webiro-core/${input}`));

for (const [input, output] of entries) {
  await build({
    entryPoints: [join(PLUGIN_DIR, input)],
    outfile: join(PLUGIN_DIR, output),
    bundle: true,
    minify: true,
    target: ['es2020'],
    legalComments: 'none',
    logLevel: 'info',
  });
}

console.log('✓ Plugin assets built.');
