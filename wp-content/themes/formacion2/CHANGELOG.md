# Changelog

## [2.7.2](https://github.com/brooktec/brooktec-wordpress-seed-theme/releases/tag/v2.7.2) (2026-01-23)

* Remove phpcompatibility/php-compatibility
* Update major version of squizlabs/php_codesniffer: 3.* => 4.*
* Update minor version of phpstan/phpstan: 2.1.32 => 2.1.36
* Security updates for node packages.

## [2.7.1](https://github.com/brooktec/brooktec-wordpress-seed-theme/releases/tag/v2.7.1) (2026-01-15)

* Fix CSS compression.

## [2.7.0](https://github.com/brooktec/brooktec-wordpress-seed-theme/releases/tag/v2.7.0) (2025-12-19)

### BREAKING CHANGES

This release replaces `gulp-sass-lint` with `stylelint`. Also, with the update of `gulp` to v5, the configuration changes.To migrate from previous versions:

* Rename your `config.toml` to `config.toml.backup`.
* Copy the new `config.toml` to your project.
* Copy array from section `vendor.js` on `config.toml.backup` to the section `sources.front.js.libraries` on the new `config.toml`
* Copy array from section `vendor.css` on `config.toml.backup` to the section `sources.front.css` on the new `config.toml`
* Copy array from section `vendor.fonts` on `config.toml.backup` to the section `sources.front.fonts` on the new `config.toml`
* You don't need to migrate your sass libraries form `vendor.sass` but you need to change the imports on your Sass Code. `node_modules` folder is loaded by default, so your path must be relativo from there.

### Package changes

* Remove node package gulp-plumber
* Remove node package gulp-sass-lint
* Update node package gulp: 4.0.2 => 5.0.1
* Update node package gulp-sass: 5.1.0 => 6.0.1
* Update node package gulp-sass: 5.1.0 => 6.0.1
* Update node package smol-toml: 1.4.2 => 1.5.2
* Add node package gulp-stylelint-esm: 3.0.0
* Add node package postcss-scss: 4.0.9
* Add node package stylelint: 16.26.1
* Add node package stylelint-config-recommended-scss: 16.0.2
* Add node package stylelint-order: 7.0.0

## [2.6.2](https://github.com/brooktec/brooktec-wordpress-seed-theme/releases/tag/v2.6.2) (2025-11-11)

* Use PHP 8.4.
* Update node package dotenv: 16.5.0 => 17.2.3
* Update node package gulp-autoprefixer 9.0.0 => 10.0.0
* Update node package gulp-notify 4.0.0 => 5.0.0
* Update node package gulp-rename 2.0.0 => 2.1.0
* Update node package smol-toml: 1.3.4 => 1.4.2
* Update node package @fortawesome/fontawesome-free 6.7.2 => 7.1.0
* Update node package bootstrap: 5.3.6 => 5.3.8
* Update node package swiper 11.2.8 => 12.0.3
* Update minor version of composer libraries

## [2.6.1](https://github.com/brooktec/brooktec-wordpress-seed-theme/releases/tag/v2.6.1) (2025-07-01)

* Add `Brooktec\Loader` class to remove dependency of Brooktec Tools plugin.

## [2.6.0](https://github.com/brooktec/brooktec-wordpress-seed-theme/releases/tag/v2.6.0) (2025-06-06)

* Add namespace to all PHP files.
* Add `Brooktec\Loader` calls to load files, forcing to use the Brooktec Tools plugin.
* Add `.php-version` file.
* Replace Owl Carousel with [Swiper](https://swiperjs.com).
* Add rule to disallow `array()` function.
* Update node package browser-sync: 3.0.3 => 3.0.4
* Update node package dotenv: 16.4.7 => 16.5.0
* Update node package smol-toml: 1.3.1 => 1.3.4
* Update node package bootstrap: 5.3.3 => 5.3.6
* Remove deprecated gtm file.

## [2.5.3](https://github.com/brooktec/brooktec-wordpress-seed-theme/releases/tag/v2.5.3) (2025-03-28)

* Fix version on admin and login enqueued scripts.
* Add Brooktec\ACF\Restriction to whitelist
* Speed up autoload

## [2.5.2](https://github.com/brooktec/brooktec-wordpress-seed-theme/releases/tag/v2.5.2) (2025-01-29)

* Fix a problem with ignored errors causing false positives on PHPStan tests.

## [2.5.1](https://github.com/brooktec/brooktec-wordpress-seed-theme/releases/tag/v2.5.1) (2025-01-22)

* Fix sass version: 1.77.6
* Update Browserlist DB as recommended in <https://github.com/browserslist/update-db#readme>

## [2.5.0](https://github.com/brooktec/brooktec-wordpress-seed-theme/releases/tag/v2.5.0) (2025-01-17)

This version only updates development packages

* Update node package browser-sync: 3.0.2 => 3.0.3
* Update node package dotenv: 16.4.5 => 15.4.7
* Update node package sass: 1.77.2 => 1.77.6
* Update node package smol-toml: 1.2.1 => 1.3.1
* Update node package fontawesome-free: 6.5.2 => 6.7.2
* Update composer package phpstan/phpstan: 1.10 => 2.1.1
* Update composer package szepeviktor/phpstan-wordpress: 1.3 => 2.0.1
* Update composer package php-stubs/acf-pro-stubs: 6.2 => 6.3

## [2.4.1](https://github.com/brooktec/brooktec-wordpress-seed-theme/releases/tag/v2.4.0) (2024-10-01)

* Dequeue jquery-migrate
* Disable emojis
* Reduce loaded CSS and JS for Bootstrap
* Add Owl Carousel

## [2.4.0](https://github.com/brooktec/brooktec-wordpress-seed-theme/releases/tag/v2.4.0) (2024-10-01)

This version comes with a lot of changes because merge the features of the modengine-base into the seed theme.

* Add hooks for pre and post header
* Add modengine loop
* Add core helpers
* Add GTM configuration with standard hooks
* Add base hook to register menus
* Add custom-logo by default

## [2.3.0](https://github.com/brooktec/brooktec-wordpress-seed-theme/releases/tag/v2.3.0) (2024-06-14)

* Replace JSON config file with a TOML file
* Add command to remove files on deployment
* Add ruleset for PHPMD
* Add CHANGELOG.md

## [2.2.3](https://github.com/brooktec/brooktec-wordpress-seed-theme/releases/tag/v2.2.3) (2024-05-15)

* Update [sass](https://www.npmjs.com/package/sass) to [1.77.1](https://github.com/sass/dart-sass/releases/tag/1.77.1)
* Update [@fortawesome/fontawesome-free](https://www.npmjs.com/package/@fortawesome/fontawesome-free) to [6.5.2](https://github.com/FortAwesome/Font-Awesome/releases/tag/6.5.2)
