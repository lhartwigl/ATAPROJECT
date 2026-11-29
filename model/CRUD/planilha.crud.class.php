<?php

require_once __DIR__ . "/connection.php";

class Plan_crud
{
    public function insert($id_ringue, $categoria)
    {
        $sql = 'INSERT INTO planilha (id_ringue, categoria) VALUES (?, ?)';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_ringue);
        $stmt->bindValue(2, $categoria);
        $stmt->execute();
        return (int)Connection::getConnection()->lastInsertId();
    }

    public function delete($id)
    {
        $sql = 'DELETE FROM planilha WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id);
        $stmt->execute();
    }

    public function read_all()
    {
        $sql = 'SELECT * FROM planilha';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function read_one($id)
    {
        $sql = 'SELECT * FROM planilha WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function read_ring($id_ring)
    {
        $sql = 'SELECT * FROM planilha WHERE id_ringue = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_ring);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function update($id_ringue, $categoria, $id)
    {
        $sql = 'UPDATE planilha SET id_ringue = ?, categoria = ? WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_ringue);
        $stmt->bindValue(2, $categoria);
        $stmt->bindValue(3, $id);
        $stmt->execute();
    }
}
