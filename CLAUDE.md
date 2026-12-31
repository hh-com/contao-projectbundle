# Contao Project Bundle

Grid settings for Contao content elements and form fields. The styles are in a second repository, `contao-projecttheme`. Read this file before you change anything.

## Principles

- **KISS.** Solve the problem at hand with the least code. No options, abstractions or fallbacks "for later".
- Use what Contao and Symfony already provide. Look into `vendor/contao/core-bundle` before writing something new.
- This bundle runs on existing websites and gets updates. Renaming or removing a field or CSS class breaks them, so this needs a new major version and a migration.
- Language: code, comments and commit messages in English. Labels in German **and** English.

## What is where

| Path | Content |
|---|---|
| `src/Grid/GridClasses.php` | The only place that turns settings into CSS classes |
| `src/EventListener/GridPaletteListener.php` | Adds the fields to all palettes, `EXCLUDED_TYPES` lists the exceptions |
| `src/EventListener/ContentElementGridListener.php` | Wraps content elements in `<div class="element col-…">` |
| `src/EventListener/FormFieldGridListener.php` | The same for form fields |
| `src/EventListener/FormErrorListener.php` | Links error messages to their form field (accessibility) |
| `src/EventListener/BackendStyleListener.php` | Loads `files/project/style/backend.scss` in the back end |
| `src/EventListener/ScssRefreshListener.php` | Recompiles the SCSS in debug mode if an import has changed |
| `contao/dca/`, `contao/languages/` | Fields and labels |

**No CSS in this bundle.** The theme has one `_grid.scss` for the front end and the back end. A new class therefore needs a change in both repositories: `GridClasses.php` here, `theme/layout/_grid.scss` there.

## Contao 6 rules

- PHP 8.4, `declare(strict_types=1)`, constructor promotion, typed constants
- Register services with attributes (`#[AsHook]`, `#[AsCallback]`, `#[AsEventListener]`), not with YAML tags
- Templates are Twig only, `.html5` is no longer supported
- **Virtual fields:** DCA fields without an `sql` key are stored as JSON in the `jsonData` column. Models unpack them. The list view of the back end passes the raw record, see `FormFieldGridListener`.
- New records get the DCA `default` of every field, even if their palette does not show the field. Types that must not be wrapped have to be in `EXCLUDED_TYPES`.
- `$widget->field ?? 'x'` calls `__isset()` first and is always empty for most widget properties. Use `?:`.
- Escape everything that ends up in an attribute (`htmlspecialchars()`)

## Before you commit

```
composer validate --strict
vendor/bin/phpunit
```

Then check in a Contao installation with the theme: change the width of a text, an element group, an element of an event and a form field. The back end and the website must show the same columns. Repeat this as a user without admin rights, new fields have to be enabled in the user group.

## Release

The versions 1.x (branch `1.x`, tag `1.0.0`) are the former boilerplate for Contao 5.7. Do not change them. This bundle starts with 2.0.0.

1. The tests on GitHub are green
2. Create a tag according to [semantic versioning](https://semver.org), for example `2.0.1`. Packagist and the Contao Manager use the tag, there is no version in `composer.json`.
