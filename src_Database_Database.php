<?php
/**
 * Database - Einfache PDO-Verbindungsklasse
 *
 * Liest die Verbindungsdaten aus Umgebungsvariablen (gesetzt in docker-compose.yml).
 * Stellt eine einzelne PDO-Instanz bereit (Singleton-artig pro Request).
 */

namespace App\Database;

class Database
{
    private static ?\PDO $pdo = null;

    /**
     * Gibt eine PDO-Verbindung zur MariaDB zurück.
     * Wartet bis zu 30 Sekunden, falls die DB noch startet.
     */
    public static function getConnection(): \PDO
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $host = getenv('DB_HOST') ?: 'db';
        $port = getenv('DB_PORT') ?: '3306';
        $name = getenv('DB_NAME') ?: 'userverwaltung';
        $user = getenv('DB_USER') ?: 'appuser';
        $pass = getenv('DB_PASS') ?: 'apppass';

        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";

        // Retry-Schleife: DB-Container braucht evtl. ein paar Sekunden
        $maxRetries = 10;
        $lastException = null;
        for ($i = 0; $i < $maxRetries; $i++) {
            try {
                self::$pdo = new \PDO($dsn, $user, $pass, [
                    \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                    \PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
                return self::$pdo;
            } catch (\PDOException $e) {
                $lastException = $e;
                sleep(3);
            }
        }

        throw new \RuntimeException(
            "Datenbankverbindung fehlgeschlagen nach {$maxRetries} Versuchen: " . $lastException->getMessage()
        );
    }
}
