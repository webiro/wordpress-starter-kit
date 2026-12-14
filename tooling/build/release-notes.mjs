#!/usr/bin/env node
/**
 * Generates the GitHub Release body (Markdown) for `gh release create --notes-file`.
 * Reads build metadata from the environment provided by GitHub Actions.
 */
import { execFileSync } from 'node:child_process';
import { readPluginVersion, readThemeVersion } from './shared.mjs';

const env = process.env;
const sha = env.GITHUB_SHA || '';
const shortSha = sha.slice(0, 7) || 'unknown';
const runNumber = env.GITHUB_RUN_NUMBER || '0';
const attempt = env.GITHUB_RUN_ATTEMPT || '1';
const repository = env.GITHUB_REPOSITORY || 'webiro/wordpress-starter-kit';
const server = env.GITHUB_SERVER_URL || 'https://github.com';
const theme = readThemeVersion();
const plugin = readPluginVersion();

let commitSubject = '';
let commitBody = '';
try {
  commitSubject = execFileSync('git', ['log', '-1', '--format=%s'], { encoding: 'utf8' }).trim();
  commitBody = execFileSync('git', ['log', '-1', '--format=%b'], { encoding: 'utf8' }).trim();
} catch {
  /* metadata only */
}

let changed = [];
try {
  changed = execFileSync('git', ['show', '--pretty=', '--name-only', 'HEAD'], { encoding: 'utf8' })
    .split('\n')
    .map((line) => line.trim())
    .filter(Boolean);
} catch {
  /* initial commit may not be available on shallow clones */
}

const group = (prefix) => changed.filter((file) => file.startsWith(prefix));
const themeFiles = group('theme/');
const pluginFiles = group('plugin/');
const otherFiles = changed.filter((file) => !file.startsWith('theme/') && !file.startsWith('plugin/'));

const list = (files) => (files.length ? files.slice(0, 25).map((file) => `- \`${file}\``).join('\n') : '_No files in this group._');

let tag = env.RELEASE_TAG || `build-${runNumber}-${shortSha}`;
if (!env.RELEASE_TAG && attempt !== '1') tag += `-r${attempt}`;
const download = (name) => `${server}/${repository}/releases/download/${tag}/${name}`;

const summary = [];
if (themeFiles.length) summary.push('Theme changes');
if (pluginFiles.length) summary.push('Core plugin changes');
if (!summary.length) summary.push('Repository/build maintenance');

console.log(`## Webiro Starter Kit — Build #${runNumber}${attempt !== '1' ? ` (attempt ${attempt})` : ''}

${commitSubject ? `**Commit:** ${commitSubject}` : '**Commit:** n/a'}

| Item | Value |
| --- | --- |
| Theme version | \`${theme.headerVersion}\` |
| Plugin version | \`${plugin.headerVersion}\` |
| Commit | \`${sha}\` |
| Build number | \`${runNumber}\` |
| Changes | ${summary.join(', ')} |

### Downloads

- [webiro-starter-kit.zip](${download('webiro-starter-kit.zip')}) — WordPress theme
- [webiro-core.zip](${download('webiro-core.zip')}) — WordPress core plugin

Both ZIP files are directly installable via **Plugins → Add New → Upload Plugin** and **Appearance → Themes → Add New → Upload Theme**.

### Changed files

<details><summary>Theme (${themeFiles.length})</summary>

${list(themeFiles)}
</details>

<details><summary>Core plugin (${pluginFiles.length})</summary>

${list(pluginFiles)}
</details>

<details><summary>Repository / tooling (${otherFiles.length})</summary>

${list(otherFiles)}
</details>

${commitBody ? `### Commit description\n\n${commitBody}\n` : ''}
---
_Package versions describe the software. The build tag describes this repository build; they are independent._`);
