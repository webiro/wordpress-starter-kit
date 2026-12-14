#!/usr/bin/env node
/**
 * Lightweight gettext POT generator for the two packages.
 *
 * This is intentionally conservative: it extracts the string arguments of the
 * standard WordPress translation functions that use the package text domain
 * and writes a valid POT file. It is a development helper, not a runtime
 * dependency. Review the diff after running it.
 *
 * Usage: node tooling/build/make-pot.mjs
 */
import { readFileSync, readdirSync, statSync, writeFileSync } from 'node:fs';
import { extname, join, relative } from 'node:path';
import { PLUGIN_DIR, ROOT, THEME_DIR } from './shared.mjs';

const PACKAGES = [
  {
    dir: THEME_DIR,
    domain: 'webiro-starter-kit',
    output: join(THEME_DIR, 'languages', 'webiro-starter-kit.pot'),
    project: 'Webiro Starter Kit',
  },
  {
    dir: PLUGIN_DIR,
    domain: 'webiro-core',
    output: join(PLUGIN_DIR, 'languages', 'webiro-core.pot'),
    project: 'Webiro Core',
  },
];

function escapeRegex(value) {
  return value.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}

function walk(dir, files = []) {
  for (const entry of readdirSync(dir)) {
    if (['node_modules', '.git', 'assets/src', 'languages'].includes(entry)) continue;
    const full = join(dir, entry);
    if (statSync(full).isDirectory()) walk(full, files);
    else if (extname(full) === '.php') files.push(full);
  }
  return files;
}

function unescape(value) {
  return value.replace(/\\'/g, "'").replace(/\\"/g, '"').replace(/\\\\/g, '\\');
}

function extract(content, domain) {
  const d = escapeRegex(domain);
  const entries = [];

  // __(), _e(), esc_html__(), esc_html_e(), esc_attr__(), esc_attr_e()
  const simple = new RegExp(
    `\\b(?:__|_e|esc_html__|esc_html_e|esc_attr__|esc_attr_e)\\(\\s*(['"])((?:\\\\.|(?!\\1)[\\s\\S])*?)\\1\\s*,\\s*(['"])${d}\\3`,
    'g'
  );
  for (const match of content.matchAll(simple)) {
    entries.push({ msgid: unescape(match[2]) });
  }

  // _x(), esc_html_x(), esc_attr_x()
  const contextual = new RegExp(
    `\\b(?:_x|esc_html_x|esc_attr_x)\\(\\s*(['"])((?:\\\\.|(?!\\1)[\\s\\S])*?)\\1\\s*,\\s*(['"])((?:\\\\.|(?!\\3)[\\s\\S])*?)\\3\\s*,\\s*(['"])${d}\\5`,
    'g'
  );
  for (const match of content.matchAll(contextual)) {
    entries.push({ msgid: unescape(match[2]), msgctxt: unescape(match[4]) });
  }

  // _n(), _nx()
  const plural = new RegExp(
    `\\b_nx?\\(\\s*(['"])((?:\\\\.|(?!\\1)[\\s\\S])*?)\\1\\s*,\\s*(['"])((?:\\\\.|(?!\\3)[\\s\\S])*?)\\3\\s*,\\s*[^,]+,\\s*(['"])${d}\\5`,
    'g'
  );
  for (const match of content.matchAll(plural)) {
    entries.push({ msgid: unescape(match[2]), msgidPlural: unescape(match[4]) });
  }

  return entries;
}

function poEscape(value) {
  return value.replace(/\\/g, '\\\\').replace(/"/g, '\\"').replace(/\n/g, '\\n');
}

for (const pkg of PACKAGES) {
  const files = walk(pkg.dir);
  const found = new Map();

  for (const file of files) {
    const content = readFileSync(file, 'utf8');
    const rel = relative(ROOT, file);
    for (const entry of extract(content, pkg.domain)) {
      const key = `${entry.msgctxt || ''}\u0000${entry.msgid}\u0000${entry.msgidPlural || ''}`;
      if (!found.has(key)) found.set(key, { ...entry, refs: new Set() });
      found.get(key).refs.add(rel);
    }
  }

  const now = new Date().toISOString().replace('T', ' ').slice(0, 16) + '+0000';
  const lines = [
    `# Copyright (C) ${new Date().getFullYear()} Webiro`,
    '# This file is distributed under the GNU GPL v2 or later.',
    'msgid ""',
    'msgstr ""',
    `"Project-Id-Version: ${pkg.project} 1.0.0\\n"`,
    '"Report-Msgid-Bugs-To: https://github.com/webiro/wordpress-starter-kit/issues\\n"',
    `"POT-Creation-Date: ${now}\\n"`,
    '"PO-Revision-Date: YEAR-MO-DA HO:MI+ZONE\\n"',
    '"Last-Translator: FULL NAME <EMAIL@ADDRESS>\\n"',
    '"Language-Team: LANGUAGE <LL@li.org>\\n"',
    `"Language: \\n"`,
    '"MIME-Version: 1.0\\n"',
    '"Content-Type: text/plain; charset=UTF-8\\n"',
    '"Content-Transfer-Encoding: 8bit\\n"',
    `"X-Domain: ${pkg.domain}\\n"`,
    '',
  ];

  const sorted = [...found.values()].sort((a, b) => a.msgid.localeCompare(b.msgid));
  for (const entry of sorted) {
    for (const ref of [...entry.refs].sort()) lines.push(`#: ${ref}`);
    if (entry.msgctxt) lines.push(`msgctxt "${poEscape(entry.msgctxt)}"`);
    lines.push(`msgid "${poEscape(entry.msgid)}"`);
    if (entry.msgidPlural) {
      lines.push(`msgid_plural "${poEscape(entry.msgidPlural)}"`);
      lines.push('msgstr[0] ""');
      lines.push('msgstr[1] ""');
    } else {
      lines.push('msgstr ""');
    }
    lines.push('');
  }

  writeFileSync(pkg.output, lines.join('\n'), 'utf8');
  console.log(`✓ ${relative(ROOT, pkg.output)} (${sorted.length} strings)`);
}
