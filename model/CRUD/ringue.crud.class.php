<?php

require_once "connection.php";

class Ring_crud
{
    function insert($genre, $age, $graduation, $judge_a, $judge_b, $judge_c, $ring_number, $start_time, $finish_time)
    {
        $sql = 'INSERT INTO ringue (genre, age, graduation, judge_a, judge_b, judge_c, ring_number, start_time, finish_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $genre);
        $stmt->bindValue(2, $age);
        $stmt->bindValue(3, $graduation);
        $stmt->bindValue(4, $judge_a);
        $stmt->bindValue(5, $judge_b);
        $stmt->bindValue(6, $judge_c);
        $stmt->bindValue(7, $ring_number);
        $stmt->bindValue(8, $start_time);
        $stmt->bindValue(9, $finish_time);
        $stmt->execute();
    }

    function delete($id)
    {
        $sql = 'DELETE FROM ringue WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id);
        $stmt->execute();
    }

    function read_all()
    {
        $sql = ' SELECT * FROM ringue';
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
        $sql = ' SELECT * FROM ringue WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return $resultado;
        }
        return [];
    }

    function update($genre, $age, $graduation, $judge_a, $judge_b, $judge_c, $ring_number, $start_time, $finish_time, $id)
    {
        $sql = 'UPDATE ringue SET genre = ?, age = ?, graduation = ?, judge_a = ?, judge_b = ?, judge_c = ?, ring_number = ?, start_time = ?, finish_time = ? WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $genre);
        $stmt->bindValue(2, $age);
        $stmt->bindValue(3, $graduation);
        $stmt->bindValue(4, $judge_a);
        $stmt->bindValue(5, $judge_b);
        $stmt->bindValue(6, $judge_c);
        $stmt->bindValue(7, $ring_number);
        $stmt->bindValue(8, $start_time);
        $stmt->bindValue(9, $finish_time);
        $stmt->bindValue(10, $id);
        $stmt->execute();
    }
}
