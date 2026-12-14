# csv-to-google-calendar

Digitaler Veranstaltungskalender (PHP, Apache).

## Release und Deploy

Deployt wird nur über ein GitHub-Release. Ein Push oder Merge auf den Default-Branch deployt nichts.

1. Release anlegen, Tag ohne `v`, z. B. `1.4.0`. Die Version kommt nur aus dem Tag: Sie landet als
   `APP_VERSION` im Image (Build-Arg, Umgebungsvariable, OCI-Label).
2. Der Workflow `Deploy` (`.github/workflows/deploy.yml`) baut das Image, prüft den Containerstart
   (Startseite mit Version, Syntax aller PHP-Dateien) und pusht `registry.der-taenzer.net/tnz/eventverein-stadt-kalender:<version>` und `:latest`.
   Ein Pre-Release (z. B. `1.4.0-rc.1`) bekommt nur seinen Versions-Tag.
3. Watchtower auf dem Server zieht `:latest` und startet den Container neu (Label
   `com.centurylinklabs.watchtower.enable` im Image).

Renovate-Updates werden automatisch gemergt. Der Workflow `Bot-Release` legt danach jede Nacht ein
Patch-Release an und deployt es, wenn seit dem letzten Release nur Renovate-Commits dazugekommen
sind. Sonst öffnet er ein Issue, und das nächste Release legst du selbst an.

Secrets: `REGISTRY_USER`, `REGISTRY_PASSWORD`.

**Rollback:** Jede Version bleibt in der Registry. Den Container auf dem Server auf
`registry.der-taenzer.net/tnz/eventverein-stadt-kalender:<alte Version>` setzen, oder die alte Version per
`Deploy` → „Run workflow“ neu bauen (sie wird dann wieder `latest`). Die App hat keine Datenbank-Migrationen.
