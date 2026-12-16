---
name: pexels
description: Search Pexels for free stock photos, look at the candidates, and save the chosen ones into this theme as sized WebP files with their credits recorded. Use this whenever a pattern, page or section needs a photograph, such as "find a hero image", "add a photo of a team at work", "replace the placeholder images" or "get some stock photos", even if Pexels isn't named. Photos only, not video, icons or illustrations.
---

# Pexels photos

`scripts/pexels.mjs` does the searching and downloading. Run it from the theme root. It reads `PEXELS_API_KEY` from `.env`; never print that file or the key.

```bash
node .claude/skills/pexels/scripts/pexels.mjs search "two people sketching on a whiteboard" --orientation landscape
node .claude/skills/pexels/scripts/pexels.mjs preview 36729751 1234567
node .claude/skills/pexels/scripts/pexels.mjs download 36729751 --name whiteboard-sketch --width 1600 --height 1200
```

Run it with `--help` for every command and option.

## Finding and saving a photo

1. **Check where it's going.** Read the pattern for the image's `aspect-ratio` and how wide it displays. That decides the orientation to search for and the size to download.
2. **Check what's already here.** Look in `assets/images/` (or call `pattern-builder-find-media`) before adding another file.
3. **Search** for something concrete: a subject, an action, a setting. "Two people sketching on a whiteboard" finds better photos than "business collaboration". If the results are weak, change the words before paging further.
4. **Look at them.** `preview` three to six candidates and open the files it prints with the Read tool. The alt text in the results doesn't tell you about composition, mood, visible logos, or whether the subject survives the crop. For a set of images, choose ones with similar light and color.
5. **Download** the one you choose, named for what it shows (`whiteboard-sketch`, not `hero` or the ID).

If the user wants to choose, show them the candidates' Pexels links with a line on each, and wait.

### Size

The default is WebP, 1600px wide, in the photo's own shape. Aim for about twice the width it displays at:

| Where | Options |
| --- | --- |
| Full-width background | `--width 2400` |
| Wide (64rem) | `--width 2048` |
| Half of a wide row, such as the hero | `--width 1200` |
| Team member, 4:5 | `--width 800 --height 1000` |
| Avatar | `--width 200 --height 200` |

`--height` crops around the center. If that cuts the subject badly, leave it off and let the block's `aspect-ratio` and focal point do the cropping. A photo smaller than you asked for is saved at the size it has.

## Using it in a pattern

Change the pattern through Pattern Builder, following the `pattern-author` skill. Reference the file the way the theme already does:

```php
<?php echo esc_url( get_theme_file_uri( 'assets/images/whiteboard-sketch.webp' ) ); ?>
```

- **Elements keep their placeholder.** Team member and testimonial are reused, so their photo goes in the `content` of the section that places them, through the image's slot.
- **Replace `placeholder.png` in a pattern only when asked.** The theme ships with placeholders on purpose. Never overwrite the file itself.
- **Write the alt text for the page.** `pexels_alt` is a starting point. Use `alt=""` when the photo is only decoration.
- **Don't present a stock photo as a real person.** A Pexels portrait beside a real customer's or employee's name is misleading; it's fine beside placeholder copy.

## Credits

`download` records each photo in `assets/images/credits.json`, keyed by filename. Commit it with the image. If you rename or delete an image, change its entry to match.

## Limits

The API allows 200 requests an hour by default. Each search is one request, and so is each photo previewed or downloaded. On a 429, stop and tell the user; don't retry in a loop.

For anything the script doesn't cover, such as collections, read `references/api.md`.
