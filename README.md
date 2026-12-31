# Contao Project Bundle

A 12-column grid for Contao 6. Editors set the width and position of each content element and form field, and the back end shows the elements in the same columns as the website.

This bundle is made for the [Contao Project Theme](https://github.com/hh-com/contao-projecttheme), which already includes it. The theme contains the styles, the bundle contains the settings.

## Features

- **Content elements:** width and offset for mobile, tablet and desktop, full width, background color, spacing and alignment. The settings are available for all element types, wherever content elements can be used (articles, news, events …).
- **Form fields:** width for mobile, tablet and desktop
- **Pages:** header image with image size
- **Accessible form errors:** error messages are linked to their form field
- **SCSS while developing:** in debug mode, a change in any SCSS file of the theme is visible after a reload

## Requirements

- Contao 6.0 or later
- PHP 8.4 or later

## Versions

| Version | Branch | Content |
|---|---|---|
| 2.x | `master` | This bundle, for Contao 6 |
| 1.x | `1.x` | The former boilerplate for Contao 5.7, including the theme and the database. It is no longer developed. |

There is no automatic update from version 1 to version 2.

## Installation

Search for `hh-com/contao-projectbundle` in the Contao Manager, or use Composer:

```
composer require hh-com/contao-projectbundle
```

## Use without the theme

The bundle does not contain any CSS. It adds these classes and expects the styles in `files/project/style/`:

| Class | Meaning |
|---|---|
| `element` | Wrapper around each content element and form field |
| `col-1` … `col-12`, `col` | Width in columns, or the remaining space |
| `offset-left-0` … `offset-left-12`, `offset-right-…` | Empty columns next to the element |
| `-md`, `-lg` at the end | Applies from the tablet or desktop breakpoint, for example `col-6-md` |
| `fullwidth`, `fullwidthpadding`, `fullwidthbg` | Full width of the window: without side spacing, with side spacing, background color only |
| `bgcolor1`, `bgcolor2`, `bgcolor3` | Background colors |
| `bottomspace0`, `bottomspaceMin`, `bottomspace1-5x`, `bottomspace2x` | Space below the element |
| `text-center`, `text-right` | Alignment of the content |
| `is-vertical-align` | Centers the elements of a group vertically |
| `is-paddingless` | Removes the inner spacing |

`files/project/style/backend.scss` is loaded in the back end if it exists. The [grid of the theme](https://github.com/hh-com/contao-projecttheme/blob/main/files/project/style/theme/layout/_grid.scss) is a good starting point for your own styles.

## Changing the options

You can change the options in the DCA as usual. This example adds a fourth background color. The class `bgcolor4` then has to be styled in your SCSS.

`contao/dca/tl_content.php`:

```php
$GLOBALS['TL_DCA']['tl_content']['fields']['grid_backgroundcolor']['options'][] = 'bgcolor4';
```

`contao/languages/en/tl_content.php`:

```php
$GLOBALS['TL_LANG']['tl_content']['grid_backgroundcolor_options']['bgcolor4'] = 'Light blue';
```

## License

LGPL-3.0-or-later
