<?php
/**
 * admin_activate.php - Einfache Admin-Seite zum Aktivieren von Benutzern
 * 
 * Dieser Script:
 * 1. Zeigt alle registrierten Benutzer in einer Tabelle
 * 2. Erlaubt dem Admin, Benutzer zu aktivieren
 */

// Autoloader laden
$vendor1 = __DIR__ . '/../vendor/autoload.php';
$vendor2 = __DIR__ . '/vendor/autoload.php';
if (file_exists($vendor1)) {
    require_once $vendor1;
} elseif (file_exists($vendor2)) {
    require_once $vendor2;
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

// Benutzer-Daten aus DB laden
$pdo = Database::getConnection();

// Benutzer aktivieren
$id = isset($_GET['id']) ? intval($_GET['id']) : null;
$action = $_GET['action'] ?? null;

if ($id && $action === 'activate') {
    $stmt = $pdo->prepare('UPDATE users SET is_active = 1 WHERE id = :id');
    $stmt->execute(['id' => $id]);
    header('Location: admin_activate.php');
    exit;
}

$stmt = $pdo->query('SELECT id, username, email, is_active AS isActive, is_admin AS isAdmin, created_at AS createdAt FROM users ORDER BY id');
$users = $stmt->fetchAll();

// Render mit Twig
echo $twig->render('admin_activate.html.twig', [
    'title' => 'Benutzerverwaltung',
    'users' => $users,
    'menuelements' => $menuelements
]);
?>
