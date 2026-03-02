<?php
/**
 * index.php - Startseite der Anwendung
 * 
 * Diese Seite:
 * 1. Prüft, ob ein Benutzer angemeldet ist
 * 2. Zeigt Navigation mit Benutzername oder Anmeldebutton
 * 3. Leitet Admins zum Dashboard weiter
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

// Menü-Elemente definieren
$menuelements = [
    (object) ['link' => '/index.php', 'caption' => 'Start'],
    (object) ['link' => '/login.php', 'caption' => 'Anmelden'],
    (object) ['link' => '/register.php', 'caption' => 'Registrieren'],
    (object) ['link' => '/admin_activate.php', 'caption' => 'Admin'],
    (object) ['link' => '/logout.php', 'caption' => 'Abmelden'],
];

// Prüfe, ob Benutzer angemeldet ist
$isLoggedIn = isset($_SESSION['user_id']);
$username = $_SESSION['username'] ?? '';
$isAdmin = $_SESSION['is_admin'] ?? false;

// Render mit Twig
echo $twig->render('index.html.twig', [
    'title' => 'Startseite',
    'isLoggedIn' => $isLoggedIn,
    'username' => $username,
    'isAdmin' => $isAdmin,
    'menuelements' => $menuelements
]);
?>