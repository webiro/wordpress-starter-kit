import { existsSync, readFileSync } from 'node:fs';
import { dirname, join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const here = dirname(fileURLToPath(import.meta.url));

export const ROOT = resolve(here, '..', '..');
export const THEME_DIR = join(ROOT, 'theme', 'webiro-starter-kit');
export const PLUGIN_DIR = join(ROOT, 'plugin', 'webiro-core');
export const DIST_DIR = join(ROOT, 'dist');

/** Directory name used inside the release ZIPs (must match the slug). */
export const THEME_SLUG = 'webiro-starter-kit';
export const PLUGIN_SLUG = 'webiro-core';

export function readText(file) {
  return readFileSync(file, 'utf8');
}

export function readThemeVersion() {
  const style = readText(join(THEME_DIR, 'style.css'));
  const header = style.match(/^\s*\*?\s*Version:\s*([0-9]+\.[0-9]+\.[0-9]+(?:[-+][^\s]*)?)/m);
  const php = readText(join(THEME_DIR, 'inc', 'version.php'));
  const constant = php.match(/define\(\s*'WEBIRO_THEME_VERSION'\s*,\s*'([^']+)'\s*\)/);

  const headerVersion = header ? header[1] : null;
  const constantVersion = constant ? constant[1] : null;

  return { headerVersion, constantVersion };
}

export function readPluginVersion() {
  const main = readText(join(PLUGIN_DIR, 'webiro-core.php'));
  const header = main.match(/^\s*\*?\s*Version:\s*([0-9]+\.[0-9]+\.[0-9]+(?:[-+][^\s]*)?)/m);
  const constant = main.match(/define\(\s*'WEBIRO_CORE_VERSION'\s*,\s*'([^']+)'\s*\)/);

  const headerVersion = header ? header[1] : null;
  const constantVersion = constant ? constant[1] : null;

  return { headerVersion, constantVersion };
}

export function assert(condition, message) {
  if (!condition) {
    throw new Error(message);
  }
}

export function ensureExists(files) {
  const missing = files.filter((file) => !existsSync(join(ROOT, file)));
  if (missing.length) {
    throw new Error(`Missing required file(s):\n  - ${missing.join('\n  - ')}`);
  }
}
