# Changelog

## Version 4.x (for phpBB 4.0 and later)

### 4.0.0 - Unreleased

- Dropped support for phpBB 3.x (new minimum requirements: phpBB 4.0.0 and PHP 8.1).
- Replaced the non-shared `phpbb.pages.entity` service with `phpbb.pages.entity_factory`. Replace `$container->get('phpbb.pages.entity')` with `$container->get('phpbb.pages.entity_factory')->create()`, or use `$container->get('phpbb.pages.operator')->create_page()`.
- Removed `load()`, `import()`, `insert()`, and `save()` from `phpbb\pages\entity\page_interface` and `phpbb\pages\entity\page`. Load existing pages and persist changes through the page operator:
  - Replace `$entity->load($id, $route)` with `$operator->get_page($id, $route)`.
  - Replace `$entity->insert()` with `$entity = $operator->add_page($entity)`.
  - Apply edits through entity setters, then replace `$entity->save()` with `$entity = $operator->save_page($entity)`.
  - Use `hydrate()` to populate an entity from an existing database row and establish its change-tracking baseline.

## Version 3.x (for phpBB 3.3.x)

### 3.2.0 - 2026-11-07

- Added support for Markdown pipe tables.
- Added automatic anchor IDs to Markdown headings.
- Prevented bots and crawlers from accessing or discovering members-only pages.
- Prevented Who Is Online from exposing unpublished pages to anyone or members-only page titles and URLs to guests and bots.
- Rejected page routes that conflict with routes registered by phpBB or other extensions.
- Purged compiled routes after page deletion to prevent stale routes.
- Preserved intentional HTML entities in HTML-mode page content.
- Improved handling of stale ACP Edit and Delete actions.
- Improved caching to prevent stale page rendering after text-formatting configuration changes.
- Fixed structured-data positions for page links inserted before core breadcrumbs.
- Aligned ACP route-length and page-order limits with backend validation.
- Removed obsolete Flash BBCode support from the Pages content editor.
- Replaced custom exception classes with native SPL exceptions and improved ACP validation messages.
- Fixed text formatter service aliases for phpBB 4 compatibility.

### 3.1.1 - 2026-09-22

- Prevent PHP failures with extensions that autowire s9e.textformatter services.

### 3.1.0 - 2026-08-25

- Added new feature: Markdown support for page content.
- Refactored dynamic page route loading for forward compatibility with Symfony 7 and phpBB 4 internals while retaining compatibility with phpBB 3 and earlier Symfony versions.
- Improved Who Is Online route detection so custom pages are identified reliably across phpBB front-controller and routing changes.
- Improved the time it takes to load after adding or editing a page in the ACP by only refreshing the cached route collection.
- Removed obsolete phpBB 3.1 Prosilver navigation classes from page links.

### 3.0.1 - 2025-06-04

- Added pagination to the Pages list in the Admin Control Panel for improved usability.
- Resolved potential URL path issues on Windows-based web servers.
- Updated version constraints to prevent installation on phpBB4, while ensuring it doesn’t cause errors if run within phpBB4.

### 3.0.0 - 2022-06-17

- Dropped support for phpBB 3.2.x (new minimum requirements: phpBB 3.3.2 and PHP 7.1.3).
- Hovering the mouse over a page link can now show the page's description (if allowed in the page's settings).
- Use structured data in the breadcrumb links.
- Fixed installation failures if default phpBB Admin roles no longer exist.

## Version 2.x (for phpBB 3.2.x)

### 2.0.5 - 2021-05-28

- Fixed PHP 8 errors.
- Fixed links to FontAwesome from the Manage Pages ACP settings.

### 2.0.4 - 2020-03-29

- New option to display page titles before the site name in browser windows.
- Fixed links to the FontAwesome website.
- Removed Subsilver2 style and support.

### 2.0.3 - 2018-03-14

- Fixed HTML syntax errors in the ACP pages.

### 2.0.2 - 2017-06-28

- Fixed an HTML output error in the "Quick Links Menu Bottom" page link location.
- Fixed a migration issue.

### 2.0.1 - 2017-05-28

- Added support for using Font Awesome icons with page links.
- Updated all templates to now use Twig syntax.
- Fixed some minor coding and language issues.
- Added Croatian (formal) language pack
- Added Slovak language pack

### 2.0.0 - 2017-01-16

- Updated for phpBB 3.2 (continue using the 1.x branch for phpBB 3.1.x)
- New minimum requirements: phpBB 3.2.0 and PHP 5.4
- New dynamic routing has allowed us to remove the `/page/` requirement from page URLs. This means your pages can be accessed directly: `forum.com/pagename` (the old method still works as well: `forum.com/page/pagename`)

## Version 1.x (for phpBB 3.1.x)

### 1.0.5 - 2016-11-10

- Fix the Brazilian Portuguese language (renamed from pt-br to pt_br)
- Fix posted images to fit within the page area and not overflow
- Minor code and HTML improvements
- Added German language pack

### 1.0.4 - 2016-01-17

- Added a feature where route names are auto-suggested based on the page title
- Fixed an issue that prevented pages from being updated on MSSQL systems
- Fixed some minor coding and language issues
- Added Brazilian Portuguese language pack
- Added Czech language pack
- Added Mandarin Chinese (Simplified Script) language pack
- Added Russian language pack

### 1.0.3 - 2015-06-14

- Inaccessible pages will correctly send 404 status codes
- Removed edit time limitations when creating pages
- Removed maximum character limitations when creating pages
- Fixed an issue that would display unwanted XML characters in phpBB 3.2 environments
- Minor coding improvements
- Added Arabic language pack
- Added Croatian language pack
- Added German (casual) language pack
- Added German (formal) language pack
- Added Italian language pack
- Added Polish language pack
- Require phpBB 3.1.3

### 1.0.2 - 2015-01-04

- Fixed some very minor coding issues
- Switched to Titania hosted version checking

### 1.0.1 - 2014-11-28

- Make Page URL Route explanation easier to understand
- Renamed Pages template events with vendor and extension names prefixes.
	- `acp_pages_before_editor` is now `phpbb_pages_acp_before_editor`
	- `pages_after_page_content` is now `phpbb_pages_after_page_content`
- Updated some internal tests and comments
- Updated routing.yml option `pattern` to `path`
- Added Dutch language pack
- Added French language pack
- Added Portuguese language pack
- Added Spanish language pack
- Added Swedish language pack

### 1.0.0 - 2014-10-23

- First release
