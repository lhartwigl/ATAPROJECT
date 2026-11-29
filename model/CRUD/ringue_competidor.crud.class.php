<?php

require_once __DIR__ . "/connection.php";

class Ring_Comp_crud
{
    public function insert($id_ringue, $id_competidor)
    {
        $sql = 'INSERT INTO ringue_competidor (ringue, competidor) VALUES (?, ?)';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_ringue);
        $stmt->bindValue(2, $id_competidor);
        $stmt->execute();
    }

    public function deleteRingue($id_ringue)
    {
        $sql = 'DELETE FROM ringue_competidor WHERE ringue = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_ringue);
        $stmt->execute();
    }

    public function deleteCompetidor($id_competidor)
    {
        $sql = 'DELETE FROM ringue_competidor WHERE competidor = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_competidor);
        $stmt->execute();
    }

    public function read_all()
    {
        $sql = 'SELECT * FROM ringue_competidor';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function read_one_ringue($id_ringue)
    {
        $sql = 'SELECT * FROM ringue_competidor WHERE ringue = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_ringue);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Retorna os competidores de um ringue já com seus dados (evita N+1 queries).
     */
    public function read_competidores_do_ringue($id_ringue)
    {
        $sql = 'SELECT c.* FROM ringue_competidor rc INNER JOIN competidor c ON c.id = rc.competidor WHERE rc.ringue = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_ringue);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function read_one_competidor($id_competidor)
    {
        $sql = 'SELECT * FROM ringue_competidor WHERE competidor = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_competidor);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
