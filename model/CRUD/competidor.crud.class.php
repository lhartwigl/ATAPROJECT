<?php

require_once __DIR__ . "/connection.php";

class Comp_crud
{
    public function insert($name, $genre, $age, $graduation, $galao, $school, $instructor, $city, $state, $contry)
    {
        $sql = 'INSERT INTO competidor (name, genre, age, graduation, galao, school, instructor, city, state, contry) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $name);
        $stmt->bindValue(2, $genre);
        $stmt->bindValue(3, $age);
        $stmt->bindValue(4, $graduation);
        $stmt->bindValue(5, $galao);
        $stmt->bindValue(6, $school);
        $stmt->bindValue(7, $instructor);
        $stmt->bindValue(8, $city);
        $stmt->bindValue(9, $state);
        $stmt->bindValue(10, $contry);
        $stmt->execute();
    }

    public function delete($id)
    {
        $sql = 'DELETE FROM competidor WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id);
        $stmt->execute();
    }

    public function read_all()
    {
        $sql = 'SELECT * FROM competidor';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function read_one($id)
    {
        $sql = 'SELECT * FROM competidor WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function update($name, $genre, $age, $graduation, $galao, $school, $instructor, $city, $state, $contry, $id)
    {
        $sql = 'UPDATE competidor SET name = ?, genre = ?, age = ?, graduation = ?, galao = ?, school = ?, instructor = ?, city = ?, state = ?, contry = ? WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $name);
        $stmt->bindValue(2, $genre);
        $stmt->bindValue(3, $age);
        $stmt->bindValue(4, $graduation);
        $stmt->bindValue(5, $galao);
        $stmt->bindValue(6, $school);
        $stmt->bindValue(7, $instructor);
        $stmt->bindValue(8, $city);
        $stmt->bindValue(9, $state);
        $stmt->bindValue(10, $contry);
        $stmt->bindValue(11, $id);
        $stmt->execute();
    }
}
