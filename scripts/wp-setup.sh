#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

WP=(docker compose run --rm --user 33:33 wpcli --path=/var/www/html)

echo "Waiting for WordPress files…"
for _ in $(seq 1 60); do
  if docker compose exec -T wordpress test -f /var/www/html/wp-load.php; then
    break
  fi
  sleep 2
done

if ! "${WP[@]}" core is-installed >/dev/null 2>&1; then
  "${WP[@]}" core install \
    --url="http://localhost:8088" \
    --title="МИГРАПРО" \
    --admin_user="admin" \
    --admin_password="MigraProDemo2026" \
    --admin_email="admin@migrapro.local" \
    --skip-email
fi

"${WP[@]}" plugin install advanced-custom-fields --activate --force
"${WP[@]}" theme activate migrapro
"${WP[@]}" rewrite structure '/%postname%/' --hard
"${WP[@]}" option update show_on_front page

HOME_ID="$("${WP[@]}" post list --post_type=page --name=home --field=ID --format=ids 2>/dev/null | tr -d '[:space:]' || true)"
if [[ -z "${HOME_ID}" ]]; then
  HOME_ID="$("${WP[@]}" post create --post_type=page --post_title='Главная' --post_name=home --post_status=publish --porcelain)"
fi
"${WP[@]}" option update page_on_front "${HOME_ID}"

create_page() {
  local title="$1"
  local slug="$2"
  local existing
  existing="$("${WP[@]}" post list --post_type=page --name="${slug}" --field=ID --format=ids 2>/dev/null | tr -d '[:space:]' || true)"
  if [[ -z "${existing}" ]]; then
    "${WP[@]}" post create --post_type=page --post_title="${title}" --post_name="${slug}" --post_status=publish >/dev/null
  fi
}

create_page "Услуги" "uslugi"
create_page "РВП" "rvp"
create_page "ВНЖ" "vnzh"
create_page "Гражданство" "grazhdanstvo"
create_page "Работодателям" "rabotodatelyam"
create_page "О нас" "o-nas"
create_page "База знаний" "baza-znaniy"
create_page "Отзывы" "otzyvy"
create_page "Контакты" "kontakty"

MENU_ID="$("${WP[@]}" menu list --fields=term_id,name --format=csv | awk -F, '$2=="Primary"{print $1; exit}')"
if [[ -z "${MENU_ID}" ]]; then
  MENU_ID="$("${WP[@]}" menu create "Primary" --porcelain)"
fi

"${WP[@]}" menu item list "${MENU_ID}" --format=count | grep -q '^0$' && {
  "${WP[@]}" menu item add-post "${MENU_ID}" "$("${WP[@]}" post list --post_type=page --name=uslugi --field=ID --format=ids)" --title="Услуги"
  PARENT="$("${WP[@]}" menu item list "${MENU_ID}" --fields=db_id,title --format=csv | awk -F, '$2=="Услуги"{print $1; exit}')"
  "${WP[@]}" menu item add-post "${MENU_ID}" "$("${WP[@]}" post list --post_type=page --name=rvp --field=ID --format=ids)" --title="РВП" --parent-id="${PARENT}"
  "${WP[@]}" menu item add-post "${MENU_ID}" "$("${WP[@]}" post list --post_type=page --name=vnzh --field=ID --format=ids)" --title="ВНЖ" --parent-id="${PARENT}"
  "${WP[@]}" menu item add-post "${MENU_ID}" "$("${WP[@]}" post list --post_type=page --name=grazhdanstvo --field=ID --format=ids)" --title="Гражданство" --parent-id="${PARENT}"
  "${WP[@]}" menu item add-post "${MENU_ID}" "$("${WP[@]}" post list --post_type=page --name=rabotodatelyam --field=ID --format=ids)" --title="Работодателям"
  "${WP[@]}" menu item add-post "${MENU_ID}" "$("${WP[@]}" post list --post_type=page --name=o-nas --field=ID --format=ids)" --title="О нас"
  "${WP[@]}" menu item add-post "${MENU_ID}" "$("${WP[@]}" post list --post_type=page --name=baza-znaniy --field=ID --format=ids)" --title="База знаний"
  "${WP[@]}" menu item add-post "${MENU_ID}" "$("${WP[@]}" post list --post_type=page --name=otzyvy --field=ID --format=ids)" --title="Отзывы"
  "${WP[@]}" menu item add-post "${MENU_ID}" "$("${WP[@]}" post list --post_type=page --name=kontakty --field=ID --format=ids)" --title="Контакты"
}

"${WP[@]}" menu location assign "${MENU_ID}" primary >/dev/null || true

echo
echo "WordPress is ready:"
echo "  Site:  http://localhost:8088"
echo "  Admin: http://localhost:8088/wp-admin"
echo "  Login: admin"
echo "  Pass:  MigraProDemo2026"
