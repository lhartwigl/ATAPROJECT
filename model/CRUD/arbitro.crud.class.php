<?php

require_once "connection.php";

class Arb_crud
{

    function insert($name, $age, $graduation, $galao, $rodada, $school, $state, $contry)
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

    function delete($id)
    {
        $sql = 'DELETE FROM arbitro WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id);
        $stmt->execute();
    }

    function read_all()
    {
        $sql = ' SELECT * FROM arbitro';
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
        $sql = ' SELECT * FROM arbitro WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return $resultado;
        }
        return [];
    }

    function update($name, $age, $graduation, $galao, $rodada, $school, $state, $contry, $id)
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
