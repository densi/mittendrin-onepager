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

`assets/img/zeichen.svg` ist die Bildmarke aus dem Marken-PDF („Logo und Aufbau") als Vektor: zwei Pfade, „M" und „W", ohne Schriftzug, ohne Beschnitt. Sie skaliert ohne Qualitätsverlust und wiegt 2,7 KB. Die Farbe kommt von außen (`currentColor`), im Hero ist sie Zitrone.

Im Hero steht statt eines Bildes aus der Mediathek der Shortcode `[mittendrin_zeichen]`. Varianten: `gelb` (Standard), `orange`, `tinte`; mit `hoehe="0"` (Standard) gibt das Layout die Breite vor, sonst eine feste Höhe in Pixeln.

Das Zeichen wird beim Laden gemalt: eine weiche Pinselkante zieht von links nach rechts über die Marke (`.md-hero-mark .md-zeichen`, Keyframes `md-paint`). Der Effekt sitzt in der Maske und nicht in den Pfaden, die Marke bleibt also scharf. Ein Bild aus der Mediathek an derselben Stelle wird genauso gemalt; bei `prefers-reduced-motion` steht es sofort.

`logo-violett.png` und `logo-gelb.png` sind weiterhin die Lockups mit dem Abstand der Vorlage. Die alten Uploads in der Mediathek sind 356 px breit, enger beschnitten und enthalten rechts ein Stück des „M" aus dem Schriftzug; im Hero werden sie dadurch hochskaliert.

## Update

Das Theme wird über Git Updater aktualisiert. Im Backend unter **Dashboard → Updates** oder **Git Updater** nachsehen.

Jede Änderung erhöht `Version` in `style.css`. Git Updater vergleicht diese Version mit dem Branch `main`.

## Lokal bauen

Die Quelle liegt in `/home/hermes/mittendrin-weimar`. Das Theme wird mit `build/build_theme.py` erzeugt, das ZIP landet in `dist/`.
