#!/usr/bin/env node
/**
 * Development watcher: rebuilds theme CSS/JS on change.
 * Plugin admin assets are small; rebuild them with `npm run build:plugin` when needed.
 */
import { spawn } from 'node:child_process';
import { join } from 'node:path';
import { context } from 'esbuild';
import { ROOT, THEME_DIR } from './shared.mjs';

const binary = process.platform === 'win32' ? 'tailwindcss.cmd' : 'tailwindcss';
const tailwind = join(ROOT, 'node_modules', '.bin', binary);

const tailwindProcess = spawn(tailwind, ['--input', 'assets/src/css/tailwind.css', '--output', 'assets/css/app.css', '--watch'], {
  cwd: THEME_DIR,
  stdio: 'inherit',
});

const editorProcess = spawn(tailwind, ['--input', 'assets/src/css/editor.css', '--output', 'assets/css/editor.css', '--watch'], {
  cwd: THEME_DIR,
  stdio: 'inherit',
});

const ctx = await context({
  entryPoints: [join(THEME_DIR, 'assets/src/js/app.js')],
  outfile: join(THEME_DIR, 'assets/js/app.js'),
  bundle: true,
  format: 'iife',
  target: ['es2020'],
  sourcemap: false,
  logLevel: 'info',
});
await ctx.watch();

function shutdown() {
  tailwindProcess.kill();
  editorProcess.kill();
  ctx.dispose().finally(() => process.exit(0));
}

process.on('SIGINT', shutdown);
process.on('SIGTERM', shutdown);
console.log('Watching theme sources… (Ctrl+C to stop)');
