# Twig Template-Engine - Erklärung und Verwendung

## Was ist Twig?

Twig ist eine moderne **Template-Engine für PHP**, die es ermöglicht, HTML-Inhalte dynamisch zu generieren. Statt direkt PHP-Code in HTML zu mischen, verwendet Twig eine saubere, lesbare Syntax. Das macht den Code wartbarer und sicherer.

**Vorteil:** PHP-Backend ist getrennt von der HTML-Präsentation (Separation of Concerns).

---

## Die Twig-Architektur in diesem Projekt

### 1. PHP-Dateien (Backend-Logik)
Die PHP-Dateien (`public_register.php`, `public_login.php`, etc.) sind für:
- Datenverarbeitung (Formulareingaben)
- Geschäftslogik (Validierung, Passwort-Hashing)
- Datenbankoperationen (Benutzer speichern/laden)
- **Twig initialisieren und rendern**

### 2. Twig-Dateien (HTML-Templates)
Die `.twig` Dateien in `templates/` sind für:
- HTML-Struktur
- Dynamische Inhalts-Anzeige
- Conditionals und Schleifen (mit Twig-Syntax)

---

## Twig in PHP einbinden - Schritt für Schritt

### Schritt 1: Autoloader laden
```php
require_once __DIR__ . '/vendor/autoload.php';
```
Dies lädt die Twig-Bibliothek und alle anderen Composer-Pakete.

### Schritt 2: Twig Environment konfigurieren
```php
$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/templates');
$twig = new \Twig\Environment($loader, [
    'cache' => __DIR__ . '/cache',
]);
```

**Was passiert hier?**
- `FilesystemLoader`: Sagt Twig, wo die `.twig` Dateien zu finden sind (Ordner `templates/`)
- `$twig`: Das Environment-Objekt, das die Templates rendert
- `'cache'`: Twig speichert kompilierte Templates für bessere Performance

### Schritt 3: Daten vorbereiten
```php
$menuelements = [
    (object) ['link' => '/index.php', 'caption' => 'Start'],
    (object) ['link' => '/login.php', 'caption' => 'Anmelden'],
];

$error = "Benutzername ungültig";
```

Diese Daten werden später an die Templates übergeben.

### Schritt 4: Template rendern und ausgeben
```php
echo $twig->render('login.html.twig', [
    'title' => 'Anmelden',
    'error' => $error,
    'menuelements' => $menuelements
]);
```

**Was passiert hier?**
- `render()`: Lade eine `.twig` Datei
- Der zweite Parameter ist ein Array mit allen Daten, die das Template benötigt
- `echo`: Die gerendertem HTML wird zum Browser gesendet

---

## Twig Template-Syntax erklärt

### 1. Variablen ausgeben: `{{ }}`

**In PHP vorbereitet:**
```php
$title = "Anmelden";
```

**In Twig dargestellt:**
```twig
<h1>{{ title }}</h1>
```

**Ergebnis im Browser:**
```html
<h1>Anmelden</h1>
```

### 2. Conditionals (If-Statements): `{% %}`

**In PHP:**
```php
$error = "Passwort ungültig";
```

**In Twig:**
```twig
{% if error %}
    <div class="error">{{ error }}</div>
{% endif %}
```

**Logik:**
- Wenn `$error` nicht leer ist → zeige die Error-Box
- Sonst → zeige nichts

### 3. Schleifen: `{% for %}`

**In PHP vorbereitet:**
```php
$menuelements = [
    (object) ['link' => '/index.php', 'caption' => 'Start'],
    (object) ['link' => '/login.php', 'caption' => 'Anmelden'],
    (object) ['link' => '/register.php', 'caption' => 'Registrieren'],
];
```

**In Twig dargestellt:**
```twig
{% for menuelement in menuelements %}
    <a href="{{ menuelement.link }}">{{ menuelement.caption }}</a>
{% endfor %}
```

**Ergebnis im Browser:**
```html
<a href="/index.php">Start</a>
<a href="/login.php">Anmelden</a>
<a href="/register.php">Registrieren</a>
```

### 4. Template-Vererbung: `{% extends %}`

**base.html.twig** (Basis-Template):
```twig
<!DOCTYPE html>
<html>
<head>
    <title>{% block title %}Benutzerverwaltung{% endblock %}</title>
</head>
<body>
    <nav>Navigation hier</nav>
    
    <div class="container">
        {% block content %}{% endblock %}
    </div>
</body>
</html>
```

**login.html.twig** (Kind-Template):
```twig
{% extends 'base.html.twig' %}

{% block content %}
    <h1>Anmelden</h1>
    <form>...</form>
{% endblock %}
```

**Ergebnis:**
- HTML-Struktur kommt aus `base.html.twig`
- Der Content-Block wird durch `login.html.twig` ersetzt
- Keine Code-Wiederholung!

---

## Unser Projekt-Strukturen erklärt

### Beispiel: Login-Seite

**1. PHP-Datei: `public_login.php`**
```php
<?php
session_start();

// Autoloader + Twig
$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/templates');
$twig = new \Twig\Environment($loader, ['cache' => __DIR__ . '/cache']);

// Menuelements
$menuelements = [
    (object) ['link' => '/index.php', 'caption' => 'Start'],
    // ... weitere Links
];

// Fehler-Variable initialisieren
$error = null;

// POST-Daten verarbeiten
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validierung
    if (empty($username) || empty($password)) {
        $error = "Benutzername und Passwort sind erforderlich.";
    } else {
        // Benutzer prüfen, einloggen, etc.
        // ...
    }
}

// Template rendern
echo $twig->render('login.html.twig', [
    'title' => 'Anmelden',
    'error' => $error,
    'menuelements' => $menuelements
]);
?>
```

**Aufgaben der PHP-Datei:**
- ✅ Formulareingaben annehmen
- ✅ Daten validieren
- ✅ Benutzer abfragen/prüfen
- ✅ Session speichern
- ✅ Twig konfigurieren und rendern

**2. Twig-Datei: `templates/login.html.twig`**
```twig
{% extends 'base.html.twig' %}

{% block content %}
    <h1>Anmelden</h1>

    {% if error %}
        <div class="error">{{ error }}</div>
    {% endif %}

    <form method="POST" action="/login.php">
        <div class="form-group">
            <label for="username">Benutzername</label>
            <input id="username" name="username" type="text" required>
        </div>
        <div class="form-group">
            <label for="password">Passwort</label>
            <input id="password" name="password" type="password" required>
        </div>
        <button type="submit">Anmelden</button>
    </form>
{% endblock %}
```

**Aufgaben der Twig-Datei:**
- ✅ HTML-Struktur definieren
- ✅ Base-Template erben
- ✅ Fehler-Meldung anzeigen
- ✅ Formular darstellen

**3. Base-Template: `templates/base.html.twig`**
```twig
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>{{ title | default('Benutzerverwaltung') }}</title>
    <style>
        /* CSS hier */
    </style>
</head>
<body>
    <nav>
        <h1>Benutzerverwaltung</h1>
        <div class="nav-container">
            {% for menuelement in menuelements %}
                <a href="{{ menuelement.link }}">{{ menuelement.caption }}</a>
            {% endfor %}
        </div>
    </nav>

    <div class="container">
        {% block content %}{% endblock %}
    </div>
</body>
</html>
```

**Aufgaben des Base-Templates:**
- ✅ HTML-Grundstruktur (DOCTYPE, head, body)
- ✅ Navigation dynamisch aus Array generieren
- ✅ CSS einbinden
- ✅ Platzhalter für Inhalte bereitstellen

---

## Twig Filter erklärt

### `default` Filter
```twig
<title>{{ title | default('Benutzerverwaltung') }}</title>
```
- Wenn `title` nicht definiert ist → zeige `'Benutzerverwaltung'`

### `escape` Filter (automatisch bei `{{ }}`)
```twig
{{ message }}
```
- Converts `<script>` zu `&lt;script&gt;` (XSS-Schutz)
- Dies ist automatisch aktiviert für Sicherheit

---

## Die komplette Daten-Flusses

```
1. Browser sendet Formular
   ↓
2. PHP-Datei (public_login.php) empfängt POST-Daten
   ↓
3. PHP validiert und verarbeitet
   ↓
4. PHP speichert Ergebnis in Variablen ($error, $success, etc.)
   ↓
5. PHP ruft Twig auf: $twig->render('login.html.twig', [...])
   ↓
6. Twig ersetzt {{ }} und {% %} mit echten Werten
   ↓
7. Twig gibt HTML zurück
   ↓
8. PHP echos das HTML: echo $twig->render(...)
   ↓
9. Browser erhält HTML und zeigt es dem Benutzer
```

---

## Best Practices in unserem Projekt

### ✅ Gut: Separation of Concerns
```php
// PHP: Nur Logik
$error = validateUser($username, $password);

// Twig: Nur Präsentation
{% if error %}
    <div class="error">{{ error }}</div>
{% endif %}
```

### ✅ Gut: Konsistente Menuelements
Alle PHP-Dateien definieren `$menuelements` gleich:
```php
$menuelements = [
    (object) ['link' => '/index.php', 'caption' => 'Start'],
    (object) ['link' => '/login.php', 'caption' => 'Anmelden'],
    // ...
];
```

Twig verwendet sie überall gleich:
```twig
{% for menuelement in menuelements %}
    <a href="{{ menuelement.link }}">{{ menuelement.caption }}</a>
{% endfor %}
```

### ✅ Gut: Template-Vererbung
Alle Seiten erben von `base.html.twig`:
- CSS nur 1x definiert
- Navigation nur 1x definiert
- Änderungen wirken überall

---

## Zusammenfassung: Was macht Twig?

| Aufgabe | Lösung |
|---------|--------|
| **PHP-Code vom HTML trennen** | Twig-Syntax `{{ }}` statt `<?php ?>` |
| **Daten dynamisch einfügen** | `{{ variable }}` statt `<?php echo $variable; ?>` |
| **Conditionals sauber machen** | `{% if %}` statt `<?php if () { ?>` |
| **Schleifen vereinfachen** | `{% for %}` statt `<?php foreach () { ?>` |
| **Code-Wiederholung vermeiden** | `{% extends %}` für Template-Vererbung |
| **Sicherheit erhöhen** | Automatisches Escaping von XSS-Angriffen |
| **Performance** | Cache kompilierter Templates |

---

## Dateien in diesem Projekt

| Datei | Typ | Aufgabe |
|-------|-----|---------|
| `public_register.php` | PHP | Registrierung abwickeln |
| `public_login.php` | PHP | Login abwickeln |
| `public_index.php` | PHP | Startseite zeigen |
| `public_admin.php` | PHP | Admin-Panel zeigen |
| `admin_activate.php` | PHP | Benutzer aktivieren |
| `templates/base.html.twig` | Twig | Basis-Layout |
| `templates/register.html.twig` | Twig | Registrierungsformular |
| `templates/login.html.twig` | Twig | Login-Formular |
| `templates/index.html.twig` | Twig | Startseite |
| `templates/admin_activate.html.twig` | Twig | Admin-Benutzer-Tabelle |

---

## Häufige Twig-Befehle Referenz

```twig
{# Kommentar #}
{{ variable }}                          {# Variable ausgeben #}
{{ variable | filter }}                 {# Filter anwenden #}
{{ variable | default('fallback') }}    {# Default-Wert #}

{% if condition %}...{% endif %}        {# If-Statement #}
{% for item in items %}...{% endfor %}  {# Schleife #}
{% extends "base.html.twig" %}          {# Template erben #}
{% block name %}...{% endblock %}       {# Content-Block #}
```

---

## Fehlersuche

### Template nicht gefunden?
```
Error: Unable to find template "login.html.twig"
```
→ Prüfe: Ist die Datei in `templates/` vorhanden?

### Variable undefined?
```
Variable "error" does not exist
```
→ Prüfe: Hat die PHP-Datei die Variable mit `render()` übergeben?

### PHP-Syntax im Template?
```twig
❌ <?php echo $variable; ?>    {# Falsch in Twig! #}
✅ {{ variable }}               {# Richtig in Twig! #}
```

---

Diese Dokumentation erklärt, wie Twig in diesem Projekt zusammenarbeitet! 🎯
