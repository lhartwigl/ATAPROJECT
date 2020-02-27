<?php

require_once "CRUD/planilha.crud.class.php";
require_once "CRUD/planilha.sparring.crud.class.php";
require_once "CRUD/ringue_competidor.crud.class.php";

class Sparring
{

    private $id_ringue;
    private $categoria = 2;
    private $tipo_chave;
    private $id_planilha;
    private $id_comp_ver;
    private $comp_ver_ponto;
    private $comp_ver_adv;
    private $id_comp_bra;
    private $comp_bra_ponto;
    private $comp_bra_adv;
    private $id;




    /**
     * Get the value of id_ringue
     */
    public function getId_ringue()
    {
        return $this->id_ringue;
    }

    /**
     * Set the value of id_ringue
     *
     * @return  self
     */
    public function setId_ringue($id_ringue)
    {
        $this->id_ringue = $id_ringue;

        return $this;
    }

    /**
     * Get the value of id_comp_ver
     */
    public function getId_comp_ver()
    {
        return $this->id_comp_ver;
    }

    /**
     * Set the value of id_comp_ver
     *
     * @return  self
     */
    public function setId_comp_ver($id_comp_ver)
    {
        $this->id_comp_ver = $id_comp_ver;

        return $this;
    }

    /**
     * Get the value of comp_ver_ponto
     */
    public function getComp_ver_ponto()
    {
        return $this->comp_ver_ponto;
    }

    /**
     * Set the value of comp_ver_ponto
     *
     * @return  self
     */
    public function setComp_ver_ponto($comp_ver_ponto)
    {
        $this->comp_ver_ponto = $comp_ver_ponto;

        return $this;
    }

    /**
     * Get the value of comp_ver_adv
     */
    public function getComp_ver_adv()
    {
        return $this->comp_ver_adv;
    }

    /**
     * Set the value of comp_ver_adv
     *
     * @return  self
     */
    public function setComp_ver_adv($comp_ver_adv)
    {
        $this->comp_ver_adv = $comp_ver_adv;

        return $this;
    }

    /**
     * Get the value of id_comp_bra
     */
    public function getId_comp_bra()
    {
        return $this->id_comp_bra;
    }

    /**
     * Set the value of id_comp_bra
     *
     * @return  self
     */
    public function setId_comp_bra($id_comp_bra)
    {
        $this->id_comp_bra = $id_comp_bra;

        return $this;
    }

    /**
     * Get the value of comp_bra_ponto
     */
    public function getComp_bra_ponto()
    {
        return $this->comp_bra_ponto;
    }

    /**
     * Set the value of comp_bra_ponto
     *
     * @return  self
     */
    public function setComp_bra_ponto($comp_bra_ponto)
    {
        $this->comp_bra_ponto = $comp_bra_ponto;

        return $this;
    }

    /**
     * Get the value of comp_bra_adv
     */
    public function getComp_bra_adv()
    {
        return $this->comp_bra_adv;
    }

    /**
     * Set the value of comp_bra_adv
     *
     * @return  self
     */
    public function setComp_bra_adv($comp_bra_adv)
    {
        $this->comp_bra_adv = $comp_bra_adv;

        return $this;
    }

    /**
     * Get the value of id_planilha
     */
    public function getId_planilha()
    {
        return $this->id_planilha;
    }

    /**
     * Set the value of id_planilha
     *
     * @return  self
     */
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

        $crud1->insert($this->id_ringue, $this->categoria);
        $planilhas = $crud1->read_all();

        foreach ($planilhas as $array) {
            if (($array['id_ringue'] == $this->id_ringue) && ($array['categoria'] == $this->categoria)) {
                $this->setId_planilha($array['id']);
            }
        }
    }

    public function insert_luta()
    {
        $crud = new Spa_crud();
        $crud->insert($this->id_planilha, $this->tipo_chave, $this->id_comp_ver, 0, 0, $this->id_comp_bra, 0, 0);
    }

    /**
     * Get the value of tipo_chave
     */
    public function getTipo_chave()
    {
        return $this->tipo_chave;
    }

    /**
     * Set the value of tipo_chave
     *
     * @return  self
     */
    public function setTipo_chave($tipo_chave)
    {
        $this->tipo_chave = $tipo_chave;

        return $this;
    }

    public function up_pontos()
    {
        $crud = new Spa_crud();
        $crud->update_ponto($this->comp_ver_ponto, $this->comp_ver_adv, $this->comp_bra_ponto, $this->comp_bra_adv, $this->id);
    }

    public function up_chave()
    {
        $crud = new Spa_crud();
        $crud->update($this->id_planilha, $this->tipo_chave, $this->id_comp_ver, $this->comp_ver_ponto, $this->comp_ver_adv, $this->id_comp_bra, $this->comp_bra_ponto, $this->comp_bra_adv, $this->id);
    }

    public function del_plan()
    {
        $crud = new Spa_crud();
        $crud->delete_plan($this->id_planilha);
    }

    public function del_chave()
    {
        $crud = new Spa_crud();
        $crud->delete_id($this->id);
    }

    public function setid()
    {
        //$crud1 = new Plan_crud();
        $crud = new Spa_crud();

        //$plan = $crud1->read_one($this->id_planilha);
        $chaves = $crud->read_plan($this->id_planilha);

        foreach ($chaves as $array) {
            if (($array['tipo_chave'] == $this->tipo_chave) && ($array['id_competidor_vermelho'] == $this->id_comp_ver) && ($array['id_competidor_branco'] == $this->id_comp_bra) && ($array['id_planilha'] == $this->id_planilha)) {
                $this->id = $array['id'];
            }
        }
    }

    public function getId_plan_bd($id_ring)
    {
        $crud = new Plan_crud();
        $ring = $crud->read_ring($id_ring);

        foreach ($ring as $array) {
            if ($array['categoria'] == $this->categoria) {
                $this->id_planilha = $array['id'];
            }
        }
    }

    public function delete_id_plan()
    {
        $crud = new Spa_crud();
        $crud->delete_plan($this->id_planilha);
    }

    public function get_plan()
    {
        $crud = new Spa_crud();
        $plan = $crud->read_plan($this->id_planilha);
        return $plan;
    }

    public function setPlan_id($id, $id_plan)
    {
        $this->id_planilha = $id_plan;
        $array1 = $this->get_plan();
        $array1 = $array1[0];

        $crud = new Plan_crud();
        $array2 = $crud->read_one($array1['id_planilha']);
        $array2 = $array2[0];

        $array1 = $this->get_plan();

        foreach ($array1 as $array) {
            if ($array['id'] == $id) {
                $this->id_planilha = $array['id_planilha'];
                $this->tipo_chave = $array['tipo_chave'];
                $this->id_comp_ver = $array['id_competidor_vermelho'];
                $this->comp_ver_ponto = $array['competidor_vermelho_pontos'];
                $this->comp_ver_adv = $array['competidor_vermelho_advertencias'];
                $this->id_comp_bra = $array['id_competidor_branco'];
                $this->comp_bra_ponto = $array['competidor_branco_pontos'];
                $this->comp_bra_adv = $array['competidor_branco_advertencias'];
                $this->id = $array['id'];
            }
        }
    }

    public function complete()
    {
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
        $chave = $crud1->read_id($this->id);
        $chave = $chave[0];
        $crud2 = new Plan_crud();
        $plan = $crud2->read_one($chave['id_planilha']);
        $plan = $plan[0];
        $this->id_ringue = $plan['id_ringue'];
        $this->tipo_chave = $chave['tipo_chave'];
        $this->id_planilha = $chave['id_planilha'];
        $this->id_comp_ver = $chave['id_competidor_vermelho'];
        $this->comp_ver_ponto = $chave['competidor_vermelho_pontos'];
        $this->comp_ver_adv = $chave['competidor_vermelho_advertencias'];
        $this->id_comp_bra = $chave['id_competidor_branco'];
        $this->comp_bra_ponto = $chave['competidor_branco_pontos'];
        $this->comp_bra_adv = $chave['competidor_branco_advertencias'];
        $this->id = $chave['id'];
    }
}
