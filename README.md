# PG Landsmeer — WordPress plugin & theme

The custom WordPress plugin and block theme built for
[pglandsmeer.nl](https://www.pglandsmeer.nl), the website of Protestantse
Gemeente Landsmeer. Extracted here so the code can be reused, reviewed, or
dropped into another WordPress site independently of the church's own
content and deployment setup.

## What's here

- **`pglandsmeer-core/`** — the plugin. Custom post types for activities,
  documents, staff, and ANBI legal disclosures; ACF field groups for each;
  shortcodes bridging structured data into the block theme's static
  templates. Requires PHP 8.0+ and the free
  [Advanced Custom Fields](https://wordpress.org/plugins/advanced-custom-fields/)
  plugin.
- **`pglandsmeer/`** — a lightweight custom block theme (not a child theme)
  built around the church's existing dove-and-sunburst emblem, with a
  WCAG AA/AAA-verified accessible palette.

## Using it elsewhere

Both directories are self-contained — copy `pglandsmeer-core/` into
`wp-content/plugins/` and `pglandsmeer/` into `wp-content/themes/` on any
WordPress 6.5+ site.

## Releases

Tagging `vX.Y.Z` builds and publishes a zip of each directory as a GitHub
Release — see [`.github/workflows/release.yml`](.github/workflows/release.yml).

## License

GPL-2.0-or-later — see [`LICENSE`](LICENSE).
