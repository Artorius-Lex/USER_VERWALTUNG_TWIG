<?php
/**
 * admin.php - Admin-Verwaltungsseite für alle Benutzer
 * 
 * Dieser Script:
 * 1. Prüft, ob der Benutzer angemeldet ist und Admin-Rechte hat
 * 2. Zeigt alle registrierten Benutzer in einer Tabelle
 * 3. Erlaubt dem Admin, Benutzer zu aktivieren/deaktivieren
 * 4. Erlaubt dem Admin, Admin-Rechte zu vergeben/entziehen
 */

// Session starten
session_start();

// Autoloader laden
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

// Twig-Loader und Environment initialisieren
$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/templates');
$twig = new \Twig\Environment($loader, [
    'cache' => __DIR__ . '/cache',
]);

// Lokale Klassen einbinden
if (!class_exists('App\\Database\\Database') && file_exists(__DIR__ . '/src_Database_Database.php')) {
    require_once __DIR__ . '/src_Database_Database.php';
}
use App\Database\Database;

// Menü-Elemente definieren
$menuelements = [
    (object) ['link' => '/index.php', 'caption' => 'Start'],
    (object) ['link' => '/login.php', 'caption' => 'Anmelden'],
    (object) ['link' => '/register.php', 'caption' => 'Registrieren'],
    (object) ['link' => '/admin_activate.php', 'caption' => 'Admin'],
    (object) ['link' => '/logout.php', 'caption' => 'Abmelden'],
];

// Prüfe, ob Benutzer angemeldet ist
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Prüfe, ob Benutzer Admin ist
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] === false) {
    die("Zugriff verweigert: Sie sind kein Administrator.");
}

// ===== ALLE BENUTZER AUS DB LADEN =====
$pdo = Database::getConnection();
$stmt = $pdo->query('SELECT id, username, email, is_active AS isActive, is_admin AS isAdmin, created_at AS createdAt FROM users ORDER BY id');
$users = $stmt->fetchAll();

// Render mit Twig
echo $twig->render('admin_activate.html.twig', [
    'title' => 'Admin Dashboard',
    'users' => $users,
    'menuelements' => $menuelements
]);
?>