# Akmon

![The Akmon home page on a desktop screen and a phone, with a large headline beside a photo of an anvil](.github/images/akmon.png)

Akmon is a WordPress block theme from [Twenty Bellows](https://twentybellows.com). It's a starting point for new sites, and it works without any plugins. If you want to use the synced patterns that come with it, you'll need [Synced Patterns for Themes](https://wordpress.org/plugins/synced-patterns-for-themes/), which is free.

The name is Greek for anvil. In the Iliad, Hephaestus gets his twenty bellows blowing, then sets the great anvil on its block and starts to work.

## Quickstart

Here's how to make a new theme from Akmon and have Claude Code build a site with it. You'll need Node 22.13 or later, Docker, and [Claude Code](https://claude.com/claude-code).

Make a repository of your own from Akmon. On GitHub, choose **Use this template**, then **Create a new repository**, and clone it. The GitHub CLI does both at once:

```bash
gh repo create skate-o-rama --template Twenty-Bellows/akmon-theme --private --clone
cd skate-o-rama
```

Give the theme its name. `init-project` asks for the name, the slug and the author, and renames everything to match. For the prompt below, call it Skate O Rama. Then commit what it changed, so the agent's work starts from a clean copy:

```bash
npm run init-project
git add -A
git commit -m "Start Skate O Rama from Akmon"
```

The agent finds photos on Pexels, so it needs a Pexels API key. You can get one free at [pexels.com/api](https://www.pexels.com/api/). Copy `.env.example` to `.env` and put your key after `PEXELS_API_KEY=`. Git ignores `.env`, so the key stays on your machine.

```bash
cp .env.example .env
```

Install what the theme needs and start WordPress:

```bash
npm install
npm run server:start
```

The site is at http://localhost:8460, and you can sign in with `admin` and `password`.

With the site running, start Claude Code in the theme's folder:

```bash
claude
```

It'll ask whether to use the `pattern-builder` server in `.mcp.json`. That's how it reaches Pattern Builder, so you'll want to allow it. Then ask it to install Pattern Builder's skills:

```text
Install Pattern Builder's skills.
```

That saves Pattern Builder's `pattern-author` and `design-reproduction` guides in `.claude/skills/`, where Claude Code picks them up. Git ignores them, because they come from the site and match the Pattern Builder you're running. The Pexels skill comes with the theme.

Now tell it what to build. Here's a prompt to start from:

```text
Turn this theme into the site for Skate O Rama, a family roller skating rink with open skate sessions, birthday parties, lessons and theme nights. Make up the details.

Give it a 1980s look, with neon colors and a glow on the cards. Use photos from Pexels.

Create the site's pages with each page pattern's blocks in the page itself, so the rink's staff can edit them there. All of the pages share one page template.

This is a new local site, so replace its sample content. Work on a branch, and leave your changes uncommitted.

Before you change anything, show me your plan and what you need me to decide.
```

The last line has it show you its plan and its questions before it changes anything. There's more on each part of this under [Starting your own theme from Akmon](#starting-your-own-theme-from-akmon) and [Working on the theme](#working-on-the-theme).

## What's in it

- **Sections:** hero, logo strip, features, media and text, stats, testimonials, team, pricing, FAQ, call to action, contact, latest posts and a page header.
- **Pages:** home, about, pricing and contact, each made from those sections.
- **Elements:** the repeated parts, like a feature card or a team member. They're synced patterns, so you change the design once and every place that uses it follows.
- **Styles:** Bright, Earthy and Serious, as separate color and typography variations.

You'll find the sections, pages and elements in the Site Editor, under Patterns.

![The Patterns screen in the Site Editor, with a preview of every pattern that comes with Akmon](.github/images/patterns.png)

When you're building a page, they're in the block inserter too.

![The WordPress editor with Akmon's sections listed beside the page](.github/images/editor.png)

The text is lorem ipsum and the images are a single placeholder, ready for you to swap out.

![The home, about, pricing and contact pages as they come with the theme](.github/images/pages.png)

Each style has its own colors and fonts, and you can mix the colors of one with the fonts of another.

![The same home page in the Bright, Earthy and Serious styles](.github/images/styles.png)

## Installing it

Download `akmon.zip` from the [latest release](https://github.com/Twenty-Bellows/akmon-theme/releases/latest) and upload it in WordPress under Appearance > Themes. To update a site, upload the newer zip and WordPress offers to replace the version that's there.

## What a site needs

Akmon needs WordPress 7.1 or later, and it's at its best on 7.2. On 7.1 every feature card shows the same icon, and the editor shows an error where the icon goes. The rest of the card works, and the right icons appear once the site is on 7.2.

To use the synced patterns that come with Akmon, install [Synced Patterns for Themes](https://wordpress.org/plugins/synced-patterns-for-themes/) and keep it active. It's our free plugin that lets the sections put their own words and images into the shared elements. The features, pricing, testimonials, team, FAQ, contact, stats and latest posts sections use them, and so do the ready-made pages. Without the plugin, every feature card, price tier and team member shows the same placeholder text. The hero, logo strip, media and text, call to action and page header don't need it.

[Pattern Builder](https://wordpress.org/plugins/pattern-builder/) is for developing the theme, so keep it on your development site and off the live one. It does the same job as Synced Patterns for Themes, which stays idle while Pattern Builder is active.

## Working on the theme

You'll need Node 22.13 or later and Docker.

```bash
npm install
npm run server:start
```

That runs WordPress at http://localhost:8460 with Akmon active, along with Pattern Builder, Synced Patterns for Themes, and MCP Adapter, which lets an agent use Pattern Builder's tools. The repository is called `akmon-theme`, but WordPress sees the theme as `akmon`, and every pattern name starts with `akmon/`.

- `npm run build` compiles `src/` and `scss/` into `build/`, which we commit. `npm run watch` does the same as you edit.
- `npm run package` writes an installable `release/akmon.zip`.

Edit patterns with Pattern Builder where you can, so the markup stays valid in the editor. To see the theme the way a live site does, turn Pattern Builder off with `npm run wp-env run cli wp plugin deactivate pattern-builder`, and back on with `activate`.

`AGENTS.md` tells an agent what it needs to know to work on the theme, and `CLAUDE.md` points Claude Code to it. With the site running, `.mcp.json` gives an agent Pattern Builder's tools.

For photos, the `pexels` skill in `.claude/skills/pexels/` lets an agent find free photos on [Pexels](https://www.pexels.com) and save them into `assets/images/`, sized for where they go and with their credits recorded. It needs a [Pexels API key](https://www.pexels.com/api/), which is free. Copy `.env.example` to `.env` and put your key after `PEXELS_API_KEY=`. Git ignores `.env`, and the release zip leaves it out.

To test against a local copy of Pattern Builder, add a `.wp-env.override.json`:

```json
{
	"plugins": [ "../pattern-builder" ]
}
```

## Starting your own theme from Akmon

Akmon is a template repository, so you can make a new theme from it with your own name on it. On GitHub, choose **Use this template** to make a new repository from Akmon, then clone yours and run this in it:

```bash
npm run init-project
```

It asks for the theme's name, its slug, and the author and author URI, which start out as Twenty Bellows. Then it renames everything that carries Akmon's name: the theme in `style.css`, the text domain, every `akmon/` pattern and `akmon_` category, the folder WordPress uses, the release zip and the footer credit. It writes a README for the new theme, swaps the screenshot for a plain one that says the theme was crafted from Akmon, deletes Akmon's README pictures, and deletes itself. `AGENTS.md`, `CLAUDE.md`, `.mcp.json` and the Pexels skill come along, with `AGENTS.md` describing the new theme. Run it before you start WordPress for the first time, and then `npm install` and `npm run server:start` as usual.

To skip the questions, give it the answers:

```bash
npm run init-project -- --name "Forge" --slug forge --author "Jane Smith" --author-uri https://example.com
```

If you cloned this repository instead of using the template, your copy still has Akmon's history and points at Akmon on GitHub. `rm -rf .git && git init` starts it over.

## Releasing a new version

Set the new version in `style.css`, `package.json` and `package-lock.json`, and merge that into `main`. Then tag it:

```bash
git switch main && git pull
git tag v1.0.1
git push origin v1.0.1
```

GitHub builds the theme and publishes a release with `akmon.zip` attached. If you'd rather write the release on GitHub, create it there with the same kind of tag and the zip is added to it. The build stops if the tag doesn't match the version in `style.css` and `package.json`.
