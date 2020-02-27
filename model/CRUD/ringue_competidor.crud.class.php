<?php

require_once "connection.php";

class Ring_Comp_crud
{
    function insert($id_ringue, $id_competidor)
    {
        $sql = 'INSERT INTO ringue_competidor (ringue, competidor) VALUES (?, ?)';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_ringue);
        $stmt->bindValue(2, $id_competidor);
        $stmt->execute();
    }

    function deleteRingue($id_ringue)
    {
        $sql = 'DELETE FROM ringue_competidor WHERE ringue = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_ringue);
        $stmt->execute();
    }

    function deleteCompetidor($id_competidor)
    {
        $sql = 'DELETE FROM ringue_competidor WHERE competidor = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_competidor);
        $stmt->execute();
    }

    function read_all()
    {
        $sql = ' SELECT * FROM ringue_competidor';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return $resultado;
        }
        return [];
    }

    function read_one_ringue($id_ringue)
    {
        $sql = ' SELECT * FROM ringue_competidor WHERE ringue = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_ringue);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return $resultado;
        }
        return [];
    }

    function read_one_competidor($id_competidor)
    {
        $sql = ' SELECT * FROM ringue_competidor WHERE competidor = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_competidor);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return $resultado;
        }
        return [];
    }
}
