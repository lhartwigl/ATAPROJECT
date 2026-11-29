<?php

require_once __DIR__ . "/connection.php";

class Temp_crud
{
    public function insert($numero_ringue, $mim, $sec, $running, $categoria, $remaining_seconds = null, $started_at = null)
    {
        $remaining = $remaining_seconds ?? (((int)$mim * 60) + (int)$sec);
        $sql = 'INSERT INTO tempo_lutas (numero_ringue, mim, sec, running, categoria, remaining_seconds, started_at) VALUES (?, ?, ?, ?, ?, ?, ?)';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $numero_ringue);
        $stmt->bindValue(2, $mim);
        $stmt->bindValue(3, $sec);
        $stmt->bindValue(4, $running);
        $stmt->bindValue(5, $categoria);
        $stmt->bindValue(6, $remaining);
        $stmt->bindValue(7, $started_at);
        $stmt->execute();
    }

    public function insert_chave($numero_ringue, $mim, $sec, $running, $categoria, $chave, $remaining_seconds = null, $started_at = null)
    {
        $remaining = $remaining_seconds ?? (((int)$mim * 60) + (int)$sec);
        $sql = 'INSERT INTO tempo_lutas (numero_ringue, mim, sec, running, categoria, chave, remaining_seconds, started_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $numero_ringue);
        $stmt->bindValue(2, $mim);
        $stmt->bindValue(3, $sec);
        $stmt->bindValue(4, $running);
        $stmt->bindValue(5, $categoria);
        $stmt->bindValue(6, $chave);
        $stmt->bindValue(7, $remaining);
        $stmt->bindValue(8, $started_at);
        $stmt->execute();
    }

    public function delete($numero_ringue)
    {
        $sql = 'DELETE FROM tempo_lutas WHERE numero_ringue = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $numero_ringue);
        $stmt->execute();
    }

    public function read_one($numero_ringue)
    {
        $sql = 'SELECT * FROM tempo_lutas WHERE numero_ringue = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $numero_ringue);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function update($mim, $sec, $running, $categoria, $numero_ringue, $remaining_seconds = null, $started_at = null)
    {
        $remaining = $remaining_seconds ?? (((int)$mim * 60) + (int)$sec);
        $sql = 'UPDATE tempo_lutas SET mim = ?, sec = ?, running = ?, categoria = ?, remaining_seconds = ?, started_at = ? WHERE numero_ringue = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $mim);
        $stmt->bindValue(2, $sec);
        $stmt->bindValue(3, $running);
        $stmt->bindValue(4, $categoria);
        $stmt->bindValue(5, $remaining);
        $stmt->bindValue(6, $started_at);
        $stmt->bindValue(7, $numero_ringue);
        $stmt->execute();
    }

    public function up_timer_state($mim, $sec, $running, $remaining_seconds, $started_at, $numero_ringue)
    {
        $sql = 'UPDATE tempo_lutas SET mim = ?, sec = ?, running = ?, remaining_seconds = ?, started_at = ? WHERE numero_ringue = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $mim);
        $stmt->bindValue(2, $sec);
        $stmt->bindValue(3, $running);
        $stmt->bindValue(4, $remaining_seconds);
        $stmt->bindValue(5, $started_at);
        $stmt->bindValue(6, $numero_ringue);
        $stmt->execute();
    }

    public function up_chave($chave, $numero_ringue)
    {
        $sql = 'UPDATE tempo_lutas SET chave = ? WHERE numero_ringue = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $chave);
        $stmt->bindValue(2, $numero_ringue);
        $stmt->execute();
    }

    public function up_running($running, $numero_ringue)
    {
        $sql = 'UPDATE tempo_lutas SET running = ? WHERE numero_ringue = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $running);
        $stmt->bindValue(2, $numero_ringue);
        $stmt->execute();
    }

    public function up_categoria($categoria, $numero_ringue)
    {
        $sql = 'UPDATE tempo_lutas SET categoria = ? WHERE numero_ringue = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $categoria);
        $stmt->bindValue(2, $numero_ringue);
        $stmt->execute();
    }
}
