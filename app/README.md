# Frozen Rites

Sitio de [frozenrites.cl](https://frozenrites.cl): Rituales (un disco por post), conciertos de metal en Chile y la comunidad de tiendas de la escena.

- **Sitio público:** Laravel 13 + Blade + Livewire 4 + Tailwind 4
- **`/admin`:** Filament 5, roles super admin / editor / moderador
- **`/tienda`:** panel de cada tienda (su ficha y publicaciones para el muro, con moderación)

## Local (Laragon)

```bash
composer install
npm install && npm run build
cp .env.example .env   # DB local: frozenrites, MAIL_MAILER=log
php artisan key:generate
php artisan migrate --seed   # en local también carga 6 tiendas de ejemplo
php artisan serve
```

Primer super admin: `ADMIN_EMAIL` / `ADMIN_PASSWORD` en `.env` antes del seed.

## Tests

```bash
php artisan test
```

## Deploy

Push a `main` → GitHub Actions corre los tests. En cPanel: Update from Remote → Deploy HEAD Commit (`.cpanel.yml`). Antes de commitear cambios de CSS/JS: `npm run build`. Configuración única en [DEPLOY.md](DEPLOY.md).
