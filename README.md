# Mittendrin OnePager

Block-Theme für die Website von Mittendrin Weimar. Child-Theme von Twenty Twenty-Five, ohne Page-Builder.

## Was drin ist

- `theme.json` mit Markenfarben (Tinte `#2A1B44`, Zitrone `#F8F4BD`, Orange `#E84E0F`, Papier `#FBFAF5`, Papier tief `#F1ECE0`), Figtree und der Typo-Skala.
- Ein Raster: 660 px Textspalte, 1440 px Bühne, ein Rand (`--md-gutter`) für Kopf, Sektionen und Fuß.
- Templates für Startseite, Seiten, Beiträge, Archiv, Suche und 404.
- Header für den One-Pager (Anker) und für Unterseiten.
- Sieben Patterns unter „Mittendrin" im Block-Editor: Hero, Gottesdienst-Band, Willkommen, Bild und Text, Vision, Kontakt, Newsletter.
- `functions.php` nur für CSS, Pattern-Kategorie, den Logo-Shortcode, die Newsletter-Anmeldung und `assets/js/motion.js`.

## Gestaltung

Die Seite ist als Plakat gebaut: randlose Farbfelder (Papier, Papier tief, Tinte, Zitrone), harte Kanten, keine Schatten, eine linke Kante für allen Text.

- **Raster.** Jede Sektion ist ein `alignfull`-Block. Die Sektion trägt den Rand, nicht der Inhalt: `.entry-content > .wp-block-group` setzt `padding-inline`, die innere 660-px-Spalte wird über `margin-left: 0` an die Kante gezogen. Text, Bilder, Karten und Kopf sitzen dadurch auf derselben Flucht.
- **Typo.** Figtree 300–900. Display bis 5.5 rem mit `-0.032em`, Überschriften 2.75 rem, Text 1.0625 rem/1.65. Die vier Werte im Vision-Band tragen dieselbe Überschriften-Stufe wie das Band und 18–19 px Fließtext; ihre Selektoren nennen zusätzlich `.wp-block-column`, damit sie ältere Regeln im zusätzlichen CSS der Website überstimmen. Zeiten und Daten in Tabellenziffern.
- **Sektionen.** Padding aus `--md-section`; das Band (`.md-band`) ist flach, der Hero hoch. Feldwechsel statt Trennlinien, Linien nur in Tabellen und Listen.
- **Zustände.** Hover-Kontraste sind geprüft (Tinte auf Zitrone 13.9:1, Papier auf Tinte 15:1); Fokusring Orange, Formularfehler in `accent-dark`, `prefers-reduced-motion` schaltet die Hero-Bewegung ab.
- **Formularfelder.** Eingabefelder rechnen mit `box-sizing: border-box`. Ohne das addiert der Browser Innenabstand und Rahmen auf die 100 % Breite; das Feld steht dann rechts rund 31 px über seinem Satzspiegel und schiebt die Seite auf dem Telefon waagerecht auf.

Wichtig: Die Gestaltung liegt in `assets/css/mittendrin.css`, nicht in Inline-Styles der Blöcke. Wenn im Editor eine Sektion eingefügt wird, bringt sie kein eigenes Padding mit, sondern erbt es aus dem Theme. Änderungen an Abständen deshalb immer dort machen.

## Kopf und Fuß

`parts/header.html` und `parts/footer.html` sind die Vorlagen für Kopf und Fuß. Sobald sie im Site-Editor bearbeitet werden, legt WordPress eine Kopie in der Datenbank an und ignoriert die Dateien im Theme. Änderungen am Theme kommen dann nicht mehr an.

Zu erkennen ist das daran, dass eine Änderung an der Datei auf der Seite nicht erscheint. Zurück zur Datei geht es im Site-Editor unter **Design → Vorlagen → Header** (bzw. Footer) über das Menü neben dem Namen und **Zurücksetzen**. Danach gilt wieder die Datei im Theme.

Instagram erscheint an drei Stellen: rechts vom Spenden-Knopf (`.md-header-instagram`), als Menüpunkt im aufgeklappten Menü (`.md-nav-instagram`) und mit Namen im Fuß (`.md-footer-social`). Alle nutzen dasselbe Zeichen aus `assets/img/icons/instagram.svg`. Ab 782 px steht das Zeichen rechts vom Knopf; der Menüpunkt im Kopf ist dort ausgeblendet, weil das Zeichen im Menü nicht hinter den Knopf rutschen kann. Unter 782 px gibt es keinen Knopf: Dort steht der Menüpunkt „Spenden“ mit dem Zeichen daneben, auf dem Telefon im aufgeklappten Menü. Knopf und Zeichen bilden die Gruppe `.md-header-cta`, damit sie beim Umbruch zusammenbleiben; der Menüpunkt bleibt für das Überlagerungsmenü im Markup. Für das Zeichen im Kopf ist kein zweites Bild nötig, es kommt aus derselben Maske wie im Fuß.

## Newsletter

Das Pattern „Newsletter" ist ein Zitrone-Band mit Überschrift links und dem Formular rechts. Das Formular selbst kommt aus dem Shortcode `[mittendrin_newsletter]`, damit es nur eine Quelle für Markup und Liste gibt:

- **Liste.** Der Endpunkt in `functions.php` ist das Formular der alten Website (`sibforms.com/serve/MUIF…`). Beide Seiten schreiben dadurch in dieselbe Brevo-Liste. Wird das Formular in Brevo neu gebaut, ändert sich die Adresse; dann die Zeile in `functions.php` ersetzen. Die Adresse ist öffentlich, kein Geheimnis.
- **Ohne JavaScript.** Das Formular ist ein normales `POST`-Formular; ohne JavaScript schickt es an Brevo ab und der Browser wechselt auf die Brevo-Seite.
- **Mit JavaScript.** `assets/js/anmeldung.js` schickt im Hintergrund ab und zeigt „Deine Anmeldung war erfolgreich." bzw. die Fehlermeldung im Formular an. Die Antwort von Brevo ist fremd und nicht lesbar (`no-cors`), die Meldungen liegen als `data-success`/`data-error` am Statusfeld. Fehler kommen daher nur bei Netzproblemen an; Pflichtfelder prüft der Browser vorher.
- **Rechtliches.** Einwilligungstext, Abbestell-Hinweis und der Brevo-Absatz stehen im Shortcode, nicht im Inhalt. Wer sie ändern will, ändert sie in `functions.php`.
- **Namen.** Der Anker heißt `#anmeldung`, die Klassen heißen `md-anmeldung…`, nicht „newsletter". Die Annoyance-Liste von uBlock (Fanboy) enthält die generische Regel `##.md-newsletter` und blendet damit das ganze Band aus. Der sichtbare Text „Newsletter" und der Shortcode `[mittendrin_newsletter]` bleiben, weil der Shortcode in den Seiteninhalten steht. Wer die Klassennamen zurückändert, holt das Ausblenden zurück.
- **Alte Blöcke.** Ein Pattern ändert nur neue Einfügungen; bereits gespeicherte Blöcke behalten ihre Klassen. Deshalb ersetzt `functions.php` beim ersten Aufruf nach dem Update einmalig `md-newsletter`, `anchor="newsletter"` und `id="newsletter"` in Beiträgen, Seiten und Vorlagen (Option `mittendrin_inhalt_migration`). Erst danach ist das Band auch mit uBlock sichtbar. Wer die Blöcke im Editor schon von Hand ersetzt hat, muss nichts tun; die Migration findet dann nichts.

## Zeichen

`assets/img/zeichen.svg` ist die Bildmarke aus dem Marken-PDF („Logo und Aufbau") als Vektor: zwei Pfade, „M" und „W", ohne Schriftzug, ohne Beschnitt, 2,7 KB. Die PNGs aus 1.1.3 (`zeichen-gelb.png`, `zeichen-orange.png`) bleiben als Rückfall im Theme, der Hero nimmt sie nicht mehr.

Im Hero hängt die Marke am Shortcode `[mittendrin_zeichen variante="gelb"]` in `functions.php`. Er gibt ein `<figure class="md-hero-mark">` mit dem SVG als Markup aus — deshalb kann CSS es malen, und es ist in jeder Größe scharf. `variante` färbt über die Marken-Variablen (`gelb`, `orange`, `tinte`), `klasse="md-card-mark"` macht daraus die kleine Marke in einer Karte. Die Marke ist Schmuck: das SVG trägt `aria-hidden`, die Aussage steht in der Überschrift.

Bereits gespeicherte Seiten tragen noch den alten Bild-Block mit dem Upload aus der Mediathek. Den tauscht die Migration in `functions.php` einmalig gegen den Shortcode (Option `mittendrin_zeichen_migration`).

Beim Laden wird die Marke gemalt: eine weiche Pinselkante zieht in 1,6 s von links nach rechts darüber (`md-paint` in `assets/css/mittendrin.css`). Der Effekt sitzt in einer Maske, die Pfade bleiben unangetastet. Er hängt an `html.md-motion`, das `motion.js` setzt: ohne JavaScript oder mit „Bewegung reduzieren" steht die Marke sofort da. Ein Bild an derselben Stelle wird genauso gemalt.

Im Hero steht die Marke ganz im Feld, mit der rechten Kante auf dem Rand, bei rund 570 px Breite.

`assets/img/icons/` enthält die vier Zeichen der Vision aus der alten Website (`stadt`, `schoenheit`, `gemeinschaft`, `schritt`, Font Awesome Free, CC BY 4.0). Sie werden nicht als Bild eingefügt: Jede Traum-Spalte trägt im Pattern die Klasse `md-dream-<name>`, die CSS-Maske zeichnet das Zeichen in Orange. Ein bereits eingefügter Vision-Block bringt die Klassen nicht mit; er muss einmal neu aus dem Pattern gesetzt werden, sonst bleiben die Zeichen weg.

## Update

Das Theme wird über Git Updater aktualisiert. Im Backend unter **Dashboard → Updates** oder **Git Updater** nachsehen.

Jede Änderung erhöht `Version` in `style.css`. Git Updater vergleicht diese Version mit dem Branch `main`.

## Lokal bauen

Die Quelle liegt in `/home/hermes/mittendrin-weimar`. Das Theme wird mit `build/build_theme.py` erzeugt, das ZIP landet in `dist/`.
