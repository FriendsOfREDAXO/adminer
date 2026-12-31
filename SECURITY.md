# Adminer-AddOn – Hinweise für Hoster und Sicherheitsprüfungen

Dieses AddOn bindet den offiziellen Datenbank-Manager [Adminer](https://www.adminer.org/) in das Backend des CMS
[REDAXO](https://redaxo.org/) ein. Es ist ein Verwaltungswerkzeug für die Betreiber der Website, keine Schadsoftware
und keine Hintertür. Sicherheits-Scanner melden Adminer allein wegen seiner Funktion (Datenbankzugriff) häufig
heuristisch.

## Herkunft und Integrität

- Datei: `redaxo/src/addons/adminer/vendor/adminer.php`
- Unverändertes offizielles Release-Asset (MySQL-Build) von https://github.com/vrana/adminer/releases
- Version, Quelle, Größe und SHA-256 stehen in [`vendor-checksum.yml`](vendor-checksum.yml); prüfen mit
  `sha256sum redaxo/src/addons/adminer/vendor/adminer.php`
- Updates kommen automatisiert per Pull Request aus den offiziellen Releases (`.github/workflows/update-adminer-vendor.yml`).

Für eine Ausnahme im Scanner bitte nur diesen Pfad **mit dieser Prüfsumme** freigeben – keine pauschale Ausnahme
für PHP-Dateien oder das ganze Verzeichnis.

## Schutzmaßnahmen

- **Nicht direkt aufrufbar:** Die Datei liegt unter `redaxo/src/`, das REDAXO per `.htaccess` für Web-Zugriffe sperrt;
  das AddOn bringt zusätzlich eine eigene `.htaccess` mit. Auf nginx-Servern muss `redaxo/src/` (wie von REDAXO
  vorgesehen) per Server-Konfiguration gesperrt sein.
- **Nur über das Backend:** Adminer läuft nur innerhalb des angemeldeten REDAXO-Backends und nur für Administratoren.
- **Erneute Bestätigung:** Auch Administratoren müssen Adminer vor jeder Nutzung mit ihrem Passwort oder Passkey
  entsperren. Die Freigabe gilt nur für diese Sitzung, endet nach 30 Minuten ohne Aktivität und sofort beim
  Abmelden in Adminer.
- **Begrenzte Fehlversuche:** Nach 5 falschen Bestätigungen ist das Entsperren 15 Minuten gesperrt.
- **Protokoll:** Jede Freigabe und jeder Fehlversuch steht im Systemlog von REDAXO (Benutzer, Zeitpunkt).
- **Live-Modus:** Ist der Live-Modus von REDAXO aktiv, ist das AddOn abgeschaltet.
- **Keine Zugangsdaten im Browser:** Adminer nutzt die Datenbankverbindung von REDAXO; Zugangsdaten werden weder
  angezeigt noch abgefragt.

## Empfehlung

Adminer nur installieren, solange es gebraucht wird, und danach deinstallieren.

## Sicherheitslücken melden

Bitte nicht öffentlich, sondern über die Sicherheitsmeldungen von GitHub:
https://github.com/FriendsOfREDAXO/adminer/security/advisories/new
