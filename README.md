# Mittendrin OnePager

Block-Theme für die Website von Mittendrin Weimar. Child-Theme von Twenty Twenty-Five, ohne Page-Builder.

## Was drin ist

- `theme.json` mit Markenfarben (Tinte `#2A1B44`, Zitrone `#F8F4BD`, Orange `#E84E0F`, Papier `#FBFAF5`, Papier tief `#F1ECE0`), Figtree und der Typo-Skala.
- Ein Raster: 660 px Textspalte, 1440 px Bühne, ein Rand (`--md-gutter`) für Kopf, Sektionen und Fuß.
- Templates für Startseite, Seiten, Beiträge, Archiv, Suche und 404.
- Header für den One-Pager (Anker) und für Unterseiten.
- Sechs Patterns unter „Mittendrin" im Block-Editor: Hero, Gottesdienst-Band, Willkommen, Bild und Text, Vision, Kontakt.
- `functions.php` nur für CSS, Pattern-Kategorie und den Logo-Shortcode.

## Gestaltung

Die Seite ist als Plakat gebaut: randlose Farbfelder (Papier, Papier tief, Tinte, Zitrone), harte Kanten, keine Schatten, eine linke Kante für allen Text.

- **Raster.** Jede Sektion ist ein `alignfull`-Block. Die Sektion trägt den Rand, nicht der Inhalt: `.entry-content > .wp-block-group` setzt `padding-inline`, die innere 660-px-Spalte wird über `margin-left: 0` an die Kante gezogen. Text, Bilder, Karten und Kopf sitzen dadurch auf derselben Flucht.
- **Typo.** Figtree 300–900. Display bis 5.5 rem mit `-0.032em`, Überschriften 2.75 rem, Text 1.0625 rem/1.65. Zeiten und Daten in Tabellenziffern.
- **Sektionen.** Padding aus `--md-section`; das Band (`.md-band`) ist flach, der Hero hoch. Feldwechsel statt Trennlinien, Linien nur in Tabellen und Listen.
- **Zustände.** Hover-Kontraste sind geprüft (Tinte auf Zitrone 13.9:1, Papier auf Tinte 15:1); Fokusring Orange, Formularfehler in `accent-dark`, `prefers-reduced-motion` schaltet die Hero-Bewegung ab.

Wichtig: Die Gestaltung liegt in `assets/css/mittendrin.css`, nicht in Inline-Styles der Blöcke. Wenn im Editor eine Sektion eingefügt wird, bringt sie kein eigenes Padding mit, sondern erbt es aus dem Theme. Änderungen an Abständen deshalb immer dort machen.

## Kopf und Fuß

`parts/header.html` und `parts/footer.html` sind die Vorlagen für Kopf und Fuß. Sobald sie im Site-Editor bearbeitet werden, legt WordPress eine Kopie in der Datenbank an und ignoriert die Dateien im Theme. Änderungen am Theme kommen dann nicht mehr an.

Zu erkennen ist das daran, dass eine Änderung an der Datei auf der Seite nicht erscheint. Zurück zur Datei geht es im Site-Editor unter **Design → Vorlagen → Header** (bzw. Footer) über das Menü neben dem Namen und **Zurücksetzen**. Danach gilt wieder die Datei im Theme.

## Zeichen

`assets/img/` enthält die Bildmarke aus dem Marken-PDF („Logo und Aufbau"): `logo-violett.png` und `logo-gelb.png` als Lockup mit dem Abstand der Vorlage, `zeichen-gelb.png` und `zeichen-orange.png` als freigestellte Marke (1200 px breit).

Die Dateien in der Mediathek müssen dieselben sein. Die alten Uploads sind 356 px breit, enger beschnitten und enthalten rechts ein Stück des „M" aus dem Schriftzug; im Hero werden sie dadurch hochskaliert.

## Update

Das Theme wird über Git Updater aktualisiert. Im Backend unter **Dashboard → Updates** oder **Git Updater** nachsehen.

Jede Änderung erhöht `Version` in `style.css`. Git Updater vergleicht diese Version mit dem Branch `main`.

## Lokal bauen

Die Quelle liegt in `/home/hermes/mittendrin-weimar`. Das Theme wird mit `build/build_theme.py` erzeugt, das ZIP landet in `dist/`.
