<?php

require_once "connection.php";

class Temp_crud
{

    function insert($numero_ringue, $mim, $sec, $running, $categoria)
    {
        $sql = 'INSERT INTO tempo_lutas (numero_ringue, mim, sec, running, categoria) VALUES (?, ?, ?, ?, ?)';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $numero_ringue);
        $stmt->bindValue(2, $mim);
        $stmt->bindValue(3, $sec);
        $stmt->bindValue(4, $running);
        $stmt->bindValue(5, $categoria);
        $stmt->execute();
    }

    function insert_chave($numero_ringue, $mim, $sec, $running, $categoria, $chave)
    {
        $sql = 'INSERT INTO tempo_lutas (numero_ringue, mim, sec, running, categoria, chave) VALUES (?, ?, ?, ?, ?, ?)';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $numero_ringue);
        $stmt->bindValue(2, $mim);
        $stmt->bindValue(3, $sec);
        $stmt->bindValue(4, $running);
        $stmt->bindValue(5, $categoria);
        $stmt->bindValue(6, $chave);
        $stmt->execute();
    }

    function delete($numero_ringue)
    {
        $sql = 'DELETE FROM tempo_lutas WHERE numero_ringue = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $numero_ringue);
        $stmt->execute();
    }

    function read_one($numero_ringue)
    {
        $sql = ' SELECT * FROM tempo_lutas WHERE numero_ringue = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $numero_ringue);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return $resultado;
        }
        return [];
    }

    function update($mim, $sec, $running, $categoria, $numero_ringue)
    {
        $sql = 'UPDATE tempo_lutas SET mim = ?, sec = ?, running = ?, categoria = ? WHERE numero_ringue = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $mim);
        $stmt->bindValue(2, $sec);
        $stmt->bindValue(3, $running);
        $stmt->bindValue(4, $categoria);
        $stmt->bindValue(5, $numero_ringue);
        $stmt->execute();
    }

    function up_chave($chave, $numero_ringue)
    {
        $sql = 'UPDATE tempo_lutas SET chave = ? WHERE numero_ringue = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $chave);
        $stmt->bindValue(2, $numero_ringue);
        $stmt->execute();
    }

    function up_running($running, $numero_ringue)
    {
        $sql = 'UPDATE tempo_lutas SET running = ? WHERE numero_ringue = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $running);
        $stmt->bindValue(2, $numero_ringue);
        $stmt->execute();
    }

    function up_categoria($categoria, $numero_ringue)
    {
        $sql = 'UPDATE tempo_lutas SET categoria = ? WHERE numero_ringue = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $categoria);
        $stmt->bindValue(2, $numero_ringue);
        $stmt->execute();
    }
}
