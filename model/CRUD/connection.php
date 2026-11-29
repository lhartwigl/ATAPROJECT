<?php

require_once __DIR__ . "/bd.info.php";

class Connection
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            $dsn = env_value('DB_DSN', '');
            if ($dsn !== '') {
                $user = env_value('DB_USER', '');
                $pass = env_value('DB_PASS', '');
                self::$connection = ($user !== '')
                    ? new PDO($dsn, $user, $pass)
                    : new PDO($dsn);
            } else {
                $info = new info();
                $dsn = sprintf(
                    'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                    $info->getHost(),
                    $info->getPort(),
                    $info->getDatabase()
                );
                self::$connection = new PDO($dsn, $info->getUsername(), $info->getPassword());
            }
            self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        }
        return self::$connection;
    }

    /**
     * Permite injetar uma instância PDO (útil em testes automatizados).
     */
    public static function setConnection(?PDO $pdo): void
    {
        self::$connection = $pdo;
    }
}
