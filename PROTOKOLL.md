# Protokoll: Integration von Twig & Templates

Änderungen:

- `composer.json` hinzugefügt mit Abhängigkeit `twig/twig`.
- Templates unter `templates/` erstellt: `base.html.twig`, `login.html.twig`, `register.html.twig`.
- `public_login.php` und `public_register.php` so angepasst, dass Twig verwendet wird (Fallback: minimaler HTML-Output, falls Twig nicht installiert).
- `vendor/autoload.php` (leichter Autoloader) bleibt als Fallback erhalten.
- `admin_activate.php` für Aktivierung wurde bereits vorher hinzugefügt.

Anleitung (lokal) zum Installieren der Abhängigkeiten und Push zu GitHub Classroom:

1. Abhängigkeiten installieren (Composer über Podman):

```bash
cd ~/Documents/MEDT/USER_VERWALTUNG
podman run --rm -v "$(pwd)":/app -w /app docker.io/composer:2.6 composer install --no-interaction
```

2. Prüfen, ob `vendor` existiert und Twig installiert ist:

```bash
ls -la vendor
php -r "echo class_exists('\\Twig\\Environment') ? 'twig OK' : 'twig missing';"
```

3. Tests:

- Öffne http://localhost:8080/register.php und erstelle einen Benutzer.
- Öffne http://localhost:8080/admin_activate.php und aktiviere den Benutzer.
- Melde dich unter http://localhost:8080/login.php an.

4. Git & GitHub Classroom:

- Initialisiere Repo (falls noch nicht geschehen):

```bash
cd ~/Documents/MEDT/USER_VERWALTUNG
git init
git add .
git commit -m "Add Twig templates and integrate login/register"
# Füge das remote-Repository hinzu, das du von GitHub Classroom bekommst
git remote add origin <URL_ZU_DEINEM_REPO>
git branch -M main
git push -u origin main
```

Hinweis: Der GitHub Classroom-Link in der Aufgabenstellung generiert normalerweise für dich ein Repository. Ersetze `<URL_ZU_DEINEM_REPO>` durch die Remote-URL, die du von Classroom bekommst.

Wenn du möchtest, kann ich die Composer-Installation hier ausführen und die Ergebnisse prüfen (ich kann das `podman`-Kommando ausführen). Danach zeige ich dir die Commit-/Push-Befehle, falls du willst.
