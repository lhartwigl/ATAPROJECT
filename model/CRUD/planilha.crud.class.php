<?php

require_once "connection.php";

class Plan_crud
{

    function insert($id_ringue, $categoria)
    {
        $sql = 'INSERT INTO planilha (id_ringue, categoria) VALUES (?, ?)';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_ringue);
        $stmt->bindValue(2, $categoria);
        $stmt->execute();
    }

    function delete($id)
    {
        $sql = 'DELETE FROM planilha WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id);
        $stmt->execute();
    }

    function read_all()
    {
        $sql = ' SELECT * FROM planilha';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return $resultado;
        }
        return [];
    }

    function read_one($id)
    {
        $sql = ' SELECT * FROM planilha WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return $resultado;
        }
        return [];
    }

    function read_ring($id_ring)
    {
        $sql = ' SELECT * FROM planilha WHERE id_ringue = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_ring);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return $resultado;
        }
        return [];
    }

    function update($id_ringue, $categoria, $id)
    {
        $sql = 'UPDATE planilha SET id_ringue = ?, categoria = ? WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_ringue);
        $stmt->bindValue(2, $categoria);
        $stmt->bindValue(3, $id);
        $stmt->execute();
    }
}
