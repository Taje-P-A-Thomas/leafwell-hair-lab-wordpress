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
- **Stock (not in this repo):** WordPress itself, the site's theme, WooCommerce and the other plugins installed on the host.

## Folder layout

```
leafwell-hair-lab/
  leafwell-hair-lab.php       Leafwell Hair Lab plugin
mu-plugins/
  leafwell-enhancements.php   site enhancements (loads on its own)
tests/                        PHP tests (php tests/run.php)
phpcs.xml.dist                PHPCS rules
composer.json, composer.lock  PHPCS and the WordPress standard
```

## Install

1. Install and activate WooCommerce.
2. Copy `leafwell-hair-lab/` into `wp-content/plugins/` and activate **Leafwell Hair Lab** under Plugins.
3. Copy `mu-plugins/leafwell-enhancements.php` into `wp-content/mu-plugins/`; its one-time changes run on the next page load.
4. Add `[lw_hair_quiz]`, `[lw_lines]` and `[lw_feedback]` to the pages that should show them.

## Checks

```bash
composer install         # PHP_CodeSniffer with the WordPress coding standard
vendor/bin/phpcs         # WordPress-Extra rules on the custom code (see phpcs.xml.dist)
vendor/bin/phpcbf        # fixes formatting automatically
php tests/run.php        # the tests in tests/
```

GitHub Actions runs a PHP syntax check (PHP 7.4 and 8.3), PHPCS and the tests on every push to main and every pull request (the CI badge above). The tests check that every PHP file stops at once when it is opened directly, and that the feedback screen shows a customer's details only to people who may edit the feedback.
