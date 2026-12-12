# Akmon

Akmon is a WordPress block theme from [Twenty Bellows](https://twentybellows.com). It's a starting point for new sites, and it's made to work with [Pattern Builder](https://wordpress.org/plugins/pattern-builder/).

The name is Greek for anvil. In the Iliad, Hephaestus gets his twenty bellows blowing, then sets the great anvil on its block and starts to work.

## What's in it

- **Sections:** hero, logo strip, features, media and text, stats, testimonials, team, pricing, FAQ, call to action, contact, latest posts and a page header.
- **Pages:** home, about, pricing and contact, each made from those sections.
- **Elements:** the repeated parts, like a feature card or a team member. They're synced patterns, so you change the design once and every place that uses it follows.
- **Styles:** Bright, Earthy and Serious, as separate color and typography variations.

The text is lorem ipsum and the images are a single placeholder, ready for you to swap out.

Keep Pattern Builder active on a site that uses Akmon. The sections use it to put their own words and images into the shared elements.

## Working on the theme

You'll need Node and Docker.

```bash
npm install
npm run server:start
```

That runs WordPress at http://localhost:8460 with Akmon and Pattern Builder active. The repository is called `akmon-theme`, but WordPress sees the theme as `akmon`, and every pattern name starts with `akmon/`.

- `npm run build` compiles `src/` and `scss/` into `build/`, which we commit. `npm run watch` does the same as you edit.
- `npm run package` writes an installable `release/akmon.zip`.

Edit patterns with Pattern Builder where you can, so the markup stays valid in the editor.

To test against a local copy of Pattern Builder, add a `.wp-env.override.json`:

```json
{
	"plugins": [ "../pattern-builder" ]
}
```
