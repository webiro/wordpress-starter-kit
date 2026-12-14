# UI/UX Pro Max skill

How the official [UI UX Pro Max](https://github.com/nextlevelbuilder/ui-ux-pro-max-skill)
agent skill is installed in this repository, how agents must use it, and how to
keep it updated. It complements — never replaces — the project-owned
[Anti-AI-Slop standard](anti-ai-slop.md) and the token system in
[design-system.md](design-system.md).

## Upstream project

- Repository: https://github.com/nextlevelbuilder/ui-ux-pro-max-skill
- License: MIT (copy preserved at `.agents/skills/ui-ux-pro-max/LICENSE`,
  © Next Level Builder)
- Installed version: **2.15.0** (npm package `ui-ux-pro-max-cli`), installed
  2026-12-15

## Repository location

```text
.agents/skills/ui-ux-pro-max/
├── SKILL.md        # upstream skill definition (unmodified)
├── LICENSE         # upstream MIT license
├── scripts/        # search.py design-system generator (Python 3, stdlib only)
└── data/           # styles, palettes, typography, UX guidelines, stacks (CSVs)
```

The skill is committed to the repository (MIT permits redistribution) so the
project is self-contained for every agent platform — never rely on a global
install. The upstream `universal` installer also offers companion skills
(`design`, `brand`, `banner-design`, `ui-styling`, `slides`, `design-system`);
only `ui-ux-pro-max` is kept here, per project policy, and its own files are
untouched.

## Installation

Official method (upstream README, "Using CLI (Recommended)"):

```bash
# One-off, no global install:
npx ui-ux-pro-max-cli init --ai universal
# …installs to .agents/skills/ui-ux-pro-max (Universal / Agent Standard)

# Or globally once, then per project:
npm install -g ui-ux-pro-max-cli
uipro init --ai universal
```

`.agents/skills/` is the agent-agnostic location: OpenCode, Codex and
Antigravity read it directly; other agents can be pointed at the same folder.
Prerequisite: Python 3 for `scripts/search.py` (standard library only, no
network). If Python is missing, ask the user to install it — agents must not
install system software themselves.

## How agents use it (mandatory for UI/UX work)

1. Read `.agents/skills/anti-ai-slop/SKILL.md` and
   `.agents/skills/ui-ux-pro-max/SKILL.md`.
2. Identify the stack — this project is **WordPress + PHP templates +
   Tailwind CSS v4 + vanilla JS**, so use `--stack html-tailwind` guidance and
   translate recommendations into PHP/Tailwind. Do not apply React/Next.js
   implementation patterns.
3. Inspect the existing token system first (`docs/design-system.md`,
   `assets/css/branding.css`, Webiro Core branding settings) and extend it.
4. Search before inventing:

   ```bash
   python3 .agents/skills/ui-ux-pro-max/scripts/search.py "ecommerce product listing" --domain ux
   python3 .agents/skills/ui-ux-pro-max/scripts/search.py "responsive layout" --stack html-tailwind
   python3 .agents/skills/ui-ux-pro-max/scripts/search.py "corporate service website" --design-system -p "Project"
   ```

5. For substantial new surfaces, generate a design system with
   `--design-system`, then **map its output onto the existing `--wb-*` tokens**
   (semantic roles: primary/surface/text/muted/border/accent) — never create a
   parallel token system. Persist with `--persist` only when a project-wide
   master document is genuinely needed.
6. Implement, then review against the checklist in
   [anti-ai-slop.md](anti-ai-slop.md) (both skills together).

The downloadable catalogs in `data/` are searchable local data — styles,
palettes, font pairings, UX guidelines, icons, charts and stack rules. Search
results are guidance, not code generation mandates: filter them through the
Anti-AI-Slop standard and this project's constraints (no CDNs, local fonts,
RTL/Persian-first, WordPress admin conventions).

## Project-specific considerations

- **Stack:** `--stack html-tailwind` matches Tailwind v4 usage here. Laravel /
  React / Vue rows must never be copied into PHP templates.
- **RTL:** newer upstream builds add RTL flags to searches; the installed
  2.15.0 build does not — apply the RTL rules in
  [anti-ai-slop.md](anti-ai-slop.md) manually.
- **Fonts:** upstream typography data references Google Fonts; this project
  bundles Vazirmatn/Inter locally and loads nothing externally. Use pairings
  as *direction*, then set local stacks in branding settings.
- **Admin UI:** WordPress admin conventions (Settings API forms, notices,
  table patterns) outrank generic web patterns on plugin screens.

## Updating the skill

1. Check the upstream repository README/releases for a newer
   `ui-ux-pro-max-cli` version.
2. Re-run the installer for the universal target (update the CLI first):

   ```bash
   npx -y ui-ux-pro-max-cli@latest init --ai universal --force
   ```

   This refreshes `.agents/skills/ui-ux-pro-max/` from the official templates.
   Re-apply the project policy afterwards: keep only `ui-ux-pro-max`, restore
   the upstream `LICENSE` file if the installer omits it.
3. Verify `SKILL.md`, `scripts/search.py` and `data/` are present and run a
   sample search (above) to confirm the scripts work.
4. Do **not** overwrite `.agents/skills/anti-ai-slop/` — the two skills have
   different responsibilities and must coexist.
5. Update the installed-version note in this document and commit with a
   Conventional Commit, e.g. `chore(skills): update ui-ux-pro-max to x.y.z`.

## Packaging

Skills are development-time resources. `.agents/` lives at the repository root
and is **not** copied into `dist/webiro-starter-kit.zip` or
`dist/webiro-core.zip` (packaging stages only the theme/plugin package
directories). Updating skills therefore never changes production ZIP contents
or released package versions.
