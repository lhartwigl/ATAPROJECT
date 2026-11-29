<?php

require_once __DIR__ . "/CRUD/arbitro.crud.class.php";

class Arbitro
{
    private $id;
    private $name;
    private $age;
    private $graduation;
    private $galao;
    private $rodada;
    private $school;
    private $state;
    private $contry;

    public function getId()
    {
        return $this->id;
    }

    public function getName()
    {
        return $this->name;
    }

    public function setName($name)
    {
        $this->name = $name;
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

    public function getGalao()
    {
        return $this->galao;
    }

    public function setGalao($galao)
    {
        $this->galao = $galao;
        return $this;
    }

    public function getRodada()
    {
        return $this->rodada;
    }

    public function setRodada($rodada)
    {
        $this->rodada = $rodada;
        return $this;
    }

    public function getSchool()
    {
        return $this->school;
    }

    public function setSchool($school)
    {
        $this->school = $school;
        return $this;
    }

    public function getState()
    {
        return $this->state;
    }

    public function setState($state)
    {
        $this->state = $state;
        return $this;
    }

    public function getContry()
    {
        return $this->contry;
    }

    public function setContry($contry)
    {
        $this->contry = $contry;
        return $this;
    }

    public function insertArbitro()
    {
        $crud = new Arb_crud();
        $crud->insert($this->name, $this->age, $this->graduation, $this->galao, $this->rodada, $this->school, $this->state, $this->contry);
    }

    public function setArbitro($id)
    {
        $crud = new Arb_crud();
        $rows = $crud->read_one($id);
        if (empty($rows)) {
            $this->id = null;
            $this->name = null;
            $this->age = null;
            $this->graduation = null;
            $this->galao = null;
            $this->rodada = null;
            $this->school = null;
            $this->state = null;
            $this->contry = null;
            return false;
        }
        $arbitro = $rows[0];
        $this->id = $arbitro["id"];
        $this->setName($arbitro["name"]);
        $this->setAge($arbitro["age"]);
        $this->setGraduation($arbitro["graduation"]);
        $this->setGalao($arbitro["galao"]);
        $this->setRodada($arbitro["rodada"]);
        $this->setSchool($arbitro["school"]);
        $this->setState($arbitro["state"]);
        $this->setContry($arbitro["contry"]);
        return true;
    }

    public function getArbitro()
    {
        $crud = new Arb_crud();
        $rows = $crud->read_one($this->id);
        return $rows[0] ?? [];
    }

    public function getArbitros()
    {
        $crud = new Arb_crud();
        return $crud->read_all();
    }

    public function delArbitro($id)
    {
        $crud = new Arb_crud();
        $crud->delete($id);
    }

    public function upArbitro($id)
    {
        $crud = new Arb_crud();
        $crud->update($this->name, $this->age, $this->graduation, $this->galao, $this->rodada, $this->school, $this->state, $this->contry, $id);
    }
}
