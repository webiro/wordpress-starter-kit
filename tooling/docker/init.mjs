#!/usr/bin/env node
/**
 * Creates a local `.env` for the Docker test environment.
 *
 * - Copies `.env.example` when `.env` does not exist.
 * - Fills blank password fields with random local-only values.
 * - Never overwrites an existing `.env` (safe to run repeatedly).
 */
import { randomBytes } from 'node:crypto';
import { chmodSync, existsSync, readFileSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';
import { ROOT } from '../build/shared.mjs';

const envPath = join(ROOT, '.env');
const examplePath = join(ROOT, '.env.example');

if (!existsSync(examplePath)) {
  console.error('Missing .env.example');
  process.exit(1);
}

if (existsSync(envPath)) {
  console.log('✓ .env already exists (left unchanged).');
  process.exit(0);
}

const generated = new Set();
let content = readFileSync(examplePath, 'utf8');

content = content
  .split('\n')
  .map((line) => {
    const match = /^([A-Z0-9_]+)=(.*)$/.exec(line);
    if (!match) return line;
    const [, key, value] = match;
    if (!key.endsWith('PASSWORD') || value.trim() !== '') return line;
    generated.add(key);
    return `${key}=${randomBytes(16).toString('hex')}`;
  })
  .join('\n');

writeFileSync(envPath, content, { mode: 0o600 });
try {
  chmodSync(envPath, 0o600);
} catch {
  // Non-POSIX filesystem; mode is best effort.
}

console.log('✓ Created .env with random local passwords.');
if (generated.size) {
  console.log(`  Generated: ${[...generated].join(', ')}`);
}
console.log('  Edit .env to change the admin username, port or site title.');
