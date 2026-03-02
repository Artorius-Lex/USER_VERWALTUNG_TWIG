-- Datenbank-Schema für Benutzerverwaltung
-- Wird automatisch beim ersten Start des MariaDB-Containers ausgeführt

CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(100) NOT NULL UNIQUE,
    email       VARCHAR(255) NOT NULL,
    password    VARCHAR(255) NOT NULL,
    salt        VARCHAR(255) NOT NULL,
    is_active   TINYINT(1)   NOT NULL DEFAULT 0,
    is_admin    TINYINT(1)   NOT NULL DEFAULT 0,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
