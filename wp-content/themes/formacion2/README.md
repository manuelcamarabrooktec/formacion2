# Seed Theme

## Requirements

- node/npm. Node version to use is on [`.nvmrc`](./.nvmrc) file.
- PHP. The minimum version to use is on [`.php-version`](./.php-version) file.
- composer

## Start with the theme

You **must** make the following changes before you start developing the theme:

- If you download this theme through a git repository, remove the `.git` folder.
- Change `Theme Name`, `Description` and `Text Domain`, with your theme configuration on [`style.css`](./style.css).
- Replace the value of `PROJECT_THEME_SLUG` and `PROJECT_THEME_HOOK`  on [`inc/config/definitions.php`](./inc/config/definitions.php) with your theme slug. By default they both uses `seed` but they should be replaced by your theme name or project name.
- Change name of defined vars on [`inc/config/definitions.php`](./inc/config/definitions.php) **on the whole file** replacing `PROJECT` with your theme name. This vars should be used via the functions defined on the same file.
  - For example, for the *foo* theme, the `PROJECT_THEME_SLUG` will be renamed as `FOO_THEME_SLUG` and the `PROJECT_THEME_HOOK` will be renamed as `FOO_THEME_HOOK`.
- Change name of predefined namespace **on the whole theme** replacing `Project\Theme` with your project theme namespace.
  - For example, for the *foo* theme, the `Project\Theme` namespace will be renamed as `Foo\Theme`.

Basic configuration of the theme is on [`config.toml`](./config.toml) file. TOML is a minimal configuration file format that's easy to read due to obvious semantics. You can read the documentation for more info about the format on the [TOML site](https://toml.io).

This theme came with the following default packages:

- **Bootstrap**.
  - You can uninstall it with `npm uninstall bootstrap`. If you uninstall this package you **must** remove his configurations on [`config.toml`](./config.toml) file. Also, you need to remove all Bootstrap importations on [`src/sass/main.scss`](./src/sass/main.scss) file.
- **Fontawesome**.
  - You can uninstall it with `npm uninstall @fortawesome/fontawesome-free`. If you uninstall this package you **must** remove his configurations on [`config.toml`](./config.toml) file. Also, you need to remove all Fontawasome importations on [`src/sass/main.scss`](./src/sass/main.scss) file.
- **Swiper**
  - You can uninstall it with `npm uninstall swiper`. If you uninstall this package you **must** remove his configurations on [`config.toml`](./config.toml) file. Also, you need to remove all Swiper importations on [`src/sass/main.scss`](./src/sass/main.scss) file.

You can add more sass, css, js and fonts from external package in the same way as the default installed packages.

## Local development

- Copy [`.env.sample`](./.env.sample) and rename it as `.env`.
  - Set `NODE_ENV` with `development` value.
  - Modify the value of  `DEVELOPMENT_URL` var with the site url of your WordPress.
  - If you need to use a specific PHP version, configure the `PHP_EXECUTABLE` environment var.
  - If you need to use a specific composer version, configure the `PHP_COMPOSER_EXECUTABLE` environment var.
  - If you need to change the memory limit for PHP tests, configure the `PHP_MEMORY_LIMIT` environment var.
- Execute the following command:

  ```sh
  npm ci
  ```

- To develop with the theme you only need to launch the following task.

  ```sh
  npm start
  ```

  Or you can just build the theme with each change:

  ```sh
  npm run build
  ```

## Tests

To configure the active test you can change the configuration on the [`config.toml`](./config.toml) file:

```toml
[phptests]
phpstan = true
phpcs = true
phpmd = true
```

All tests are enabled by default.

To execute test you can use the following comand:

```sh
npm run test
```

Alternativally you can execute each test separately:

```sh
npm run phpstan
npm run phpcs
npm run phpmd
```

## Deployment

- Copy [`.env.sample`](./.env.sample) and rename it as `.env`.
  - Set `NODE_ENV` with `development` or `production` value.
  - If you need to use a specific PHP version, configure the `PHP_EXECUTABLE` environment var.
  - If you need to use a specific composer version, configure the `PHP_COMPOSER_EXECUTABLE` environment var.
  - If you need to change the memory limit for PHP tests, configure the `PHP_MEMORY_LIMIT` environment var.
- Execute the following command:

  ```sh
  npm ci
  ```

- Run the test:

  ```sh
  npm run test
  ```

- You need to build the theme:

  ```sh
  npm run build
  ```

- Then, the last step is to clean theme for production:

  ```sh
  npm run clean:pro
  ```

  Once executed the theme can not be rebuild. This command removes the following files/folders:
  - `node_modules` folder
  - `src` folder
  - `.editorconfig` file
  - `.env` file
  - `.env.sample` file
  - `.gitignore` file
  - `.nvmrc` file
  - `.sass-lint.yml` file
  - `CHANGELOG.md` file
  - `composer.json` file
  - `composer.lock` file
  - `config.toml` file
  - `gulpfile.mjs` file
  - `package-lock.json` file
  - `package.json` file
  - `phpcs.ruleset.xml` file
  - `phpmd.ruleset.xml` file
  - `phpstan.neon` file
  - `README.md` file
