# Gavio Theme

Theme enfant Astra pour Gavio (https://gavio.fr).
Branding Apple-like, fond clair, typographie Inter, couleur d'accent vert sauge.

## Structure
- `gavio-theme/style.css` — design system + customisations WooCommerce
- `gavio-theme/functions.php` — enqueue + GA4 + TikTok Pixel + WC purchase tracking
- `legal-pages/` — CGV, Mentions Legales, Politique de Confidentialite (HTML imports)
- `design-system.md` — design system documentation

## Deploiement
```bash
docker cp gavio-theme/style.css wordpress-XXX:/var/www/html/wp-content/themes/gavio-theme/style.css
docker cp gavio-theme/functions.php wordpress-XXX:/var/www/html/wp-content/themes/gavio-theme/functions.php
docker exec -u www-data wordpress-XXX wp theme activate gavio-theme --path=/var/www/html
```
