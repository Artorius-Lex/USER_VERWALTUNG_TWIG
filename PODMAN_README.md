Benutzerverwaltungs-Projekt (mit Podman)

Dieses Projekt läuft in einem Container mit Podman.
Die Anwendung basiert auf PHP (Apache) und verwendet Composer-Abhängigkeiten (z. B. Twig).

📦 Voraussetzungen

Installiertes Podman

podman --version

Linux (empfohlen) oder WSL

Projektverzeichnis mit:

Containerfile

composer.json

Quellcode

Podman ist kompatibel mit Docker. Falls du Docker nutzt, ersetze podman einfach durch docker.

🚀 Schnellstart
1️⃣ Image bauen

Im Projektverzeichnis:

podman build -t userverwaltung .

Optional ohne Cache:

podman build --no-cache -t userverwaltung .
2️⃣ Container starten
podman run -d --name userverwaltung -p 8080:80 userverwaltung

Anwendung öffnen:

http://localhost:8080
🛠 Container verwalten
Laufende Container anzeigen
podman ps

Alle Container anzeigen:

podman ps -a
Container stoppen
podman stop userverwaltung
Container neu starten
podman restart userverwaltung
Container löschen
podman rm userverwaltung
🔁 Änderungen am Code

Wenn sich der Code oder Composer-Abhängigkeiten ändern:

podman stop userverwaltung
podman rm userverwaltung
podman build -t userverwaltung .
podman run -d --name userverwaltung -p 8080:80 userverwaltung
📜 Logs & Fehleranalyse

Logs anzeigen:

podman logs userverwaltung

Live-Logs verfolgen:

podman logs -f userverwaltung

Typische Probleme:

Problem	Ursache	Lösung
Port belegt	8080 wird bereits genutzt	Anderen Port wählen (-p 8000:80)
HTTP 500	PHP-Fehler	Logs prüfen
Image nicht gefunden	Image nicht gebaut	podman build ausführen
📂 Composer (optional lokal)

Falls Composer lokal ausgeführt werden soll:

php composer.phar install

Dadurch wird der vendor/-Ordner erstellt, der beim Build ins Image übernommen wird.

📘 Wichtige Podman-Befehle
Aufgabe	Befehl
Image bauen	podman build -t userverwaltung .
Container starten	podman run -d --name userverwaltung -p 8080:80 userverwaltung
Container stoppen	podman stop userverwaltung
Container löschen	podman rm userverwaltung
Logs anzeigen	podman logs userverwaltung
🔐 Hinweis zu Podman

Dieses Projekt nutzt Podman – eine daemonlose Alternative zu Docker.
Podman läuft standardmäßig rootless und benötigt keinen Hintergrunddienst.

✅ Projektstatus

Containerisiert

Composer integriert

Bereit für Deployment oder lokale Entwicklung



-----


# Podman Anleitung für das Benutzerverwaltungs‑Projekt

Dieses Projekt kann mit **Podman** ausgeführt werden. Podman ist ein daemonloser Container-Manager, der die meisten Docker‑Befehle unterstützt. Diese Anleitung erklärt, wie du das Image baust, den Container startest, stoppst und aktualisierst.

---

## Voraussetzungen

- Podman installiert (z. B. `podman --version` zeigt eine Versionsnummer)
- Linux-Umgebung (Podman ist besonders weit verbreitet auf Fedora/Red Hat/Ubuntu)
- Projektverzeichnis: `/home/a/Documents/MEDT/USER_VERWALTUNG`

> Falls du stattdessen `docker` gewohnt bist: Podman ist kompatibel. Ersetze einfach `docker` durch `podman` in den Befehlen.

---

## 1. Image bauen

Die `Containerfile` legt fest, wie das Image erstellt wird. Sie basiert auf `php:8.1-apache` und kopiert deinen Quellcode nach `/var/www/html`.

> **Wichtig:** das Projekt verwendet **Twig** (und eigene PHP-Klassen unter dem Namespace `App\*`), die über Composer installiert und via Autoloader verfügbar gemacht werden.
> 
> Der Docker/Podman-Build führt `composer install` aus und baut automatisch den Autoloader, sofern die `composer.json` eine `autoload`-Sektion (z.B. **classmap** für `src_*.php`) enthält. Ohne gültigen Autoloader bekommst du Laufzeitfehler wie `Class "App\Security\PasswordHasher" not found`.

Wenn du schon lokal Composer ausgeführt hast und einen `vendor/`-Ordner im Projekt besitzt (siehe Abschnitt unten), wird dieser ins Image kopiert und der Build ist schneller.

```bash
cd /home/a/Documents/MEDT/USER_VERWALTUNG
podman build -t userverwaltung .
```

Wenn du bereits ein Image gebaut hattest und jetzt Composer hinzugefügt oder den Code verändert hast, musst du den Container **löschen und neu bauen** (siehe Abschnitt 3). Wenn ein Build wegen fehlender Composer-Klassen fehlschlägt, überprüfe, dass `composer.json` und `composer.lock` vorhanden sind und wiederhole den Build.

- `-t userverwaltung` setzt den Tag (Name) des Images.
- Zum forcieren eines frischen Builds (Cache ignorieren):

```bash
podman build --no-cache -t userverwaltung .
```

---

## 2. Container starten

Sobald das Image vorliegt, kannst du einen Container starten:

```bash
podman run -d --name userverwaltung -p 8080:80 userverwaltung
```

- `-d` startet den Container im Hintergrund (detached).
- `--name userverwaltung` gibt dem Container einen benutzerfreundlichen Namen.
- `-p 8080:80` verbindet Port 8080 deines Hosts mit Port 80 des Containers.

Öffne jetzt `http://localhost:8080` im Browser, um die Seite zu sehen.

Wenn du auf einem anderen Rechner arbeitest, ersetze `localhost` durch die IP-Adresse deiner Maschine.

---

## 3. Container verwalten

Einmal gestartete Container kannst du steuern:

```bash
podman ps                # laufende Container anzeigen
podman ps -a             # alle Container (auch gestoppte)
podman start userverwaltung   # starten/restarten
docker stop userverwaltung    # stoppen
docker restart userverwaltung # neu starten
podman rm userverwaltung      # Container löschen, um ihn neu anzulegen

podman logs -f userverwaltung # Logs verfolgen
```

> Tipp: `podman start` startet einen vorhandenen Container wieder, während `podman run` einen neuen erstellt.

Wenn du Änderungen am Projekt (z. B. neue PHP-Dateien oder neue Composer-Abhängigkeiten) hast, musst du den Container in der Regel neu bauen:

```bash
podman rm userverwaltung           # alten Container entfernen
# Beim Build kann Podman Schritte cachen. Wenn Composer oder PHP-Klassen hinzugefügt wurden, zwinge einen
# frischen Aufbau:
podman build --no-cache -t userverwaltung .   # Image neu erstellen (führt composer install aus)
podman run -d --name userverwaltung -p 8080:80 userverwaltung
```

(Alternativ kannst du den Cache nur für den Composer-Schritt invalidieren, indem du `COPY composer.json composer.lock /var/www/html/`
vor `RUN composer install` in der Containerfile platzierst – so wird `composer install` neu ausgeführt, sobald sich diese Dateien ändern.)

> Alternativ kannst du das Verzeichnis als Volume einbinden (`-v $(pwd):/var/www/html`), dann siehst du Code-Änderungen sofort, brauchst aber lokale Schreibrechte und musst URL‑Rechte bedenken.

---

## 4. Schreibrechte & Cache

Twig benötigt einen beschreibbaren `cache/`-Ordner. Stelle sicher, dass er existiert und der Container (www-data) darauf schreiben kann:

```bash
mkdir -p cache
podman run ... -v $(pwd)/cache:/var/www/html/cache ...
```

oder setze die Rechte lokal:

```bash
chown -R 1000:1000 cache   # Podman rootless verwendet UID 1000
```

---

## 5. Probleme & Fehlersuche

- **Image fehlt**: `Error: name unknown: userverwaltung` → Baue das Image erneut mit `podman build`.
- **Port schon in Benutzung**: Wähle einen anderen Host-Port, z. B. `-p 8000:80`.
- **Fehler im PHP-Code**: Der Container startet zwar, liefert aber einen HTTP 500; schaue mit `podman logs` nach der Fehlermeldung.

---

## 5. Lokale Composer-Installation (optional)

Wenn du Composer noch nicht auf deinem Host installiert hast, kannst du es temporär ins Projekt laden und die Abhängigkeiten selbst installieren. Das ist hilfreich, weil der Container-Build sonst selbst Composer herunterladen und ausführen muss.

```bash
cd /home/a/Documents/MEDT/USER_VERWALTUNG
curl -sS https://getcomposer.org/installer | php
php composer.phar install
```

-Dabei entsteht ein `vendor/`-Ordner im Projekt, in dem Twig und andere Pakete liegen. Dieser Ordner wird automatisch vom nächsten `podman build` in das Image übernommen.

> Hinweis: Das Projekt schreibt bei diesem ersten Lauf ein `composer.lock`, wodurch zukünftige Builds deterministischer werden.

Die restliche Sektion "Ohne Container starten" (jetzt Abschnitt 6) bleibt wie gehabt.

---

## Zusammenfassung

| Aufgabe            | Podman-Befehl                                           |
|--------------------|----------------------------------------------------------|
| Image bauen        | `podman build -t userverwaltung .`                       |
| Container starten  | `podman run -d --name userverwaltung -p 8080:80 userverwaltung` |
| Container stoppen  | `podman stop userverwaltung`                             |
| Container löschen  | `podman rm userverwaltung`                               |
| Logs ansehen       | `podman logs -f userverwaltung`                          |
| Neustarten         | `podman restart userverwaltung`                          |

Mit diesen Schritten hast du eine zuverlässige Umgebung, die du jederzeit stoppen, starten und aktualisieren kannst – alles mit Podman. Viel Erfolg! 🎉