# МИГРАПРО — WordPress theme (header + hero)

Test assignment: custom WordPress theme with **header (WP menus)** and **hero** from the Figma mockup. Other page sections are out of scope.

- Figma: [Untitled / header + hero](https://www.figma.com/design/2aKvfC0KEnXkQKVMKRX4w7/Untitled?node-id=0-1)
- Stack: PHP + HTML/CSS/JS (no React/Vue), [ACF](https://www.advancedcustomfields.com/) for editable hero/header content

## Requirements

- PHP 8.1+, Docker Desktop (for the bundled local stack)
- WordPress 6.x

## Quick start (Docker)

```bash
docker compose up -d
# wait until WordPress answers on :8088, then:
./scripts/wp-setup.sh
```

Open [http://localhost:8088](http://localhost:8088).

Admin (after setup script):

- URL: http://localhost:8088/wp-admin
- Login: `admin`
- Password: `MigraProDemo2026`

Public demo (Cloudflare tunnel, requires the Docker stack to stay up): https://rebel-touched-reed-showers.trycloudflare.com/

## Install the theme on an existing WordPress

1. Copy `wp-content/themes/migrapro` into `wp-content/themes/`.
2. Install and activate **Advanced Custom Fields** (free).
3. Appearance → Themes → activate **МИГРАПРО**.
4. Appearance → Menus → create a menu, assign it to **Primary**.
5. Pages → Home: fill ACF fields (hero title, text, image, buttons). The layout keeps its structure if copy or the image change.

## Git workflow

- `main` — starter only
- Work happens on `feature/header-hero` and is delivered via Pull Request
