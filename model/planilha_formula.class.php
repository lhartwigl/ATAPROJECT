<?php

require_once "CRUD/planilha.crud.class.php";
require_once "CRUD/planilha.formula.crud.class.php";
require_once "CRUD/ringue_competidor.crud.class.php";

class Formula
{

    private $id_ringue;
    private $categoria = 0;
    private $id_planilha;
    private $id_competidor;
    private $nota_a;
    private $nota_b;
    private $nota_c;
    private $soma;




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
     * Get the value of id_competidor
     */
    public function getId_competidor()
    {
        return $this->id_competidor;
    }

    /**
     * Set the value of id_competidor
     *
     * @return  self
     */
    public function setId_competidor($id_competidor)
    {
        $this->id_competidor = $id_competidor;

        return $this;
    }

    /**
     * Get the value of nota_a
     */
    public function getNota_a()
    {
        return $this->nota_a;
    }

    /**
     * Set the value of nota_a
     *
     * @return  self
     */
    public function setNota_a($nota_a)
    {
        $this->nota_a = $nota_a;

        return $this;
    }

    /**
     * Get the value of nota_b
     */
    public function getNota_b()
    {
        return $this->nota_b;
    }

    /**
     * Set the value of nota_b
     *
     * @return  self
     */
    public function setNota_b($nota_b)
    {
        $this->nota_b = $nota_b;

        return $this;
    }

    /**
     * Get the value of nota_c
     */
    public function getNota_c()
    {
        return $this->nota_c;
    }

    /**
     * Set the value of nota_c
     *
     * @return  self
     */
    public function setNota_c($nota_c)
    {
        $this->nota_c = $nota_c;

        return $this;
    }

    /**
     * Get the value of soma
     */
    public function getSoma()
    {
        return $this->soma;
    }

    /**
     * Set the value of soma
     *
     * @return  self
     */
    public function setSoma()
    {
        $this->soma = $this->nota_a + $this->nota_b + $this->nota_c;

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
        $crud2 = new Form_crud();
        $crud3 = new Ring_Comp_crud();

        $crud1->insert($this->id_ringue, $this->categoria);
        $planilhas = $crud1->read_all();

        foreach ($planilhas as $array) {
            if (($array['id_ringue'] == $this->id_ringue) && ($array['categoria'] == $this->categoria)) {
                $this->setId_planilha($array['id']);
            }
        }

        $competdores = $crud3->read_one_ringue($this->id_ringue);

        foreach ($competdores as $array) {
            $crud2->insert($this->id_planilha, $array['competidor'], 0, 0, 0, 0);
        }
    }

    public function update_comp($id)
    {
        $crud = new Form_crud();

        $this->setSoma();

        $crud->update($id, $this->nota_a, $this->nota_b, $this->nota_c, $this->soma);
    }

    public function delete_plan($id_planilha)
    {
        $crud = new Form_crud();
        $crud->delete_plan($id_planilha);
    }

    public function delete_comp($id_competidor)
    {
        $crud = new Form_crud();
        $crud->delete_comp($id_competidor);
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
        $crud = new Form_crud();
        $crud->delete_plan($this->id_planilha);
    }

    public function getPlan($id_ring)
    {
        require_once "CRUD/planilha.formula.crud.class.php";

        $crud = new Form_crud();
        $this->getId_plan_bd($id_ring);

        return $crud->read_plan($this->id_planilha);
    }

    public function setPlan_comp($id_comp)
    {
        require_once "CRUD/planilha.formula.crud.class.php";
        require_once "CRUD/planilha.crud.class.php";

        $crud1 = new Form_crud();
        $crud2 = new Plan_crud();

        $array1 = $crud1->read_comp($id_comp);
        foreach ($array1 as $array) {
            $plan = $crud2->read_one($array['id_planilha']);
            $plan = $plan[0];
            if ($plan['categoria'] == $this->categoria) {
                $array1 = $array;
            }
        }

        $array2 = $crud2->read_one($array1['id_planilha']);
        $array2 = $array2[0];

        $this->id_ringue = $array2['id_ringue'];
        $this->id_planilha = $array2['id'];
        $this->id_competidor = $array1['id_competidor'];
        $this->nota_a = $array1['nota_judge_a'];
        $this->nota_b = $array1['nota_judge_b'];
        $this->nota_c = $array1['nota_judge_c'];
        $this->soma = $array1['soma_notas'];
    }
}
