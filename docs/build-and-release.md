# Build and Release

## Local build

```bash
npm ci            # or npm install on a fresh clone
npm run build
npm run validate
npm run package
```

`npm run build` compiles both packages. `npm run package` stages only production files and writes:

- `dist/webiro-starter-kit.zip`
- `dist/webiro-core.zip`

Both archives have exactly one top-level folder matching the WordPress slug and contain no `assets/src`, development docs (except package `README.md`), maps, logs, OS metadata or nested ZIPs.

## Validation rules

`tooling/build/validate.mjs` exits non-zero when:

- theme `style.css` version ≠ `WEBIRO_THEME_VERSION`;
- plugin header version ≠ `WEBIRO_CORE_VERSION`;
- a required file is missing (templates, built assets, POT files, screenshot, uninstall, workflow);
- `CHANGELOG.md` lacks the current package versions;
- production PHP/CSS/JS/JSON/SVG references a forbidden remote CDN.

It also checks plugin constants, theme version loading, required `style.css` headers and the custom CSS preservation marker.

## Deterministic packaging

`tooling/build/package.mjs`:

1. Copies theme and plugin production trees into `dist/stage/<slug>/`.
2. Excludes `node_modules`, `.git`, `.github`, `dist`, `assets/src`, `.md` files except `README.md`, maps, logs and OS files.
3. Normalizes every file timestamp to the last git commit time (or now outside git).
4. Zips with `zip -r -X -q` to avoid extra attributes.
5. Verifies with `unzip -Z1` that every entry sits under one top-level folder and that required root files exist.

## GitHub Actions

`.github/workflows/release.yml` triggers on:

- every push to `main`;
- manual `workflow_dispatch`.

It has `contents: write` permission and a concurrency group (`release-main`, cancel-in-progress false). Steps:

1. Checkout with full history (`fetch-depth: 0`) so release notes can list changed files.
2. Set up Node 22 with npm cache.
3. `npm ci` (falls back to `npm install` if no lockfile).
4. `npm run build`, `npm run validate`, `npm run package`.
5. Compute short SHA and tag `build-<run_number>-<short_sha>`; on reruns append `-r<run_attempt>`.
6. Generate release notes with `node tooling/build/release-notes.mjs` and `GITHUB_*` / `RELEASE_TAG` environment variables.
7. `gh release create "$TAG" dist/webiro-starter-kit.zip dist/webiro-core.zip --title ... --notes-file ...`.

No manual approval is required. Both ZIPs are uploaded for every release, regardless of which package changed.

## Versioning

Theme and plugin use SemVer independently. A release tag is a build identifier, not a package version.

To bump a package:

1. Update version in both required locations (see [AGENTS.md](../AGENTS.md)).
2. Update the package `readme.txt` `Stable tag` and changelog.
3. Add a `CHANGELOG.md` section.
4. Rebuild POT if strings changed.
5. Build, validate, package, commit, push.

## Troubleshooting the workflow

| Symptom | Check |
| --- | --- |
| `npm ci` fails | `package-lock.json` must be committed and in sync with `package.json`. |
| Validation fails on versions | Header/constant mismatch or missing changelog entry. |
| Release creation fails with 403 | Workflow `permissions: contents: write` and repository Actions settings. |
| ZIP check fails | A stray file at stage root or wrong slug folder name. |
| Release notes empty changed files | Shallow checkout; ensure `fetch-depth: 0`. |

## Manual release (fallback)

If Actions is unavailable:

```bash
npm ci
npm run build && npm run validate && npm run package
GITHUB_SHA="$(git rev-parse HEAD)" \
GITHUB_RUN_NUMBER="manual-$(date +%s)" \
RELEASE_TAG="build-manual-$(git rev-parse --short HEAD)" \
npm run release:notes > /tmp/notes.md
gh release create "$RELEASE_TAG" dist/*.zip --title "Webiro Starter Kit — $RELEASE_TAG" --notes-file /tmp/notes.md
```
