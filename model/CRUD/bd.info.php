<?php

require_once __DIR__ . "/../helpers.php";

class info
{
    private string $username;
    private string $password;
    private string $database;
    private string $host;
    private string $port;

    public function __construct()
    {
        $this->host = env_value('DB_HOST', 'localhost');
        $this->port = env_value('DB_PORT', '3306');
        $this->database = env_value('DB_NAME', 'ata');
        $this->username = env_value('DB_USER', 'bancodedados');
        $this->password = env_value('DB_PASS', 'bancodedados');
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getDatabase(): string
    {
        return $this->database;
    }

    public function getHost(): string
    {
        return $this->host;
    }

    public function getPort(): string
    {
        return $this->port;
    }
}
