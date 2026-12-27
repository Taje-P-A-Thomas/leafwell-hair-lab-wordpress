# Leafwell (concept WordPress site)

![CI](https://github.com/Taje-P-A-Thomas/leafwell-hair-lab-wordpress/actions/workflows/ci.yml/badge.svg)

Custom WordPress code for **Leafwell**, an online shop for plant-based scalp serums with a hair quiz that recommends the right product line and size. It is a concept shop: the brand, people and products are made up, and it runs on sample data.

**Live site:** https://leafwell.42web.io

Built by Taje Thomas.

## Features

- 60-second hair quiz that scores the answers, recommends a product line and size, and adds it to the cart in one tap
- Product line cards built from the WooCommerce catalogue (matched by product name), with three sizes per serum
- Customer feedback form (name, email, product, star rating, message) with a honeypot, nonce and server-side checks; feedback lands in a private dashboard screen
- The feedback screen's product and rating columns show only to people who may edit the feedback
- Products renamed to the Leafwell brand with clean links and full descriptions
- Search description, social preview tags and a "Concept site" note on every page

## Stack

WordPress · WooCommerce (installed on the host) · PHP 7.4+ · JavaScript (vanilla, inline) · CSS · MySQL · InfinityFree hosting

## What's custom and what's stock

- **Custom (in this repo):** `leafwell-hair-lab/leafwell-hair-lab.php`, the Leafwell Hair Lab plugin (shortcodes `[lw_hair_quiz]`, `[lw_lines]` and `[lw_feedback]`, the private `lw_feedback` post type and its columns), and `mu-plugins/leafwell-enhancements.php` (one-time product renames and descriptions, search description, concept note, J$ prices, tidier demo account button).
- **Custom theme (in this repo):** `themes/leafwell-botanica/`, the Leafwell Botanica theme the site runs (see [Theme](#theme) below).
- **Stock (not in this repo):** WordPress itself, WooCommerce and the other plugins installed on the host.

## Folder layout

```
leafwell-hair-lab/
  leafwell-hair-lab.php       Leafwell Hair Lab plugin
mu-plugins/
  leafwell-enhancements.php   site enhancements (loads on its own)
themes/
  leafwell-botanica/          Leafwell Botanica theme 1.0.2 (its own README, tests and zip script)
tests/                        PHP tests for the site code (php tests/run.php)
phpcs.xml.dist                PHPCS rules (site code and theme)
composer.json, composer.lock  PHPCS and the WordPress standard
```

## Theme

The site runs its own classic theme, **Leafwell Botanica** (slug `leafwell-botanica`, version 1.0.2), in [`themes/leafwell-botanica/`](themes/leafwell-botanica/). It was made for **Leafwell, a concept plant-powered hair care shop**: a soft cream header, a forest-green palette, rounded organic cards, and DM Serif Display headings with Inter for body text. It is built to carry the site's own plugin and page-builder content, so it fires every standard WordPress hook, renders page content full width and supports WooCommerce.

- **What's custom:** all of it. Every template, the stylesheet and the menu script were written for this site; there is no parent theme or theme framework. Only the Google Fonts it loads come from outside.
- **Build the upload zip:** `cd themes/leafwell-botanica && npm run build:zip` (or `bash themes/leafwell-botanica/scripts/build-zip.sh`) writes `themes/leafwell-botanica/dist/leafwell-botanica.zip` from the last commit, holding the theme files only (no checks, tests or tools).
- **Install it:** in WordPress go to **Appearance → Themes → Add New Theme → Upload Theme**, choose the zip and click **Install Now**; on the live site choose **Replace active with uploaded**. Menus, widgets, settings and content stay as they are.
- **More:** the theme's own [README](themes/leafwell-botanica/README.md) lists its features, files and menu locations.

## Install

1. Install and activate WooCommerce.
2. Copy `leafwell-hair-lab/` into `wp-content/plugins/` and activate **Leafwell Hair Lab** under Plugins.
3. Copy `mu-plugins/leafwell-enhancements.php` into `wp-content/mu-plugins/`; its one-time changes run on the next page load.
4. Add `[lw_hair_quiz]`, `[lw_lines]` and `[lw_feedback]` to the pages that should show them.
5. Build and upload the theme as described under [Theme](#theme).

## Checks

```bash
composer install         # PHP_CodeSniffer with the WordPress coding standard
vendor/bin/phpcs         # WordPress-Extra rules on the site code and the theme (see phpcs.xml.dist)
vendor/bin/phpcbf        # fixes formatting automatically
composer test            # the site code's tests (tests/) and the theme's (themes/leafwell-botanica/tests/)
cd themes/leafwell-botanica && npm ci && npm run lint && npm run format:check   # ESLint and Prettier on the theme's JavaScript and CSS
```

GitHub Actions runs a PHP syntax check (PHP 7.4 and 8.3), a JSON check, PHPCS, the site code's and the theme's tests, ESLint and Prettier on the theme, and a build of the theme's upload zip on every push to main and every pull request (the CI badge above). The tests check that every PHP file stops at once when it is opened directly (the theme's files included), and that the feedback screen shows a customer's details only to people who may edit the feedback. The theme's tests also check that the version in style.css matches functions.php and every file loaded or linked by path exists, and that every menu location and widget area the templates use is registered, and that the demo account link signs in only to a plain customer account.

## Licence

GPL-2.0-or-later (GNU General Public License v2 or later). Copyright (c) 2026 Tajé Pierre André Thomas for his own code; see [LICENSE](LICENSE). Third-party files keep their own licences.
