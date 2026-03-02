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

// Menü-Elemente definieren
$menuelements = [
    (object) ['link' => '/index.php', 'caption' => 'Start'],
    (object) ['link' => '/login.php', 'caption' => 'Anmelden'],
    (object) ['link' => '/register.php', 'caption' => 'Registrieren'],
    (object) ['link' => '/admin_activate.php', 'caption' => 'Admin'],
    (object) ['link' => '/logout.php', 'caption' => 'Abmelden'],
];

// Benutzer-Daten laden
$usersFile = __DIR__ . '/data/users.json';
$users = [];
if (file_exists($usersFile)) {
    $json = file_get_contents($usersFile);
    $users = json_decode($json, true) ?: [];
}

// Benutzer aktivieren
$id = isset($_GET['id']) ? intval($_GET['id']) : null;
$action = $_GET['action'] ?? null;

if ($id && $action === 'activate') {
    foreach ($users as &$u) {
        if (isset($u['id']) && intval($u['id']) === $id) {
            $u['isActive'] = true;
            file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);
            header('Location: admin_activate.php');
            exit;
        }
    }
}

// Render mit Twig
echo $twig->render('admin_activate.html.twig', [
    'title' => 'Benutzerverwaltung',
    'users' => $users,
    'menuelements' => $menuelements
]);
?>
