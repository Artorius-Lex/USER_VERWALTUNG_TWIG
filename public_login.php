<?php
/**
 * login.php - Verarbeitet die Benutzeranmeldung
 * 
 * Dieser Script:
 * 1. Empfängt Benutzernamen und Passwort aus dem Formular
 * 2. Sucht den Benutzer in der Datenbank
 * 3. Verifiziert das Passwort gegen den Hash
 * 4. Speichert die Benutzer-ID in der Session
 * 5. Prüft, ob der Benutzer aktiv ist
 */

// Session starten (um $_SESSION zu verwenden)
session_start();

// Autoloader laden (prüfe zwei mögliche Pfade)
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

use App\Security\PasswordHasher;

// Lokale Klassen einbinden falls Autoloader sie nicht kennt
if (!class_exists('App\\Security\\PasswordHasher') && file_exists(__DIR__ . '/src_Security_PasswordHasher.php')) {
    require_once __DIR__ . '/src_Security_PasswordHasher.php';
}
if (!class_exists('App\\Database\\Database') && file_exists(__DIR__ . '/src_Database_Database.php')) {
    require_once __DIR__ . '/src_Database_Database.php';
}

use App\Database\Database;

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

// Nur POST-Requests verarbeiten
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Eingaben erhalten und bereinigen
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validierung
    if (empty($username) || empty($password)) {
        $error = "Benutzername und Passwort sind erforderlich.";
    } else {
        try {
            // Benutzer aus Datenbank laden (MariaDB via PDO)
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :username LIMIT 1');
            $stmt->execute(['username' => $username]);
            $userArr = $stmt->fetch();

            if (empty($userArr)) {
                $error = "Benutzername oder Passwort ungültig.";
            } else {
                // Wrap array into an object with expected methods
                $user = new class($userArr) {
                    private $d;
                    public function __construct($d) { $this->d = $d; }
                    public function isActive() { return !empty($this->d['is_active']); }
                    public function getPassword() { return $this->d['password'] ?? null; }
                    public function getSalt() { return $this->d['salt'] ?? null; }
                    public function getId() { return $this->d['id'] ?? null; }
                    public function getUsername() { return $this->d['username'] ?? null; }
                    public function isAdmin() { return !empty($this->d['is_admin']); }
                };

                if (!$user->isActive()) {
                    $error = "Dieses Konto ist nicht aktiviert. Bitte warten Sie auf die Aktivierung durch einen Administrator.";
                } elseif (!PasswordHasher::verifyPassword($password, $user->getPassword(), $user->getSalt())) {
                    $error = "Benutzername oder Passwort ungültig.";
                } else {
                    $_SESSION['user_id'] = $user->getId();
                    $_SESSION['username'] = $user->getUsername();
                    $_SESSION['is_admin'] = $user->isAdmin();
                    header('Location: index.php');
                    exit();
                }
            }

        } catch (\Exception $e) {
            $error = "Fehler bei der Anmeldung: " . $e->getMessage();
        }
    }
}

// Render mit Twig
echo $twig->render('login.html.twig', [
    'title' => 'Anmelden',
    'error' => $error,
    'menuelements' => $menuelements
]);
exit;