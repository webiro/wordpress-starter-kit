#!/usr/bin/env node
/**
 * Repository integrity checks used locally and by the release workflow.
 * Fails (non-zero exit) when versions drift, required files are missing,
 * or forbidden remote-CDN references appear in production code.
 */
import { existsSync, readdirSync, readFileSync, statSync } from 'node:fs';
import { extname, join, relative } from 'node:path';
import {
  PLUGIN_DIR,
  PLUGIN_SLUG,
  ROOT,
  THEME_DIR,
  THEME_SLUG,
  ensureExists,
  readPluginVersion,
  readThemeVersion,
} from './shared.mjs';

const errors = [];
const warnings = [];

function fail(message) {
  errors.push(message);
}
function warn(message) {
  warnings.push(message);
}

// ---------------------------------------------------------------- versions
const theme = readThemeVersion();
const plugin = readPluginVersion();

if (!theme.headerVersion) fail('Theme style.css is missing a Version header.');
if (!theme.constantVersion) fail('Theme inc/version.php is missing WEBIRO_THEME_VERSION.');
if (theme.headerVersion !== theme.constantVersion) {
  fail(`Theme version mismatch: style.css=${theme.headerVersion}, constant=${theme.constantVersion}`);
}
if (!plugin.headerVersion) fail('Plugin main file is missing a Version header.');
if (!plugin.constantVersion) fail('Plugin main file is missing WEBIRO_CORE_VERSION.');
if (plugin.headerVersion !== plugin.constantVersion) {
  fail(`Plugin version mismatch: header=${plugin.headerVersion}, constant=${plugin.constantVersion}`);
}

const changelog = readFileSync(join(ROOT, 'CHANGELOG.md'), 'utf8');
if (theme.headerVersion && !changelog.includes(`[${theme.headerVersion}]`) && !changelog.includes(`## ${theme.headerVersion}`)) {
  fail(`CHANGELOG.md has no entry for theme version ${theme.headerVersion}.`);
}
if (plugin.headerVersion && !changelog.includes(plugin.headerVersion)) {
  fail(`CHANGELOG.md has no entry for plugin version ${plugin.headerVersion}.`);
}

// ------------------------------------------------------------ required files
ensureExists([
  'theme/webiro-starter-kit/style.css',
  'theme/webiro-starter-kit/functions.php',
  'theme/webiro-starter-kit/index.php',
  'theme/webiro-starter-kit/screenshot.png',
  'theme/webiro-starter-kit/readme.txt',
  'theme/webiro-starter-kit/assets/css/app.css',
  'theme/webiro-starter-kit/assets/css/editor.css',
  'theme/webiro-starter-kit/assets/js/app.js',
  'theme/webiro-starter-kit/assets/custom/app.css',
  'theme/webiro-starter-kit/assets/custom/app.js',
  'theme/webiro-starter-kit/inc/version.php',
  'theme/webiro-starter-kit/inc/components.php',
  'theme/webiro-starter-kit/inc/block-patterns.php',
  'theme/webiro-starter-kit/components/README.md',
  'theme/webiro-starter-kit/components/hero.php',
  'theme/webiro-starter-kit/patterns/hero-centered.php',
  'theme/webiro-starter-kit/template-parts/sections/hero.php',
  'theme/webiro-starter-kit/template-parts/pages/about.php',
  'theme/webiro-starter-kit/template-parts/pages/contact.php',
  'theme/webiro-starter-kit/templates/landing.php',
  'theme/webiro-starter-kit/templates/sectioned.php',
  'theme/webiro-starter-kit/templates/about.php',
  'theme/webiro-starter-kit/templates/contact.php',
  'theme/webiro-starter-kit/front-page.php',
  'theme/webiro-starter-kit/home.php',
  'theme/webiro-starter-kit/page-about-us.php',
  'theme/webiro-starter-kit/page-contact-us.php',
  'theme/webiro-starter-kit/inc/woocommerce/archive.php',
  'theme/webiro-starter-kit/inc/woocommerce/single-product.php',
  'theme/webiro-starter-kit/inc/woocommerce/cart-checkout.php',
  'theme/webiro-starter-kit/inc/woocommerce/my-account.php',
  'theme/webiro-starter-kit/assets/css/woocommerce.css',
  'theme/webiro-starter-kit/languages/webiro-starter-kit.pot',
  'plugin/webiro-core/webiro-core.php',
  'plugin/webiro-core/uninstall.php',
  'plugin/webiro-core/admin/assets/css/dashboard.css',
  'plugin/webiro-core/admin/assets/css/login.css',
  'plugin/webiro-core/admin/assets/js/dashboard.js',
  'plugin/webiro-core/admin/assets/js/login.js',
  'plugin/webiro-core/admin/assets/images/webiro-icon.svg',
  'plugin/webiro-core/languages/webiro-core.pot',
  'compose.yaml',
  '.env.example',
  'bin/docker-setup.sh',
  'bin/docker-reset.sh',
  'bin/docker-wp.sh',
  'bin/docker-seed.sh',
  'tooling/docker/seed-content.php',
  'scaffolds/client-child-theme/style.css',
  'scaffolds/client-child-theme/functions.php',
  '.github/workflows/release.yml',
]);

// ------------------------------------------------------- forbidden remote assets
const FORBIDDEN = [
  'fonts.googleapis.com',
  'fonts.gstatic.com',
  'cdn.jsdelivr.net',
  'cdnjs.cloudflare.com',
  'unpkg.com',
  'bootstrapcdn.com',
  'kit.fontawesome.com',
  'use.fontawesome.com',
  'cdn.tailwindcss.com',
];
const TEXT_EXT = new Set(['.php', '.css', '.js', '.mjs', '.json', '.html', '.svg']);

function walk(dir, files = []) {
  for (const entry of readdirSync(dir)) {
    if (entry === 'node_modules' || entry === '.git' || entry === 'dist') continue;
    const full = join(dir, entry);
    if (statSync(full).isDirectory()) walk(full, files);
    else files.push(full);
  }
  return files;
}

for (const base of [THEME_DIR, PLUGIN_DIR]) {
  for (const file of walk(base)) {
    if (!TEXT_EXT.has(extname(file))) continue;
    const rel = relative(ROOT, file);
    if (rel.includes('assets/src')) continue;
    const text = readFileSync(file, 'utf8');
    for (const needle of FORBIDDEN) {
      if (text.includes(needle)) fail(`Remote asset reference "${needle}" found in ${rel}`);
    }
  }
}

// --------------------------------------------------------------- sanity checks
const customCss = readFileSync(join(THEME_DIR, 'assets/custom/app.css'), 'utf8');
if (!customCss.includes('WEBIRO CUSTOM')) {
  warn('assets/custom/app.css no longer contains its preservation header.');
}

const pluginMain = readFileSync(join(PLUGIN_DIR, 'webiro-core.php'), 'utf8');
for (const constant of ['WEBIRO_CORE_VERSION', 'WEBIRO_CORE_FILE', 'WEBIRO_CORE_DIR', 'WEBIRO_CORE_URL']) {
  if (!pluginMain.includes(constant)) fail(`Plugin main file does not define ${constant}.`);
}

const themeFunctions = readFileSync(join(THEME_DIR, 'functions.php'), 'utf8');
if (!themeFunctions.includes('WEBIRO_THEME_VERSION')) fail('Theme functions.php does not load the central version constant.');
if (!existsSync(join(THEME_DIR, 'inc', 'version.php'))) fail('Missing theme inc/version.php.');

const style = readFileSync(join(THEME_DIR, 'style.css'), 'utf8');
for (const header of ['Theme Name:', 'Text Domain:', 'Requires at least:', 'Requires PHP:', 'License:']) {
  if (!style.includes(header)) fail(`style.css is missing header "${header}"`);
}

// ------------------------------------------------------------------- report
console.log(`Theme  ${THEME_SLUG}  v${theme.headerVersion ?? '?'}`);
console.log(`Plugin ${PLUGIN_SLUG}  v${plugin.headerVersion ?? '?'}`);

for (const message of warnings) console.warn(`⚠ ${message}`);
if (errors.length) {
  for (const message of errors) console.error(`✗ ${message}`);
  console.error(`\nValidation failed with ${errors.length} error(s).`);
  process.exit(1);
}
console.log('✓ Validation passed.');
