# Akmon

This is for agents working on the theme. People start with `README.md`.

<!-- akmon-only -->
## Akmon as a template

Akmon is the starter theme from Twenty Bellows, and it's a template repository: someone makes a repository from it, runs `npm run init-project`, and the copy becomes their theme. `init-project.js` deletes this section from the copy, along with anything else between `akmon-only` markers.

- Don't run `init-project` in this repository. It turns it into a different theme and deletes itself.
- Everything outside these markers is renamed word for word: `Akmon` becomes the new name, `akmon` the new slug, and `akmon_` the new category prefix. Write it so it still reads right that way, and keep anything about Akmon itself in here.
- When you add something that carries Akmon's name in a new way, check that it still renames cleanly. Run the script on a scratch copy (`node init-project.js --name "Forge" --slug forge`) and read what it lists as still mentioning Akmon at the end.
- `.github/template/screenshot.png` replaces `screenshot.png` in the copy. `.github/images/` only illustrates this repository's README and is deleted.
<!-- /akmon-only -->

## What this theme is

Akmon is a WordPress block theme: a starting point for a site, with ready-made sections and pages meant to be edited and reused. The copy is placeholder text and every image is `assets/images/placeholder.png`, both waiting for a real site's content.

It needs WordPress 7.1 or later, and 7.2 for the icons in its feature cards: an icon can only be filled into a slot from 7.2.

The repository root is the theme. WordPress sees it as `akmon`, which is its folder, its text domain and the start of every pattern name (`akmon/hero`).

## Working on it

```bash
npm install
npm run server:start
```

That runs WordPress at http://localhost:8460 (user `admin`, password `password`) with the theme active and three plugins:

- **Pattern Builder** writes the theme's patterns, templates and parts, and gives you tools for it (see below).
- **Synced Patterns for Themes** is what a live site runs to render the synced patterns. It stays idle while Pattern Builder is active, because Pattern Builder already does the same job.
- **MCP Adapter** serves Pattern Builder's tools over MCP.

Run WP-CLI with `npm run wp-env run cli wp <command>`.

`npm run build` compiles `src/` and `scss/` into `build/`. `build/` is committed, so rebuild and commit it with any change to those. `npm run package` writes `release/akmon.zip`, leaving out whatever `.distignore` lists, which includes this file.

To release, set the same version in `style.css`, `package.json` and `package-lock.json`, merge it, and push a tag like `v1.0.1`. `.github/workflows/release.yml` builds the zip and attaches it to the release, and stops if the tag and the versions disagree.

## How it's put together

**Elements** are the small pieces that repeat: feature card, price tier, team member, testimonial, stat, FAQ item and section heading. Each is a synced pattern (`Synced: yes`) in the `akmon_elements` category. The parts meant to change are slots: blocks with a `metadata.name` and a `core/pattern-overrides` binding on `__default`.

**Sections** are the bands of a page: hero, logo strip, features, media and text, stats, testimonials, team, pricing, FAQ, call to action, contact, latest posts and page header. A section places its elements and fills their slots:

```html
<!-- wp:pattern {"slug":"akmon/feature-card","content":{"title":{"content":"Sections"}}} /-->
```

`content` is keyed by slot name, then by attribute. A key that names no slot does nothing and reports nothing, so copy slot names from the element rather than retyping them.

**Pages** (`page-home`, `page-about`, `page-pricing`, `page-contact`) are page patterns in `akmon_pages` (`Block Types: core/post-content`, `Post Types: page`), made of section references. WordPress offers them when someone starts a new page.

Build in that order: an element before the section that uses it, a section before the page.

The rest:

- `patterns/kitchen-sink.php` shows the core blocks with every color, size and spacing preset. It's the quickest way to see what a change to `theme.json` or a variation does.
- `parts/header.html` and `parts/footer.html` hold their markup directly. `templates/index.html` and `templates/single-post.html` place them, with the header in a sticky wrapper.
- The style variations come in two halves that mix: `styles/colors/*.json` and `styles/typography/*.json`, each Bright, Earthy and Serious. The typography ones use the fonts in `assets/fonts/`.
- `styles/columns-invert-stack.json` and `styles/video-rounded-corners.json` are block style variations.
- `inc/pattern-categories.php` registers the theme's two categories. Pattern Builder generates it, and only keeps adding to it while it's exactly what it would generate. Don't edit it by hand: add a category with `newCategories` on `create-pattern` or `update-pattern`.
- `scss/theme.scss` holds the reduced-motion guard and the footer's margin reset, and nothing else so far.

## The design system

It's all in `theme.json`. Use what's there: a slug the theme doesn't define renders as no styling at all, with no error.

- **Colors** are named for their job, never a hue: `base`, `surface`, `surface-muted`, `contrast`, `text-muted`, `primary`, `primary-hover`, `accent`, `hairline`. `base` is the page and `contrast` is the text on it. Never put a hex value in a pattern or template.
- **Font sizes** are exactly five, `x-small` to `x-large`. Headings take their size from `styles.elements`, not from a font size, and text that isn't a heading never borrows a heading's size.
- **Font families** are `heading` and `body`, which the typography variations change. A pattern sets neither unless the design needs one.
- **Spacing** runs from `20` to `80`, and `40` to `60` carry most of the rhythm. In attribute JSON it's `var:preset|spacing|50`; in CSS, `var(--wp--preset--spacing--50)`.
- **Width comes from the layout.** Content sits at Regular (42rem, a child with no `align`) or Wide (64rem, `align: wide`). A section is a Wide or Regular group padded top and bottom only. `align: full` is only for a band whose background has to reach the window's edges, and its content is still Regular or Wide. No group pads its own sides to place content: the root padding is the only gutter.
- **Breakpoints** for variations are `settings.viewport`: mobile 480px, tablet 782px.

A look goes in the first of these that can hold it, in this order:

- `theme.json`, for what every heading, link and button looks like.
- The block's own settings, using the tokens. A different value at a narrower width goes in the block's `style["@tablet"]` or `style["@mobile"]`.
- A block style variation in `styles/{slug}.json`, when the look needs a name.
- That variation's `css`, for pseudo-elements, transforms and hover states on its own block.
- The SCSS, last, for what none of those can hold (`@keyframes`, a media query at another width), scoped to the variation's `is-style-*` class.

Never invent a `className` and style it from the stylesheet. Nobody editing the page can see or apply that look.

## Pattern Builder

Pattern Builder is how patterns, templates and parts are written here. The files in `patterns/`, `templates/` and `parts/` are the source of truth: nothing is mirrored into the database, and a save in the Site Editor writes back to those files on a local site.

**Its tools.** With the site running, the `pattern-builder` server in `.mcp.json` gives you Pattern Builder's abilities as tools: `pattern-builder-get-design-system`, `pattern-builder-list-patterns`, `pattern-builder-create-pattern`, `pattern-builder-update-pattern`, `pattern-builder-render-pattern` and the rest. It runs as the `admin` user through wp-env, so it needs no password. If the tools aren't there, start the site and reconnect. Use them rather than any other plugin's pattern tools: only these check what you write and hand back the hash an update needs.

**Its guide.** Pattern Builder's `pattern-author` guide is the authority on writing a pattern, and it's longer and more exact than this file. Before you write or change one, call `pattern-builder-get-authoring-guide` with `{"skill": "pattern-author"}` and run the `install` commands it answers with. They put the guide in `.claude/skills/pattern-author/`, which git ignores. If a copy is already there, compare its checksum with the one the site lists first. `design-reproduction` is the guide for rebuilding a design that already exists, such as a live site or a screenshot.

What matters most:

- **Generate block markup, don't type it.** Hand-written markup can render perfectly on the front end and still show "unexpected or invalid content" in the editor. The guide shows how to build it with the block library and validate it against the WordPress the site runs (`pattern-builder-get-validator`).
- **Look before you write.** `list-patterns` first, since what you're asked for is often close to a pattern that exists, and `list-pattern-usage` before changing one that pages use.
- **Read the warnings on every write.** Writes are refused outright for attribute JSON that doesn't parse, a block the site lacks, a `core/pattern` reference to nothing, and a `content` key that names no slot. The `warnings` cover what's valid but wrong: a `composition_` warning usually means a card or a band that won't lay out the way it looks.
- **Updates take `expectedHash`.** One fails if the pattern changed since you read it. Read it again rather than forcing it.
- **A pattern carries almost no PHP.** Localized text, `home_url()` for a link to one of the site's pages, and `get_theme_file_uri()` inside `esc_url()` for one of the theme's files. Never a site's address or a database ID.
- **See it.** `render-pattern` returns a `page` URL that shows the pattern inside the theme's template.
- **Files written by hand skip every check above**, so match slot names yourself and validate before you commit.

## Photos

When a pattern needs a photograph, use the `pexels` skill in `.claude/skills/pexels/`. Claude Code finds it on its own; any other agent can read its `SKILL.md`. It searches Pexels, lets you look at the candidates, and saves the chosen photo into `assets/images/` as a WebP sized for where it goes, with its credit in `assets/images/credits.json`.

It needs a Pexels API key as `PEXELS_API_KEY` in `.env`, which git ignores and the release zip leaves out. `.env.example` shows the line. Never print `.env` or the key, and never commit either. If the key isn't set, ask the person to add one: it's free at https://www.pexels.com/api/.

The placeholders are there on purpose, so swap one for a photo only when you're asked to.

## On a live site

A live site runs Synced Patterns for Themes, not Pattern Builder. Without one of them, every element on the site shows its own placeholder copy instead of what the section gave it. To see the theme the way a live site does, turn Pattern Builder off locally and back on when you're done:

```bash
npm run wp-env run cli wp plugin deactivate pattern-builder
npm run wp-env run cli wp plugin activate pattern-builder
```
