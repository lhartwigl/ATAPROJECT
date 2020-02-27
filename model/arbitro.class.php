<?php

require_once "CRUD/arbitro.crud.class.php";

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

    /**
     * Get the value of name
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Set the value of name
     *
     * @return  self
     */
    public function setName($name)
    {
        $this->name = $name;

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
     * Get the value of galao
     */
    public function getGalao()
    {
        return $this->galao;
    }

    /**
     * Set the value of galao
     *
     * @return  self
     */
    public function setGalao($galao)
    {
        $this->galao = $galao;

        return $this;
    }

    /**
     * Get the value of rodada
     */
    public function getRodada()
    {
        return $this->rodada;
    }

    /**
     * Set the value of rodada
     *
     * @return  self
     */
    public function setRodada($rodada)
    {
        $this->rodada = $rodada;

        return $this;
    }

    /**
     * Get the value of school
     */
    public function getSchool()
    {
        return $this->school;
    }

    /**
     * Set the value of school
     *
     * @return  self
     */
    public function setSchool($school)
    {
        $this->school = $school;

        return $this;
    }

    /**
     * Get the value of state
     */
    public function getState()
    {
        return $this->state;
    }

    /**
     * Set the value of state
     *
     * @return  self
     */
    public function setState($state)
    {
        $this->state = $state;

        return $this;
    }

    /**
     * Get the value of contry
     */
    public function getContry()
    {
        return $this->contry;
    }

    /**
     * Set the value of contry
     *
     * @return  self
     */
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
        $data = new Arbitro();
        $arbitro = $crud->read_one($id);
        $arbitro = $arbitro[0];
        $this->id = $id;
        $data->setName($arbitro["name"]);
        $data->setAge($arbitro["age"]);
        $data->setGraduation($arbitro["graduation"]);
        $data->setGalao($arbitro["galao"]);
        $data->setRodada($arbitro["rodada"]);
        $data->setSchool($arbitro["school"]);
        $data->setState($arbitro["state"]);
        $data->setContry($arbitro["contry"]);
    }

    public function getArbitro()
    {
        $crud = new Arb_crud();
        $data = new Arbitro();
        $arbitro = $crud->read_one($this->id);
        $arbitro = $arbitro[0];
        return $arbitro;
    }

    public function getArbitros()
    {
        $crud = new Arb_crud();
        $arbitroes = $crud->read_all();
        return $arbitroes;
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
