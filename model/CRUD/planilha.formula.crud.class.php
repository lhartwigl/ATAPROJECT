<?php

require_once __DIR__ . "/connection.php";

class Form_crud
{
    public function insert($id_planilha, $id_competidor, $nota_a, $nota_b, $nota_c, $soma)
    {
        $sql = 'INSERT INTO planilha_tipo_formula (id_planilha, id_competidor, nota_judge_a, nota_judge_b, nota_judge_c, soma_notas) VALUES (?, ?, ?, ?, ?, ?)';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_planilha);
        $stmt->bindValue(2, $id_competidor);
        $stmt->bindValue(3, $nota_a);
        $stmt->bindValue(4, $nota_b);
        $stmt->bindValue(5, $nota_c);
        $stmt->bindValue(6, $soma);
        $stmt->execute();
    }

    public function delete_comp($id_competidor)
    {
        $sql = 'DELETE FROM planilha_tipo_formula WHERE id_competidor = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_competidor);
        $stmt->execute();
    }

    public function delete_plan($id_planilha)
    {
        $sql = 'DELETE FROM planilha_tipo_formula WHERE id_planilha = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_planilha);
        $stmt->execute();
    }

    public function read_all()
    {
        $sql = 'SELECT * FROM planilha_tipo_formula';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function read_comp($id_competidor)
    {
        $sql = 'SELECT * FROM planilha_tipo_formula WHERE id_competidor = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_competidor);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function read_plan($id_planilha)
    {
        $sql = 'SELECT * FROM planilha_tipo_formula WHERE id_planilha = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_planilha);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Retorna registros da planilha de fórmula/armas já com o nome do competidor (evita N+1 queries).
     */
    public function read_plan_with_names($id_planilha)
    {
        $sql = 'SELECT f.*, c.name AS competidor_nome
                FROM planilha_tipo_formula f
                INNER JOIN competidor c ON c.id = f.id_competidor
                WHERE f.id_planilha = ?
                ORDER BY f.id ASC';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_planilha);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function update($id, $nota_a, $nota_b, $nota_c, $soma)
    {
        $sql = 'UPDATE planilha_tipo_formula SET nota_judge_a = ?, nota_judge_b = ?, nota_judge_c = ?, soma_notas = ? WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $nota_a);
        $stmt->bindValue(2, $nota_b);
        $stmt->bindValue(3, $nota_c);
        $stmt->bindValue(4, $soma);
        $stmt->bindValue(5, $id);
        $stmt->execute();
    }
}
