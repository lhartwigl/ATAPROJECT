<?php

require_once "CRUD/ringue.crud.class.php";
require_once "CRUD/ringue_competidor.crud.class.php";
//require_once "../controller/planilha_funcoes_principais.php";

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

    /**
     * Get the value of genre
     */
    public function getGenre()
    {
        return $this->genre;
    }

    /**
     * Set the value of genre
     *
     * @return  self
     */
    public function setGenre($genre)
    {
        $this->genre = $genre;

        return $this;
    }

    /**
     * Get the value of age
     */
    public function getAge()
    {
        return $this->age;
    }

    /**
     * Set the value of age
     *
     * @return  self
     */
    public function setAge($age)
    {
        $this->age = $age;

        return $this;
    }

    /**
     * Get the value of graduation
     */
    public function getGraduation()
    {
        return $this->graduation;
    }

    /**
     * Set the value of graduation
     *
     * @return  self
     */
    public function setGraduation($graduation)
    {
        $this->graduation = $graduation;

        return $this;
    }

    /**
     * Get the value of judge_a
     */
    public function getJudge_a()
    {
        return $this->judge_a;
    }

    /**
     * Set the value of judge_a
     *
     * @return  self
     */
    public function setJudge_a($judge_a)
    {
        $this->judge_a = $judge_a;

        return $this;
    }

    /**
     * Get the value of judge_b
     */
    public function getJudge_b()
    {
        return $this->judge_b;
    }

    /**
     * Set the value of judge_b
     *
     * @return  self
     */
    public function setJudge_b($judge_b)
    {
        $this->judge_b = $judge_b;

        return $this;
    }

    /**
     * Get the value of judge_c
     */
    public function getJudge_c()
    {
        return $this->judge_c;
    }

    /**
     * Set the value of judge_c
     *
     * @return  self
     */
    public function setJudge_c($judge_c)
    {
        $this->judge_c = $judge_c;

        return $this;
    }

    /**
     * Get the value of ring_number
     */
    public function getRing_number()
    {
        return $this->ring_number;
    }

    /**
     * Set the value of ring_number
     *
     * @return  self
     */
    public function setRing_number($ring_number)
    {
        $this->ring_number = $ring_number;

        return $this;
    }

    /**
     * Get the value of start_time
     */
    public function getStart_time()
    {
        return $this->start_time;
    }

    /**
     * Set the value of start_time
     *
     * @return  self
     */
    public function setStart_time($start_time)
    {
        $this->start_time = $start_time;

        return $this;
    }

    /**
     * Get the value of finish_time
     */
    public function getFinish_time()
    {
        return $this->finish_time;
    }

    /**
     * Set the value of finish_time
     *
     * @return  self
     */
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
        $ring = $crud->read_one($id);
        $ring = $ring[0];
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
    }

    public function getRing()
    {
        $crud = new Ring_crud();
        $ring = $crud->read_one($this->id);
        $ring = $ring[0];
        return $ring;
    }

    public function getRings()
    {
        $crud = new Ring_crud();
        $rings = $crud->read_all();
        return $rings;
    }

    public function delRing($id)
    {
        $crud = new Fun_plan();
        $crud->delete_form($id);
        $crud->delete_arm($id);
        $crud->delete_spa($id);
        $crud->delete_com($id);
        $crud = new Ring_crud();
        $crud->delete($id);
        $crud = new Ring_Comp_crud();
        $crud->deleteRingue($id);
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
        $comp = $crud->read_all();
        return $comp;
    }

    public function getRingueComp()
    {
        $crud = new Ring_Comp_crud();
        $ring = $crud->read_one_ringue($this->id);
        return $ring;
    }

    public function getComp($id_comp)
    {
        $crud = new Ring_Comp_crud();
        $comp = $crud->read_one_competidor($id_comp);
        return $comp;
    }

    public function getId()
    {
        return $this->id;
    }
}
