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
- **Typo.** Figtree 300–900. Display bis 5.5 rem mit `-0.032em`, Überschriften 2.75 rem, Text 1.0625 rem/1.65. Zeiten und Daten in Tabellenziffern.
- **Sektionen.** Padding aus `--md-section`; das Band (`.md-band`) ist flach, der Hero hoch. Feldwechsel statt Trennlinien, Linien nur in Tabellen und Listen.
- **Zustände.** Hover-Kontraste sind geprüft (Tinte auf Zitrone 13.9:1, Papier auf Tinte 15:1); Fokusring Orange, Formularfehler in `accent-dark`. Schaltflächen füllen sich beim Überfahren von links, Navigations- und Titelstriche ziehen auf, Zeitungszeilen bekommen eine orange Oberkante, das Zeichen in Karten und Träumen kippt leicht.
- **Bewegung.** Ein Auftritt, ein Takt. Der Hero läuft beim Laden: die Marke steigt ins Feld, die Überschrift kommt durch eine Maske, Text und Schaltflächen folgen. Alles andere kommt erst ins Bild, wenn es ins Bild kommt (`IntersectionObserver` in `assets/js/motion.js`, Überschriften durch dieselbe Maske, Karten nur als Blende). Der Kopf klebt am Template-Teil, schrumpft beim Scrollen und trägt eine orange Lesefortschritt-Linie; die Marke im Hero zieht leicht nach. `prefers-reduced-motion: reduce` schaltet alles ab, ohne JavaScript bleibt die Seite ruhig und vollständig sichtbar, im Druck ebenso. Die Bewegung hängt an `html.md-motion`, das nur `motion.js` setzt – deshalb ist die Datei Pflicht und steht im Kopf.

Wichtig: Die Gestaltung liegt in `assets/css/mittendrin.css`, nicht in Inline-Styles der Blöcke. Wenn im Editor eine Sektion eingefügt wird, bringt sie kein eigenes Padding mit, sondern erbt es aus dem Theme. Änderungen an Abständen deshalb immer dort machen.

## Kopf und Fuß

`parts/header.html` und `parts/footer.html` sind die Vorlagen für Kopf und Fuß. Sobald sie im Site-Editor bearbeitet werden, legt WordPress eine Kopie in der Datenbank an und ignoriert die Dateien im Theme. Änderungen am Theme kommen dann nicht mehr an.

Zu erkennen ist das daran, dass eine Änderung an der Datei auf der Seite nicht erscheint. Zurück zur Datei geht es im Site-Editor unter **Design → Vorlagen → Header** (bzw. Footer) über das Menü neben dem Namen und **Zurücksetzen**. Danach gilt wieder die Datei im Theme.

## Newsletter

Das Pattern „Newsletter" ist ein Zitrone-Band mit Überschrift links und dem Formular rechts. Das Formular selbst kommt aus dem Shortcode `[mittendrin_newsletter]`, damit es nur eine Quelle für Markup und Liste gibt:

- **Liste.** Der Endpunkt in `functions.php` ist das Formular der alten Website (`sibforms.com/serve/MUIF…`). Beide Seiten schreiben dadurch in dieselbe Brevo-Liste. Wird das Formular in Brevo neu gebaut, ändert sich die Adresse; dann die Zeile in `functions.php` ersetzen. Die Adresse ist öffentlich, kein Geheimnis.
- **Ohne JavaScript.** Das Formular ist ein normales `POST`-Formular; ohne JavaScript schickt es an Brevo ab und der Browser wechselt auf die Brevo-Seite.
- **Mit JavaScript.** `assets/js/anmeldung.js` schickt im Hintergrund ab und zeigt „Deine Anmeldung war erfolgreich." bzw. die Fehlermeldung im Formular an. Die Antwort von Brevo ist fremd und nicht lesbar (`no-cors`), die Meldungen liegen als `data-success`/`data-error` am Statusfeld. Fehler kommen daher nur bei Netzproblemen an; Pflichtfelder prüft der Browser vorher.
- **Rechtliches.** Einwilligungstext, Abbestell-Hinweis und der Brevo-Absatz stehen im Shortcode, nicht im Inhalt. Wer sie ändern will, ändert sie in `functions.php`.
- **Namen.** Der Anker heißt `#anmeldung`, die Klassen heißen `md-anmeldung…`, nicht „newsletter". Die Annoyance-Liste von uBlock (Fanboy) enthält die generische Regel `##.md-newsletter` und blendet damit das ganze Band aus. Der sichtbare Text „Newsletter" und der Shortcode `[mittendrin_newsletter]` bleiben, weil der Shortcode in den Seiteninhalten steht. Wer die Klassennamen zurückändert, holt das Ausblenden zurück.
- **Alte Blöcke.** Ein Pattern ändert nur neue Einfügungen; bereits gespeicherte Blöcke behalten ihre Klassen. Deshalb ersetzt `functions.php` beim ersten Aufruf nach dem Update einmalig `md-newsletter`, `anchor="newsletter"` und `id="newsletter"` in Beiträgen, Seiten und Vorlagen (Option `mittendrin_inhalt_migration`). Erst danach ist das Band auch mit uBlock sichtbar. Wer die Blöcke im Editor schon von Hand ersetzt hat, muss nichts tun; die Migration findet dann nichts.

## Zeichen

`assets/img/` enthält die Bildmarke aus dem Marken-PDF („Logo und Aufbau"): `logo-violett.png` und `logo-gelb.png` als Lockup mit dem Abstand der Vorlage, `zeichen-gelb.png` und `zeichen-orange.png` als freigestellte Marke (1200 px breit).

Die Dateien in der Mediathek müssen dieselben sein. Die alten Uploads sind 356 px breit, enger beschnitten und enthalten rechts ein Stück des „M" aus dem Schriftzug; im Hero werden sie dadurch hochskaliert.

Deshalb hängt die Marke im Hero nicht mehr an einem Bild aus der Mediathek, sondern am Shortcode `[mittendrin_zeichen variante="gelb"]` (in `functions.php`). Er gibt das `<figure class="md-hero-mark">` mit der Datei aus dem Theme aus, samt `width`/`height` gegen Layoutsprünge und leerem `alt`, weil die Aussage in der Überschrift steht. Eine Marke in einer Karte nimmt `klasse="md-card-mark"` und `variante="orange"`. Bereits gespeicherte Seiten tauscht die Migration in `functions.php` einmalig gegen den Shortcode (Option `mittendrin_zeichen_migration`).

Im Hero steht die Marke ganz im Feld, mit der rechten Kante auf dem Rand, bei rund 570 px Breite. Das bleibt knapp unter der halben Quellbreite (1200 px), deshalb wird sie auch auf 2x-Displays nicht hochskaliert. Wer sie im Shortcode gegen eine andere Datei tauscht, braucht wieder mindestens die doppelte Anzeigebreite.

`assets/img/icons/` enthält die vier Zeichen der Vision aus der alten Website (`stadt`, `schoenheit`, `gemeinschaft`, `schritt`, Font Awesome Free, CC BY 4.0). Sie werden nicht als Bild eingefügt: Jede Traum-Spalte trägt im Pattern die Klasse `md-dream-<name>`, die CSS-Maske zeichnet das Zeichen in Orange. Ein bereits eingefügter Vision-Block bringt die Klassen nicht mit; er muss einmal neu aus dem Pattern gesetzt werden, sonst bleiben die Zeichen weg.

## Update

Das Theme wird über Git Updater aktualisiert. Im Backend unter **Dashboard → Updates** oder **Git Updater** nachsehen.

Jede Änderung erhöht `Version` in `style.css`. Git Updater vergleicht diese Version mit dem Branch `main`.

## Lokal bauen

Die Quelle liegt in `/home/hermes/mittendrin-weimar`. Das Theme wird mit `build/build_theme.py` erzeugt, das ZIP landet in `dist/`.
