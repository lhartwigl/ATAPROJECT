<?php

require_once __DIR__ . "/connection.php";

class Arb_crud
{
    public function insert($name, $age, $graduation, $galao, $rodada, $school, $state, $contry)
    {
        $sql = 'INSERT INTO arbitro (name, age, graduation, galao, rodada, school, state, contry) VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $name);
        $stmt->bindValue(2, $age);
        $stmt->bindValue(3, $graduation);
        $stmt->bindValue(4, $galao);
        $stmt->bindValue(5, $rodada);
        $stmt->bindValue(6, $school);
        $stmt->bindValue(7, $state);
        $stmt->bindValue(8, $contry);
        $stmt->execute();
    }

    public function delete($id)
    {
        $sql = 'DELETE FROM arbitro WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id);
        $stmt->execute();
    }

    public function read_all()
    {
        $sql = 'SELECT * FROM arbitro';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function read_one($id)
    {
        $sql = 'SELECT * FROM arbitro WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function update($name, $age, $graduation, $galao, $rodada, $school, $state, $contry, $id)
    {
        $sql = 'UPDATE arbitro SET name = ?, age = ?, graduation = ?, galao = ?, rodada = ?, school = ?, state = ?, contry = ? WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $name);
        $stmt->bindValue(2, $age);
        $stmt->bindValue(3, $graduation);
        $stmt->bindValue(4, $galao);
        $stmt->bindValue(5, $rodada);
        $stmt->bindValue(6, $school);
        $stmt->bindValue(7, $state);
        $stmt->bindValue(8, $contry);
        $stmt->bindValue(9, $id);
        $stmt->execute();
    }
}
