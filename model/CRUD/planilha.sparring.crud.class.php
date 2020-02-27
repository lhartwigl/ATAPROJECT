<?php

require_once "connection.php";

class Spa_crud
{

    function insert($id_planilha, $tipo_chave, $id_comp_ver, $comp_ver_ponto, $comp_ver_adv, $id_comp_bra, $comp_bra_ponto, $comp_bra_adv)
    {
        $sql = 'INSERT INTO planilha_tipo_sparring (id_planilha, tipo_chave, id_competidor_vermelho, competidor_vermelho_pontos, competidor_vermelho_advertencias, id_competidor_branco, competidor_branco_pontos, competidor_branco_advertencias) VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_planilha);
        $stmt->bindValue(2, $tipo_chave);
        $stmt->bindValue(3, $id_comp_ver);
        $stmt->bindValue(4, $comp_ver_ponto);
        $stmt->bindValue(5, $comp_ver_adv);
        $stmt->bindValue(6, $id_comp_bra);
        $stmt->bindValue(7, $comp_bra_ponto);
        $stmt->bindValue(8, $comp_bra_ponto);
        $stmt->execute();
    }

    function delete_id($id)
    {
        $sql = 'DELETE FROM planilha_tipo_sparring WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id);
        $stmt->execute();
    }

    function delete_plan($id_planilha)
    {
        $sql = 'DELETE FROM planilha_tipo_sparring WHERE id_planilha = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_planilha);
        $stmt->execute();
    }

    function read_all()
    {
        $sql = ' SELECT * FROM planilha_tipo_sparring';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return $resultado;
        }
        return [];
    }

    function read_id($id)
    {
        $sql = ' SELECT * FROM planilha_tipo_sparring WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return $resultado;
        }
        return [];
    }

    function read_plan($id_planilha)
    {
        $sql = ' SELECT * FROM planilha_tipo_sparring WHERE id_planilha = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_planilha);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return $resultado;
        }
        return [];
    }

    function update_ponto($comp_ver_ponto, $comp_ver_adv, $comp_bra_ponto, $comp_bra_adv, $id)
    {
        $sql = 'UPDATE planilha_tipo_sparring SET competidor_vermelho_pontos = ?, competidor_vermelho_advertencias = ?, competidor_branco_pontos = ?, competidor_branco_advertencias = ? WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $comp_ver_ponto);
        $stmt->bindValue(2, $comp_ver_adv);
        $stmt->bindValue(3, $comp_bra_ponto);
        $stmt->bindValue(4, $comp_bra_adv);
        $stmt->bindValue(5, $id);
        $stmt->execute();
    }

    function update($id_planilha, $tipo_chave, $id_comp_ver, $comp_ver_ponto, $comp_ver_adv, $id_comp_bra, $comp_bra_ponto, $comp_bra_adv, $id)
    {
        $sql = 'UPDATE planilha_tipo_sparring SET id_planilha = ?, tipo_chave = ?, id_competdor_vermelho = ?, competidor_vermelho_pontos = ?, competidor_vermelho_advertenias = ?, id_competidor_branco = ?, competidor_branco_pontos = ?, competidor_branco_advertencias = ? WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $id_planilha);
        $stmt->bindValue(2, $tipo_chave);
        $stmt->bindValue(3, $id_comp_ver);
        $stmt->bindValue(4, $comp_ver_ponto);
        $stmt->bindValue(5, $comp_ver_adv);
        $stmt->bindValue(6, $id_comp_bra);
        $stmt->bindValue(7, $comp_bra_ponto);
        $stmt->bindValue(8, $comp_bra_ponto);
        $stmt->bindValue(9, $id);
        $stmt->execute();
    }

    function up_complete($id)
    {
        $aux = 1;
        $sql = 'UPDATE planilha_tipo_sparring SET completo = ? WHERE id = ?';
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindValue(1, $aux);
        $stmt->bindValue(2, $id);
        $stmt->execute();
    }
}
