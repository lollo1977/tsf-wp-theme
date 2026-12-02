# Tagliate Senza Frontiere WordPress Theme

## Project conventions

- Write code identifiers, comments, documentation, CLI messages, and agent responses in English. Write public site copy, accessibility labels, and editorial seed content in Italian.
- Keep `theme/` independently installable as the classic WordPress theme `tagliate`. Keep Docker setup, passwordless local login, and seed import code in `dev/`.
- Track only assets used by the theme or development seed. Reuse an existing theme asset when a seeded article uses the same image.

## Theme changes

- Follow the WordPress template hierarchy. Use template parts for shared markup and keep hook registrations in `theme/functions.php`. Prefix new project-specific PHP functions with `tsf_` and keep theme code compatible with the PHP minimum declared in `theme/style.css`.
- Use WordPress APIs to generate links and asset URLs. Preserve published Italian slugs and check both plain and pretty permalinks when changing routing.
- Use the `tagliate` text domain for interface strings. Escape dynamic output for its HTML, attribute, or URL context. Render post bodies through `the_content()` so blocks and plugin filters work.
- Preserve the skip link and its main-content target, keyboard access, and meaningful image alternatives. Respect WordPress settings for language, pagination, and comments.

## Development data

- Edit the JSONC files in `dev/seed/` for starter posts, pages, and categories. Keep slugs, category references, and referenced images consistent. Section introductions and template copy live in `theme/`.
- Keep seeding safe to retry after interruption. Once initialization succeeds, subsequent starts must preserve edits and deletions made in the dashboard.
- Test fresh imports using separate disposable Docker volumes. Use `docker compose stop` to stop the normal development site while retaining its database and uploads.

## Toolchain portability

Keep host commands usable in PowerShell, Command Prompt, and Unix shells. Run shell scripts and platform-specific utilities inside the Linux containers. Use repository-relative bind mounts, match filename case exactly, and preserve LF checkout for container shell scripts through `.gitattributes`.

## Verification

Start the environment with `docker compose up -d` and check `docker compose logs setup`. Theme files are bind-mounted, so edits are visible immediately.

- For PHP changes, lint the affected files in the running container, for example `docker compose exec -T wordpress php -l wp-content/themes/tagliate/functions.php`.
- For template changes, open the affected route on `http://localhost:8080` and exercise the changed behavior. For layout or navigation changes, check desktop, mobile, and keyboard interaction.
- For setup changes, run `docker compose run --rm --no-deps --entrypoint sh setup -n /opt/tsf-dev/setup.sh` and `docker compose config --quiet`. For importer changes, verify both the first import and a second setup run against the disposable database.

## Commits

Before each commit, show the user the proposed message and a brief summary of the changes, then wait for explicit approval. For a batch, list each proposed commit and ask for approval of the batch.

Use Conventional Commits with a short English imperative summary, for example `fix(theme): respect plain permalinks`. Choose the type that describes the change, such as `feat`, `fix`, or `docs`. Add a scope when it clarifies the area affected.

Group changes by purpose. Stage individual hunks when one file contains unrelated edits, and include tests or documentation for a behavior change in the same commit.
