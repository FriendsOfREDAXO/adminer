Changelog
=========

Version 4.1.1
-----------------------

Vendor-Update 6.3.4 → 6.3.5


Version 4.1.0
-----------------------

- Adminer öffnet sich erst nach erneuter Bestätigung: mit dem Passwort oder – wer mit Passkey angemeldet ist – mit dem Passkey (wie im Profil). Die Freigabe gilt nur für diese Sitzung, endet nach 30 Minuten ohne Aktivität und sofort mit „Abmelden“ in Adminer.
- Links in eine bestimmte Ansicht (z. B. aus yform_adminer) bleiben erhalten: nach dem Entsperren öffnet sich genau diese Ansicht.
- Fehlversuche werden begrenzt (5 Versuche, dann 15 Minuten Pause), Freigaben und Fehlversuche stehen im Systemlog.
- Vendor-Update 6.3.3 → 6.3.4.
- `SECURITY.md` für Hoster und Sicherheitsprüfungen: Zweck, Schutzmaßnahmen, Herkunft und Prüfsumme des Vendors.
- `.htaccess` verweigert den direkten Abruf der AddOn-Dateien (Apache).
- Neues Titelbild in der README.
- Verlangt REDAXO 5.15 (Passkeys) und PHP 8.1.


Version 4.0.8
-----------------------

Vendor-Update 6.3.2 → 6.3.3


Version 4.0.7
-----------------------

Vendor-Update 6.3.1 → 6.3.2


Version 4.0.6
-----------------------

Vendor-Update 6.3.0 → 6.3.1


Version 4.0.5
-----------------------

* Vendor-Update 6.2.0 → 6.3.0 (u. a. Sicherheitsfix: die CSRF-Prüfung wird nicht mehr übersprungen, wenn Login-Daten mitgeschickt werden – Regression aus 6.0.1; neue Suche nach Tabellen und Datenbanken per Strg+K bzw. ⌘K; lange JSON-Werte werden beim Bearbeiten ohne PCRE-JIT nicht mehr durch NULL ersetzt; Datei-Uploads bis `max_allowed_packet`; Weiterleitung nach POST per HTTP 303)


Version 4.0.4
-----------------------

* Vendor-Update 6.1.2 → 6.2.0 (u. a. SQL-Befehl markiert die Zeile des ersten Fehlers, Default-Werte lassen sich als SQL-Ausdruck setzen, Präzision von `ON UPDATE CURRENT_TIMESTAMP` bleibt erhalten, Fremdschlüssel lassen sich benennen, führende Zeilenumbrüche in Textfeldern bleiben erhalten, JavaScript-Fehler bei nullbaren Boolean-Spalten behoben)
* Datenbankübersicht: Engine, Kollation, Größe und Zeilenzahl der Tabellen werden wieder nachgeladen. Der Aufruf (`script=db`) ging ohne `page=adminer` raus und wurde von REDAXO umgeleitet.
* Tabellenlinks im SQL-Editor und die Breadcrumb-Links „MariaDB/MySQL“ und „Server“ bleiben jetzt in Adminer, statt auf der REDAXO-Startseite zu landen.


Version 4.0.3
-----------------------

Vendor-Update 6.1.1 → 6.1.2


Version 4.0.2
-----------------------

* Vendor-Update 6.0.2 → 6.1.1 (u. a. große Zahlen in JSON-Spalten werden beim Speichern nicht mehr gerundet, Suche nach IS NULL / IS NOT NULL ohne Wert, Treffer werden in der Datenansicht hervorgehoben, MySQL-Export entfernt den Definer von Views/Events nur noch beim eigenen Account)
* Adminers Service Worker und Web-App-Manifest abgeschaltet: Beide zeigten auf `index.php?file=worker.js` bzw. `index.php?manifest=` ohne `page=adminer`. REDAXO leitete um, und der Browser meldete auf jeder Adminer-Seite einen Fehler. Der Scope des Service Workers wäre außerdem das ganze Backend gewesen.


Version 4.0.1
-----------------------

Vendor-Update 6.0.1 → 6.0.2


Version 4.0.0
-----------------------

* Vendor-Update 5.4.2 → 6.0.1
* Session-Kompatibilität mit Adminer 6.0.1 korrigiert
* Ungültige CSRF-Token beim Speichern von Datensätzen behoben
* rex_sql_table-Codefeld an den globalen Dark-/Light-Modus angebunden
* Eigene Bedienelemente an REDAXOs Farbpalette angepasst und Theme-Symbole verbessert
* `drop()`-Code für die `uninstall.php` im rex_sql_table-Codefeld ergänzt
* Registrierte YForm-Tabellen in der Seitenleiste markiert und mit ihrer Feldkonfiguration verlinkt
* Offizielle Vendorquelle und SHA-256-Prüfsumme in `vendor-checksum.yml` dokumentiert
* AddOn-Oberflächentexte auf REDAXO-i18n umgestellt

Version 3.5.2
-----------------------

Vendor-Update 5.4.1 → 5.4.2

Version 3.5.1
-----------------------

GitHub Action für automatisches Vendor-Update hinzugefügt

Version 3.5.0
-----------------------

Vendor-Update to 5.4.0

Version 3.4.0
-----------------------

* Implemented Namespace "FriendsOfRedaxo\Adminer".
  - class `rex_adminer` -> 'FriendsOfRedaxo\Adminer'
  - This change is expected to have no side effect as long as the class `rex_adminer` is not used autside this addon.
  
Version: 3.3.0 
-----------------------
Adminer Vendor 5.3

Version: 3.0.0 - 3.1.0
-----------------------
Adminer Vendor 5.1


Version: 2.1.0 - 2.1.1
--------------------------
Back to adminerer by vrana 4.17.1

Version 2.0.2 – 20.02.2024
--------------------------

* Update adminer auf adminerevo 4.8.4: https://github.com/adminerevo/adminerevo/blob/v4.8.4/changes.txt

Version 2.0.0 – 20.02.2024
--------------------------

* Update adminer auf adminerevo 4.8.3: https://github.com/adminerevo/adminerevo/blob/v4.8.3/changes.txt


Version 1.9.1 – 20.08.2021
--------------------------

* Update adminer auf 4.8.1: https://github.com/vrana/adminer/blob/v4.8.1/changes.txt


Version 1.9.0 – 03.03.2021
--------------------------

* Update adminer auf 4.8.0: https://github.com/vrana/adminer/blob/v4.8.0/changes.txt


Version 1.8.3 – 07.02.2021
--------------------------

* Update adminer auf 4.7.9: https://github.com/vrana/adminer/blob/v4.7.9/changes.txt
* PHP 8: In der Datenansicht kam es zu einem `TypeError`


Version 1.8.2 – 06.12.2020
--------------------------

* Update adminer auf 4.7.8: https://github.com/vrana/adminer/blob/v4.7.8/changes.txt


Version 1.8.1 – 02.02.2020
--------------------------

* Update adminer auf 4.7.6: https://github.com/vrana/adminer/blob/v4.7.6/changes.txt


Version 1.8.0 – 18.12.2019
--------------------------

* Update adminer auf 4.7.5: https://github.com/vrana/adminer/blob/v4.7.5/changes.txt
* Fremdschlüssel konnten nicht angelegt werden


Version 1.7.0 – 02.09.2019
--------------------------

* Update adminer auf 4.7.3: https://github.com/vrana/adminer/blob/v4.7.3/changes.txt


Version 1.6.0 – 15.07.2019
--------------------------

* Update adminer auf 4.7.1: https://github.com/vrana/adminer/blob/v4.7.1/changes.txt
* Kompatibilität zu REDAXO < 5.6 wieder hergestellt


Version 1.5.0 – 10.12.2018
--------------------------

Dieses Update aktualisiert adminer um eine kritische Sicherheitslücke zu schließen.
Ein Update wird dringend Empfohlen - siehe auch https://gwillem.gitlab.io/2019/01/17/adminer-4.6.2-file-disclosure-vulnerability/

* Update adminer auf 4.7.0: https://github.com/vrana/adminer/blob/v4.7.0/changes.txt
* Wenn die REDAXO-Debug-Option `throw_always_exception` aktiviert ist, kam es zu Whoops aufgrund von Notices in Adminer


Version 1.4.0 – 29.06.2018
--------------------------

* Update adminer auf 4.6.3: https://github.com/vrana/adminer/blob/v4.6.3/changes.txt


Version 1.3.0 – 14.01.2018
--------------------------

* Auch die weiteren Datenbanken aus der config.yml können verwaltet werden
* In der Tabellen-Struktur-Ansicht kann der PHP-Code für rex_sql_table angezeigt werden (praktisch für die install.php von Addons)


Version 1.2.0 – 23.04.2017
--------------------------

* Update adminer auf 4.3.1: https://github.com/vrana/adminer/blob/v4.3.1/changes.txt


Version 1.1.0 – 18.03.2017
--------------------------

* Update adminer auf 4.3.0: https://github.com/vrana/adminer/blob/v4.3.0/changes.txt


Version 1.0.2 – 28.02.2017
--------------------------

* Unter PHP 7 erzeugt adminer Warnings, diese werden daher nun unterdrückt


Version 1.0.1 – 09.06.2016
--------------------------

* Update adminer auf 4.2.5
* Paginierungslinks führten zurück ins Backend


Version 1.0.0 – 02.06.2016
--------------------------

* Erstes Release
