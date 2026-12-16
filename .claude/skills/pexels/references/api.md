# Pexels API: photos and collections

From https://www.pexels.com/api/documentation/, read December 2026. Video endpoints are left out.

Base URL: `https://api.pexels.com/v1`. Every request needs the header `Authorization: <key>`, with no `Bearer`.

## Endpoints

| Endpoint | Parameters | Returns |
| --- | --- | --- |
| `GET /search` | `query` (required), `orientation`, `size`, `color`, `locale`, `page`, `per_page` | `photos` |
| `GET /curated` | `page`, `per_page` | `photos` |
| `GET /photos/:id` | | one photo |
| `GET /collections/featured` | `page`, `per_page` | `collections` |
| `GET /collections` | `page`, `per_page` | `collections`, the key owner's own |
| `GET /collections/:id` | `type` (`photos` or `videos`), `sort` (`asc` or `desc`, default `asc`), `page`, `per_page` | `media`, each with a `type` |

- `orientation`: `landscape`, `portrait`, `square`.
- `size` is a minimum: `large` (24MP), `medium` (12MP), `small` (4MP).
- `color`: `red`, `orange`, `yellow`, `green`, `turquoise`, `blue`, `violet`, `pink`, `brown`, `black`, `gray`, `white`, or a hex value such as `#ffffff`.
- `locale`: `en-US`, `pt-BR`, `es-ES`, `ca-ES`, `de-DE`, `it-IT`, `fr-FR`, `sv-SE`, `id-ID`, `pl-PL`, `ja-JP`, `zh-TW`, `zh-CN`, `ko-KR`, `th-TH`, `nl-NL`, `hu-HU`, `vi-VN`, `cs-CZ`, `da-DK`, `fi-FI`, `uk-UA`, `el-GR`, `ro-RO`, `nb-NO`, `sk-SK`, `tr-TR`, `ru-RU`.
- Collections are read-only. `/collections/:id` works for featured collections and the key owner's own.

## Paging

`page` starts at 1. `per_page` defaults to 15 and stops at 80. Lists return `page`, `per_page`, `total_results`, and `next_page` and `prev_page` as full URLs when those pages exist.

## Photo

`id`, `width`, `height`, `url` (its Pexels page), `photographer`, `photographer_url`, `photographer_id`, `avg_color`, `liked`, `alt`, and `src`:

| `src` key | Image |
| --- | --- |
| `original` | Full size |
| `large`, `large2x` | Sized to 940 x 650, at 1x and 2x |
| `medium`, `small` | 350px and 130px tall |
| `portrait` | Cropped to 800 x 1200 |
| `landscape` | Cropped to 1200 x 627 |
| `tiny` | Cropped to 280 x 200 |

The script builds its own sizes by adding `w`, `h`, `fit=crop` and `fm` to `src.original`. Pexels' own `src` URLs use the first three. `fm=webp` isn't in the documentation, so the script checks the type that comes back.

## Collection

`id`, `title`, `description`, `private`, `media_count`, `photos_count`, `videos_count`.

## Limits

200 requests an hour and 20,000 a month by default; a key can have its own limit. Successful responses carry `X-Ratelimit-Limit`, `X-Ratelimit-Remaining` and `X-Ratelimit-Reset` (a UNIX timestamp) for the month. A `429` carries none of them. Pexels ends access for working around the limit.
