# Mittendrin OnePager

Block-Theme für die Website von Mittendrin Weimar. Child-Theme von Twenty Twenty-Five, ohne Page-Builder.

## Was drin ist

- `theme.json` mit den Markenfarben (#2A1B44, #F8F4BD, #E84E0F), Figtree und der Typo-Skala.
- Templates für Startseite, Seiten, Beiträge, Archiv, Suche und 404.
- Header für den One-Pager (Anker) und für Unterseiten.
- Vier Patterns unter „Mittendrin“ im Block-Editor.
- `functions.php` nur für CSS, Pattern-Kategorie und den Logo-Shortcode.

## Update

Das Theme wird über Git Updater aktualisiert. Im Backend unter **Dashboard → Updates** oder **Git Updater** nachsehen.

Jede Änderung erhöht `Version` in `style.css`. Git Updater vergleicht diese Version mit dem Branch `main`.

## Lokal bauen

Die Quelle liegt in `/home/hermes/mittendrin-weimar`. Das Theme wird mit `build/build_theme.py` erzeugt, das ZIP landet in `dist/`.
