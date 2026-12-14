#!/usr/bin/env node
/**
 * Creates the two installable WordPress ZIP packages:
 *
 *   dist/webiro-starter-kit.zip -> webiro-starter-kit/...
 *   dist/webiro-core.zip        -> webiro-core/...
 *
 * Sources, caches, OS files and development documentation are excluded.
 * File timestamps are normalized to the last commit time when available so
 * repeated builds produce byte-identical archives.
 */
import { execFileSync } from 'node:child_process';
import { cpSync, existsSync, mkdirSync, readdirSync, rmSync, statSync, utimesSync } from 'node:fs';
import { dirname, join, relative } from 'node:path';
import {
  DIST_DIR,
  PLUGIN_DIR,
  PLUGIN_SLUG,
  ROOT,
  THEME_DIR,
  THEME_SLUG,
  ensureExists,
  readPluginVersion,
  readThemeVersion,
} from './shared.mjs';

const STAGE = join(DIST_DIR, 'stage');

const EXCLUDED_SEGMENTS = new Set([
  'node_modules',
  '.git',
  '.github',
  '.DS_Store',
  'Thumbs.db',
  '.idea',
  '.vscode',
  'dist',
  '.cache',
]);

function shouldExclude(path) {
  const parts = path.split(/[\\/]/);
  if (parts.some((part) => EXCLUDED_SEGMENTS.has(part))) return true;
  if (path.endsWith('.map') || path.endsWith('.log') || path.endsWith('.zip')) return true;
  // Compiled sources are development-only.
  if (path.includes('assets/src/') || path.includes('assets\\src\\')) return true;
  // Theme dev docs are not needed inside the installable package.
  if (path.endsWith('.md') && !path.endsWith('README.md')) return true;
  return false;
}

function copyProduction(source, destination) {
  cpSync(source, destination, {
    recursive: true,
    filter: (src) => !shouldExclude(relative(ROOT, src)),
  });
}

function pruneEmptyDirs(dir) {
  for (const entry of readdirSync(dir)) {
    const full = join(dir, entry);
    if (statSync(full).isDirectory()) {
      pruneEmptyDirs(full);
      if (readdirSync(full).length === 0) {
        rmSync(full, { recursive: true, force: true });
      }
    }
  }
}

function normalizeTimestamps(dir, epochSeconds) {
  const time = new Date(epochSeconds * 1000);
  for (const entry of readdirSync(dir)) {
    const full = join(dir, entry);
    if (statSync(full).isDirectory()) normalizeTimestamps(full, epochSeconds);
    utimesSync(full, time, time);
  }
}

function zip(folderName, outputName) {
  const output = join(DIST_DIR, outputName);
  execFileSync('zip', ['-r', '-X', '-q', output, folderName], { cwd: STAGE, stdio: 'inherit' });

  const listing = execFileSync('unzip', ['-Z1', output], { encoding: 'utf8' }).trim().split('\n');
  if (!listing.length) throw new Error(`${outputName} is empty.`);
  if (listing.some((entry) => entry.startsWith('__MACOSX') || entry.includes('.DS_Store'))) {
    throw new Error(`${outputName} contains OS metadata.`);
  }
  if (listing.some((entry) => entry.includes('assets/src/') || entry.includes('admin/assets/src/'))) {
    throw new Error(`${outputName} contains development source assets.`);
  }
  if (!listing.every((entry) => entry === `${folderName}/` || entry.startsWith(`${folderName}/`))) {
    throw new Error(`${outputName} does not have a single top-level folder.`);
  }
  if (!listing.includes(`${folderName}/style.css`) && folderName === THEME_SLUG) {
    throw new Error('Theme ZIP does not contain style.css at its root.');
  }
  if (!listing.includes(`${folderName}/webiro-core.php`) && folderName === PLUGIN_SLUG) {
    throw new Error('Plugin ZIP does not contain webiro-core.php at its root.');
  }
  return output;
}

ensureExists([
  'theme/webiro-starter-kit/assets/css/app.css',
  'theme/webiro-starter-kit/assets/css/editor.css',
  'theme/webiro-starter-kit/assets/js/app.js',
  'plugin/webiro-core/admin/assets/css/dashboard.css',
  'plugin/webiro-core/admin/assets/css/login.css',
  'plugin/webiro-core/admin/assets/js/dashboard.js',
  'plugin/webiro-core/admin/assets/js/login.js',
]);

rmSync(DIST_DIR, { recursive: true, force: true });
mkdirSync(STAGE, { recursive: true });

copyProduction(THEME_DIR, join(STAGE, THEME_SLUG));
copyProduction(PLUGIN_DIR, join(STAGE, PLUGIN_SLUG));

let epoch = Math.floor(Date.now() / 1000);
try {
  epoch = Number(execFileSync('git', ['log', '-1', '--format=%ct'], { cwd: ROOT, encoding: 'utf8' }).trim());
} catch {
  // Not a git checkout; use current time.
}
if (!Number.isFinite(epoch) || epoch <= 0) epoch = Math.floor(Date.now() / 1000);
pruneEmptyDirs(STAGE);
normalizeTimestamps(STAGE, epoch);

const themeZip = zip(THEME_SLUG, `${THEME_SLUG}.zip`);
const pluginZip = zip(PLUGIN_SLUG, `${PLUGIN_SLUG}.zip`);

const theme = readThemeVersion();
const plugin = readPluginVersion();
console.log(`✓ ${relative(ROOT, themeZip)} (theme v${theme.headerVersion})`);
console.log(`✓ ${relative(ROOT, pluginZip)} (plugin v${plugin.headerVersion})`);
