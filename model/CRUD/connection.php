<?php

require_once "bd.info.php";

class Connection
{
    private static $connection;

    public static function getConnection()
    {
        $info = new info();

        if (!isset(self::$connection)) {
            self::$connection = new PDO('mysql:host=' . $info->getHost() . ';dbname=' . $info->getDatabase() . ';charset=utf8', $info->getUsername(), $info->getPassword());
            self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        return self::$connection;
    }
}
