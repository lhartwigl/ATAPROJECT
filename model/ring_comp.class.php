<?php

require_once __DIR__ . "/CRUD/ringue.crud.class.php";
require_once __DIR__ . "/CRUD/ringue_competidor.crud.class.php";
require_once __DIR__ . "/CRUD/planilha.crud.class.php";

class Ring_Comp
{
    private $id; // do NOT touch --//-- não mecher

    private $genre;
    private $age;
    private $graduation;
    private $judge_a;
    private $judge_b;
    private $judge_c;
    private $ring_number;
    private $start_time;
    private $finish_time;

    public function getGenre()
    {
        return $this->genre;
    }

    public function setGenre($genre)
    {
        $this->genre = $genre;
        return $this;
    }

    public function getAge()
    {
        return $this->age;
    }

    public function setAge($age)
    {
        $this->age = $age;
        return $this;
    }

    public function getGraduation()
    {
        return $this->graduation;
    }

    public function setGraduation($graduation)
    {
        $this->graduation = $graduation;
        return $this;
    }

    public function getJudge_a()
    {
        return $this->judge_a;
    }

    public function setJudge_a($judge_a)
    {
        $this->judge_a = $judge_a;
        return $this;
    }

    public function getJudge_b()
    {
        return $this->judge_b;
    }

    public function setJudge_b($judge_b)
    {
        $this->judge_b = $judge_b;
        return $this;
    }

    public function getJudge_c()
    {
        return $this->judge_c;
    }

    public function setJudge_c($judge_c)
    {
        $this->judge_c = $judge_c;
        return $this;
    }

    public function getRing_number()
    {
        return $this->ring_number;
    }

    public function setRing_number($ring_number)
    {
        $this->ring_number = $ring_number;
        return $this;
    }

    public function getStart_time()
    {
        return $this->start_time;
    }

    public function setStart_time($start_time)
    {
        $this->start_time = $start_time;
        return $this;
    }

    public function getFinish_time()
    {
        return $this->finish_time;
    }

    public function setFinish_time($finish_time)
    {
        $this->finish_time = $finish_time;
        return $this;
    }

    public function insertRing()
    {
        $crud = new Ring_crud();
        $crud->insert($this->genre, $this->age, $this->graduation, $this->judge_a, $this->judge_b, $this->judge_c, $this->ring_number, $this->start_time, $this->finish_time);
    }

    public function setRing($id)
    {
        $crud = new Ring_crud();
        $rows = $crud->read_one($id);
        if (empty($rows)) {
            $this->id = null;
            return false;
        }
        $ring = $rows[0];
        $this->id = $ring["id"];
        $this->setGenre($ring["genre"]);
        $this->setAge($ring["age"]);
        $this->setGraduation($ring["graduation"]);
        $this->setJudge_a($ring["judge_a"]);
        $this->setJudge_b($ring["judge_b"]);
        $this->setJudge_c($ring["judge_c"]);
        $this->setRing_number($ring["ring_number"]);
        $this->setStart_time($ring["start_time"]);
        $this->setFinish_time($ring["finish_time"]);
        return true;
    }

    public function getRing()
    {
        $crud = new Ring_crud();
        $rows = $crud->read_one($this->id);
        return $rows[0] ?? [];
    }

    public function getRings()
    {
        $crud = new Ring_crud();
        return $crud->read_all();
    }

    public function delRing($id)
    {
        require_once __DIR__ . "/../controller/planilha_funcoes_principais.php";
        $fun = new Fun_plan();
        $fun->delete_form($id);
        $fun->delete_arm($id);
        $fun->delete_spa($id);
        $fun->delete_com($id);

        $planCrud = new Plan_crud();
        foreach ($planCrud->read_ring($id) as $plan) {
            $planCrud->delete($plan['id']);
        }

        $ringCompCrud = new Ring_Comp_crud();
        $ringCompCrud->deleteRingue($id);

        $ringCrud = new Ring_crud();
        $ringCrud->delete($id);
    }

    public function upRing($id)
    {
        $crud = new Ring_crud();
        $crud->update($this->genre, $this->age, $this->graduation, $this->judge_a, $this->judge_b, $this->judge_c, $this->ring_number, $this->start_time, $this->finish_time, $id);
    }

    public function insertCompRing($id_comp)
    {
        $crud = new Ring_Comp_crud();
        $crud->insert($this->id, $id_comp);
    }

    public function delComp($id_comp)
    {
        $crud = new Ring_Comp_crud();
        $crud->deleteCompetidor($id_comp);
    }

    public function getCompetidor_all()
    {
        $crud = new Ring_Comp_crud();
        return $crud->read_all();
    }

    public function getRingueComp()
    {
        $crud = new Ring_Comp_crud();
        return $crud->read_one_ringue($this->id);
    }

    public function getRingueCompetidoresDetalhes()
    {
        $crud = new Ring_Comp_crud();
        return $crud->read_competidores_do_ringue($this->id);
    }

    public function getComp($id_comp)
    {
        $crud = new Ring_Comp_crud();
        return $crud->read_one_competidor($id_comp);
    }

    public function getId()
    {
        return $this->id;
    }
}
