<?php

require_once __DIR__ . "/CRUD/planilha.crud.class.php";
require_once __DIR__ . "/CRUD/planilha.formula.crud.class.php";
require_once __DIR__ . "/CRUD/ringue_competidor.crud.class.php";

class Formula
{
    protected $id_ringue;
    protected $categoria = 0;
    protected $id_planilha;
    protected $id_competidor;
    protected $nota_a;
    protected $nota_b;
    protected $nota_c;
    protected $soma;

    public function getId_ringue()
    {
        return $this->id_ringue;
    }

    public function setId_ringue($id_ringue)
    {
        $this->id_ringue = $id_ringue;
        return $this;
    }

    public function getId_competidor()
    {
        return $this->id_competidor;
    }

    public function setId_competidor($id_competidor)
    {
        $this->id_competidor = $id_competidor;
        return $this;
    }

    public function getNota_a()
    {
        return $this->nota_a;
    }

    public function setNota_a($nota_a)
    {
        $this->nota_a = $nota_a;
        return $this;
    }

    public function getNota_b()
    {
        return $this->nota_b;
    }

    public function setNota_b($nota_b)
    {
        $this->nota_b = $nota_b;
        return $this;
    }

    public function getNota_c()
    {
        return $this->nota_c;
    }

    public function setNota_c($nota_c)
    {
        $this->nota_c = $nota_c;
        return $this;
    }

    public function getSoma()
    {
        return $this->soma;
    }

    public function setSoma()
    {
        $this->soma = (int)$this->nota_a + (int)$this->nota_b + (int)$this->nota_c;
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
        $crud2 = new Form_crud();
        $crud3 = new Ring_Comp_crud();

        $insertedId = $crud1->insert($this->id_ringue, $this->categoria);
        if ($insertedId > 0) {
            $this->setId_planilha($insertedId);
        } else {
            $this->getId_plan_bd($this->id_ringue);
        }

        $competidores = $crud3->read_one_ringue($this->id_ringue);
        foreach ($competidores as $array) {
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
        $crud = new Form_crud();
        $crud->delete_plan($this->id_planilha);
    }

    public function getPlan($id_ring)
    {
        $crud = new Form_crud();
        $this->getId_plan_bd($id_ring);
        if ($this->id_planilha === null) {
            return [];
        }
        return $crud->read_plan($this->id_planilha);
    }

    public function getPlanWithNames($id_ring)
    {
        $crud = new Form_crud();
        $this->getId_plan_bd($id_ring);
        if ($this->id_planilha === null) {
            return [];
        }
        return $crud->read_plan_with_names($this->id_planilha);
    }

    public function setPlan_comp($id_comp)
    {
        $crud1 = new Form_crud();
        $crud2 = new Plan_crud();

        $rows = $crud1->read_comp($id_comp);
        $matched = null;
        foreach ($rows as $array) {
            $planRows = $crud2->read_one($array['id_planilha']);
            if (!empty($planRows) && (int)$planRows[0]['categoria'] === (int)$this->categoria) {
                $matched = $array;
                $matchedPlan = $planRows[0];
            }
        }

        if ($matched === null) {
            return false;
        }

        $this->id_ringue = $matchedPlan['id_ringue'];
        $this->id_planilha = $matchedPlan['id'];
        $this->id_competidor = $matched['id_competidor'];
        $this->nota_a = $matched['nota_judge_a'];
        $this->nota_b = $matched['nota_judge_b'];
        $this->nota_c = $matched['nota_judge_c'];
        $this->soma = $matched['soma_notas'];
        return true;
    }
}
