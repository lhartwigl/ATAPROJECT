<?php

class info
{
    private $username = "bancodedados";
    private $password = "bancodedados";
    private $database = "ata";
    private $host = "localhost";

    public function getUsername()
    {
        return $this->username;
    }
    public function getPassword()
    {
        return $this->password;
    }
    public function getDatabase()
    {
        return $this->database;
    }
    public function getHost()
    {
        return $this->host;
    }
}
