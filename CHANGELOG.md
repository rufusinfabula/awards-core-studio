# Changelog

## 0.6.2 – 2026-11-28
- **Award logos** always in a white square with rounded corners, in every variation and in dark mode: new **Logo** style of the Featured image block, used in the list of awards on the home page. Frame colour and radius are theme tokens (`custom.logo.frame`, `custom.logo.radius`).
## 0.6.1 – 2026-11-28
- **Contrast** checked for every variation, light and dark (`tools/check-contrast.py`): Berlin and Venice links and Milano's honourable-mention colour slightly adjusted; winner and honourable-mention badges with dark text in dark mode.
- **Keyboard focus** always visible, in the text colour, on links, buttons and fields.
## 0.6.0 – 2026-11-28
- **Award page**: editions and hall of fame (anchor `#hall-of-fame`).
- **Edition page**: award ceremony, partners and share links after the phases and categories.
- **Category page of an edition**: share links. **Category history** page: winners and finalists over the years. **Partner and profile pages**: appearances.
- No more placeholders: every template uses the Awards Core Engine blocks.

## 0.5.0 – 2026-11-28
- **Home page**: current edition and latest winners (Awards Core Engine blocks) before the list of awards.
- **Edition page** follows the life of the edition: while it runs, phases and categories; when it is closed, winners first, then all the categories and the phases.
- **Category page of an edition**: finalists and winner.
- Copyright notice and list of bundled resources (fonts and licences) in `readme.txt`; removed the `events` tag (not in the WordPress.org list).

## 0.4.0 – 2026-11-28
Theme structure and the nine style variations.

- **Nine style variations** named after cities — Hollywood (default), London, Vienna, Rome, Berlin, Venice, Cannes, Stockholm, Milano — each with its palette, fonts and details (corner radius, buttons, headings, shadows). Shared colour slugs: background, surface, foreground, muted, primary, secondary, accent, winner, honor. Generated from one description by `tools/build-styles.py`.
- **Light and dark**: every variation has a dark palette (`settings.custom.dark`) swapped in by the theme. **Appearance → Light / dark** sets the mode the site opens in; visitors switch with the sun/moon button in the header, and their choice is kept while they browse (no cookies).
- **Bundled fonts** (SIL Open Font License, latin and latin-ext, woff2): Playfair Display, Inter, Anton, Space Grotesk, DM Serif Display, DM Sans, Cinzel, Source Sans 3, Archivo, IBM Plex Sans, Bodoni Moda, Karla, Abril Fatface, Lato, EB Garamond, Public Sans, Montserrat. No requests to third-party font services.
- **Header** (logo, site title, navigation, the Vote button of Awards Core Engine, light/dark switch) and **footer** (site title and tagline, organizer, privacy policy, cookie preferences), as translatable patterns.
- **Templates**: home page, award, edition (hero with the edition image), category inside an edition, category history, partner, profile, page, page without title, posts, search, 404. Places for the blocks coming in later versions are marked for editors only.
- **Patterns**: call to vote, newsletter, a project by. Block styles: Card (group), Label (paragraph).
- Italian translation; translation files renamed to `languages/<locale>.mo`, as themes require (the 0.2.0 files were not loaded).

## 0.3.0 – 2026-11-28
- Version aligned with Awards Core Engine 0.3.0 (milestone: MNPA data imported). No theme changes.

## 0.2.0 – 2026-11-28
- Italian translation and translation template (`languages/`).

## 0.1.0 – 2026-11-28
- Basic templates for single entries (awards, editions, categories, profiles, partners: title, featured image, content), pages and the 404 page, so the addresses added by Awards Core Engine 0.1.0 show something until the real templates arrive.

## 0.0.1 – 2026-11-28
- Project started: theme header, minimal `theme.json` with the shared colour slugs (Hollywood light values as a placeholder), index template, header and footer parts, dashboard notice when Awards Core Engine is not active, readme files and GPL license.
