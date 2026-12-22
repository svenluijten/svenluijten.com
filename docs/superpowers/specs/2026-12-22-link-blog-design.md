# Link blog design

Status: approved 2026-12-22

## Intent

Add a link blog at `/links`. Each entry has one clear subject (the link it is about) and a bit of
commentary. Links get their own feed, set up the way other link blogs do it.

## Approaches

1. **A separate `Link` model (picked).** Follows the existing one-model-per-content-type structure and
   reuses the publishing, Markdown and feed code. Costs another Filament resource.
2. **A nullable `subject_url` on `BlogPost`.** Fewer files, but every query, view and feed would need
   link/non-link checks.

For URLs, each link gets its own page rather than only pointing at the subject: the commentary is
original writing that needs a shareable address, and subject URLs go dead.

## Data

Table `links`: `id`, `ulid` (unique), `title` (the subject's title), `slug` (unique), `subject_url`
(text), `content` (Markdown commentary, required), `published_at` (nullable), timestamps.

`App\Models\Link` uses `PublishedScope`, `HasFeed`, `HasMarkdownContent` and `HasUlids`. It has no media
library and no `HasFactory`; tests use `LinkFactory::new()`. Register `link` in the morph map.

## Pages and admin

- `GET /links` (`links.index`): published links, newest first. The title goes to the subject; the date
  is the permalink. Each year is a strip of torn-out clippings that scrolls sideways, laid out like
  masonry in two lanes, with a short preview of the commentary. A clipping's look follows from its ID,
  so it stays the same when links are added. (Design picked from mockups after the plan was written.)
- `GET /links/{link}` (`links.show`): the subject is the prominent link at the top, with its domain,
  followed by the commentary. Drafts are viewable by slug, as with blog posts.
- A Filament resource mirroring blog posts, including the feed ID page, plus a required subject URL
  field and without file attachments.

## Feeds

- New `/feeds/links.xml`; links also appear in `all.xml`, with identical entries.
- `rel="alternate"` is the subject and `rel="related"` is the permalink. Entry content is the rendered
  commentary as escaped HTML, followed by a permalink back to the site.
- `GetAllFeedLinks` builds the items. `FeedItem` gains optional permalink and HTML fields.
- `atom.blade.php` currently never outputs entry content. Output it only for items that have HTML, so
  entries in the other feeds stay unchanged.
- `GenerateFeeds` currently crashes on an empty feed, because `max('published')` is null. Fall back to
  the current time.

## Other changes

- Add `links` to the feed labels in `post.blade.php`.
- List the section on `/explore`, and the feed on `/explore` and `/feeds`.
- Test the pages, draft visibility and feed output, including an empty links feed.

## Non-goals

- Image uploads on links.
- Adding content to the existing feeds.
- Links on `/archive`, and fixing the drafts and scheduled items currently listed there.

## Left to the builder

Exact markup and styling, within the existing components and visual style.
