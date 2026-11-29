<?php

require_once __DIR__ . "/CRUD/planilha.crud.class.php";
require_once __DIR__ . "/CRUD/planilha.sparring.crud.class.php";
require_once __DIR__ . "/CRUD/ringue_competidor.crud.class.php";

class Sparring
{
    protected $id_ringue;
    protected $categoria = 2;
    protected $tipo_chave;
    protected $id_planilha;
    protected $id_comp_ver;
    protected $comp_ver_ponto;
    protected $comp_ver_adv;
    protected $id_comp_bra;
    protected $comp_bra_ponto;
    protected $comp_bra_adv;
    protected $id;

    public function getId()
    {
        return $this->id;
    }

    public function getId_ringue()
    {
        return $this->id_ringue;
    }

    public function setId_ringue($id_ringue)
    {
        $this->id_ringue = $id_ringue;
        return $this;
    }

    public function getId_comp_ver()
    {
        return $this->id_comp_ver;
    }

    public function setId_comp_ver($id_comp_ver)
    {
        $this->id_comp_ver = $id_comp_ver;
        return $this;
    }

    public function getComp_ver_ponto()
    {
        return $this->comp_ver_ponto;
    }

    public function setComp_ver_ponto($comp_ver_ponto)
    {
        $this->comp_ver_ponto = $comp_ver_ponto;
        return $this;
    }

    public function getComp_ver_adv()
    {
        return $this->comp_ver_adv;
    }

    public function setComp_ver_adv($comp_ver_adv)
    {
        $this->comp_ver_adv = $comp_ver_adv;
        return $this;
    }

    public function getId_comp_bra()
    {
        return $this->id_comp_bra;
    }

    public function setId_comp_bra($id_comp_bra)
    {
        $this->id_comp_bra = $id_comp_bra;
        return $this;
    }

    public function getComp_bra_ponto()
    {
        return $this->comp_bra_ponto;
    }

    public function setComp_bra_ponto($comp_bra_ponto)
    {
        $this->comp_bra_ponto = $comp_bra_ponto;
        return $this;
    }

    public function getComp_bra_adv()
    {
        return $this->comp_bra_adv;
    }

    public function setComp_bra_adv($comp_bra_adv)
    {
        $this->comp_bra_adv = $comp_bra_adv;
        return $this;
    }

    public function getId_planilha()
    {
        return $this->id_planilha;
    }

    public function setId_planilha($id_planilha)
    {
        $this->id_planilha = $id_planilha;
        return $this;
    }

    public function getCategoria()
    {
        return $this->categoria;
    }

    public function create_plan()
    {
        $crud1 = new Plan_crud();
        $insertedId = $crud1->insert($this->id_ringue, $this->categoria);
        if ($insertedId > 0) {
            $this->setId_planilha($insertedId);
        } else {
            $this->getId_plan_bd($this->id_ringue);
        }
    }

    public function insert_luta()
    {
        $crud = new Spa_crud();
        $crud->insert($this->id_planilha, $this->tipo_chave, $this->id_comp_ver, 0, 0, $this->id_comp_bra, 0, 0);
    }

    public function getTipo_chave()
    {
        return $this->tipo_chave;
    }

    public function setTipo_chave($tipo_chave)
    {
        $this->tipo_chave = $tipo_chave;
        return $this;
    }

    public function up_pontos()
    {
        if ($this->id === null) {
            return;
        }
        $crud = new Spa_crud();
        $crud->update_ponto($this->comp_ver_ponto, $this->comp_ver_adv, $this->comp_bra_ponto, $this->comp_bra_adv, $this->id);
    }

    public function up_chave()
    {
        if ($this->id === null) {
            return;
        }
        $crud = new Spa_crud();
        $crud->update($this->id_planilha, $this->tipo_chave, $this->id_comp_ver, $this->comp_ver_ponto, $this->comp_ver_adv, $this->id_comp_bra, $this->comp_bra_ponto, $this->comp_bra_adv, $this->id);
    }

    public function del_plan()
    {
        if ($this->id_planilha === null) {
            return;
        }
        $crud = new Spa_crud();
        $crud->delete_plan($this->id_planilha);
    }

    public function del_chave()
    {
        if ($this->id === null) {
            return;
        }
        $crud = new Spa_crud();
        $crud->delete_id($this->id);
    }

    public function setid()
    {
        $crud = new Spa_crud();
        $chaves = $crud->read_plan($this->id_planilha);

        foreach ($chaves as $array) {
            if (
                ($array['tipo_chave'] == $this->tipo_chave) &&
                ($array['id_competidor_vermelho'] == $this->id_comp_ver) &&
                ($array['id_competidor_branco'] == $this->id_comp_bra) &&
                ($array['id_planilha'] == $this->id_planilha)
            ) {
                $this->id = $array['id'];
            }
        }
    }

    public function getId_plan_bd($id_ring)
    {
        $crud = new Plan_crud();
        $ring = $crud->read_ring($id_ring);
        $this->id_planilha = null;

        foreach ($ring as $array) {
            if ((int)$array['categoria'] === (int)$this->categoria) {
                $this->id_planilha = $array['id'];
            }
        }
    }

    public function delete_id_plan()
    {
        if ($this->id_planilha === null) {
            return;
        }
        $crud = new Spa_crud();
        $crud->delete_plan($this->id_planilha);
    }

    public function get_plan()
    {
        if ($this->id_planilha === null) {
            return [];
        }
        $crud = new Spa_crud();
        return $crud->read_plan($this->id_planilha);
    }

    public function get_plan_with_names()
    {
        if ($this->id_planilha === null) {
            return [];
        }
        $crud = new Spa_crud();
        return $crud->read_plan_with_names($this->id_planilha);
    }

    public function setPlan_id($id, $id_plan)
    {
        $this->id_planilha = $id_plan;
        $rows = $this->get_plan();
        if (empty($rows)) {
            return false;
        }

        foreach ($rows as $array) {
            if ((int)$array['id'] === (int)$id) {
                $this->id_planilha = $array['id_planilha'];
                $this->tipo_chave = $array['tipo_chave'];
                $this->id_comp_ver = $array['id_competidor_vermelho'];
                $this->comp_ver_ponto = $array['competidor_vermelho_pontos'];
                $this->comp_ver_adv = $array['competidor_vermelho_advertencias'];
                $this->id_comp_bra = $array['id_competidor_branco'];
                $this->comp_bra_ponto = $array['competidor_branco_pontos'];
                $this->comp_bra_adv = $array['competidor_branco_advertencias'];
                $this->id = $array['id'];
                return true;
            }
        }
        return false;
    }

    public function complete()
    {
        if ($this->id === null) {
            return;
        }
        $crud = new Spa_crud();
        $crud->up_complete($this->id);
    }

    public function get_chave()
    {
        $crud = new Spa_crud();
        return $crud->read_id($this->id);
    }

    public function set_chave()
    {
        $crud1 = new Spa_crud();
        $rows = $crud1->read_id($this->id);
        if (empty($rows)) {
            return false;
        }
        $chave = $rows[0];
        $crud2 = new Plan_crud();
        $planRows = $crud2->read_one($chave['id_planilha']);
        if (!empty($planRows)) {
            $this->id_ringue = $planRows[0]['id_ringue'];
        }
        $this->tipo_chave = $chave['tipo_chave'];
        $this->id_planilha = $chave['id_planilha'];
        $this->id_comp_ver = $chave['id_competidor_vermelho'];
        $this->comp_ver_ponto = $chave['competidor_vermelho_pontos'];
        $this->comp_ver_adv = $chave['competidor_vermelho_advertencias'];
        $this->id_comp_bra = $chave['id_competidor_branco'];
        $this->comp_bra_ponto = $chave['competidor_branco_pontos'];
        $this->comp_bra_adv = $chave['competidor_branco_advertencias'];
        $this->id = $chave['id'];
        return true;
    }
}
