<?php
/**
 * register.php - Verarbeitet die Benutzerregistrierung
 * 
 * Dieser Script:
 * 1. Empfängt die Registrierungsdaten aus dem Formular
 * 2. Validiert die Eingaben
 * 3. Hasht das Passwort mit einem Salt
 * 4. Speichert den Benutzer in der Datenbank (isActive=false)
 */

// Autoloader für Klassen laden (prüfe mehrere Pfade)
$vendor1 = __DIR__ . '/../vendor/autoload.php';
$vendor2 = __DIR__ . '/vendor/autoload.php';
if (file_exists($vendor1)) {
    require_once $vendor1;
} elseif (file_exists($vendor2)) {
    require_once $vendor2;
} else {
    http_response_code(500);
    echo 'Autoloader nicht gefunden. Bitte Composer ausführen oder den `vendor`-Ordner bereitstellen.';
    exit;
}

// Falls Composer-Autoloader keine Projektklassen liefert, lokale Dateien einbinden
if (!class_exists('App\\Security\\PasswordHasher') && file_exists(__DIR__ . '/src_Security_PasswordHasher.php')) {
    require_once __DIR__ . '/src_Security_PasswordHasher.php';
}
if (!class_exists('App\\Entity\\User') && file_exists(__DIR__ . '/src_Entity_User.php')) {
    require_once __DIR__ . '/src_Entity_User.php';
}

use App\Entity\User;
use App\Security\PasswordHasher;

// Twig-Loader und Environment initialisieren
$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/templates');
$twig = new \Twig\Environment($loader, [
    'cache' => __DIR__ . '/cache',
]);

// Menü-Elemente definieren
$menuelements = [
    (object) ['link' => '/index.php', 'caption' => 'Start'],
    (object) ['link' => '/login.php', 'caption' => 'Anmelden'],
    (object) ['link' => '/register.php', 'caption' => 'Registrieren'],
    (object) ['link' => '/admin_activate.php', 'caption' => 'Admin'],
    (object) ['link' => '/logout.php', 'caption' => 'Abmelden'],
];

// Fehler und Erfolgsmeldungen initialisieren
$error = null;
$success = null;

// Nur POST-Requests verarbeiten (Formulare verwenden POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Eingabedaten abrufen und Whitespace entfernen
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    // ===== VALIDIERUNG =====
    
    // Sind alle Felder gefüllt?
    if (empty($username) || empty($email) || empty($password) || empty($passwordConfirm)) {
        $error = "Bitte füllen Sie alle Felder aus.";
    }
    // Passwörter stimmen überein?
    elseif ($password !== $passwordConfirm) {
        $error = "Die Passwörter stimmen nicht überein.";
    }
    // Benutzername lang genug?
    elseif (strlen($username) < 3) {
        $error = "Der Benutzername muss mindestens 3 Zeichen lang sein.";
    }
    // Passwort lang genug?
    elseif (strlen($password) < 6) {
        $error = "Das Passwort muss mindestens 6 Zeichen lang sein.";
    }
    // E-Mail Format korrekt?
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Bitte geben Sie eine gültige E-Mail-Adresse ein.";
    }
    // Keine Fehler gefunden - Benutzer erstellen
    else {
        try {
            // Doctrine EntityManager laden (später in echter Symfony-App)
            // Hier verwenden wir direkte Datenbankverbindung
            
            // 1. Salt generieren
            $salt = PasswordHasher::generateSalt();
            
            // 2. Passwort mit Salt hashen
            $hashedPassword = PasswordHasher::hashPassword($password, $salt);
            
            // 3. Neue User-Entity erstellen
            $user = new User();
            $user->setUsername($username);
            $user->setEmail($email);
            $user->setPassword($hashedPassword);
            $user->setSalt($salt);
            $user->setIsActive(false);  // Standardmäßig inaktiv
            $user->setIsAdmin(false);   // Standardmäßig kein Admin
            $user->setCreatedAt(new \DateTimeImmutable());
            
            // 4. In Datei speichern (einfache JSON-basierte Speicherung)
            $dataDir = __DIR__ . '/data';
            if (!is_dir($dataDir)) {
                mkdir($dataDir, 0755, true);
            }
            $usersFile = $dataDir . '/users.json';

            $users = [];
            if (file_exists($usersFile)) {
                $json = file_get_contents($usersFile);
                $users = json_decode($json, true) ?: [];
            }

            // einfache Auto-Increment ID
            $nextId = 1;
            foreach ($users as $u) {
                if (!empty($u['id']) && $u['id'] >= $nextId) {
                    $nextId = $u['id'] + 1;
                }
            }

            $userData = [
                'id' => $nextId,
                'username' => $username,
                'email' => $email,
                'password' => $hashedPassword,
                'salt' => $salt,
                'isActive' => false,
                'isAdmin' => false,
                'createdAt' => (new \DateTimeImmutable())->format(DATE_ATOM),
            ];

            $users[] = $userData;
            file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);

            // Erfolgreiche Registrierung
            $success = "Registrierung erfolgreich! Ihr Konto muss noch von einem Administrator aktiviert werden.";

        } catch (\Exception $e) {
            $error = "Fehler bei der Registrierung: " . $e->getMessage();
        }
    }
}

// Render mit Twig
$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/templates');
$twig = new \Twig\Environment($loader, [
    'cache' => __DIR__ . '/cache',
]);
echo $twig->render('register.html.twig', [
    'title' => 'Registrieren',
    'error' => $error, 
    'success' => $success,
    'menuelements' => $menuelements
]);
exit;

// Fallback minimal HTML
?>
<!doctype html>
<html lang="de">
<head><meta charset="utf-8"><title>Registrierung</title></head>
<body>
  <h1>Registrierung</h1>
  <?php if ($error): ?><div style="color:red"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
  <?php if ($success): ?><div style="color:green"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
  <form method="POST" action="register.php">
    <label>Benutzername <input name="username" required></label><br>
    <label>E-Mail <input name="email" type="email" required></label><br>
    <label>Passwort <input name="password" type="password" required></label><br>
    <label>Passwort bestätigen <input name="password_confirm" type="password" required></label><br>
    <button type="submit">Registrieren</button>
  </form>
</body>
</html>