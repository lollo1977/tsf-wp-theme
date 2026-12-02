# Tagliate Senza Frontiere WordPress Theme

The installable Tagliate Senza Frontiere WordPress theme lives in `theme/`. Copy that directory to `wp-content/themes/tagliate/` to install it. Project documentation and tooling use English. Public site copy uses Italian.

## Local development

Use Docker with Compose and Linux containers. Run the commands from the repository root in Windows PowerShell, Command Prompt, or a Unix shell. PHP, WP-CLI, and the setup shell run inside the containers.

Run `docker compose up -d`, then `docker compose logs -f setup`. Open the [site](http://localhost:8085/) or [dashboard](http://localhost:8085/wp-admin/). Theme edits are visible through a bind mount. The local dashboard signs in automatically. Fresh installations also support manual sign-in as `editorial` with password `mockup-editorial-local`.

## Development content

The files in `dev/seed/` capture the three site categories, eight articles, contact page, editorial order, excerpts, dates, and featured images from the local site. The JSONC reader supports line and block comments. Template copy, section introductions, and design assets ship with the theme.

Setup imports the seed once on a fresh database. Subsequent starts preserve editor changes, including deleted articles. Existing databases initialized by the earlier setup keep their content. Use `docker compose stop` to retain the local database and uploads.

## Source photographs

Git includes all images needed by the theme and seed.
