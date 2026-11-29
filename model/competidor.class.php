<?php

require_once __DIR__ . "/CRUD/competidor.crud.class.php";

class Competidor
{
    private $name;
    private $genre;
    private $age;
    private $graduation;
    private $galao;
    private $school;
    private $instructor;
    private $city;
    private $state;
    private $contry;

    public function getName()
    {
        return $this->name;
    }

    public function setName($name)
    {
        $this->name = $name;
        return $this;
    }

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

    public function getGalao()
    {
        return $this->galao;
    }

    public function setGalao($galao)
    {
        $this->galao = $galao;
        return $this;
    }

    public function getInstructor()
    {
        return $this->instructor;
    }

    public function setInstructor($instructor)
    {
        $this->instructor = $instructor;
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

    public function getCity()
    {
        return $this->city;
    }

    public function setCity($city)
    {
        $this->city = $city;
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

    public function insertCompetidor()
    {
        $crud = new Comp_crud();
        $crud->insert($this->name, $this->genre, $this->age, $this->graduation, $this->galao, $this->school, $this->instructor, $this->city, $this->state, $this->contry);
    }

    public function setCompetidor($id)
    {
        $crud = new Comp_crud();
        $rows = $crud->read_one($id);
        if (empty($rows)) {
            $this->name = ((int)$id === -1) ? 'PASS (W.O.)' : '';
            $this->genre = null;
            $this->age = null;
            $this->graduation = null;
            $this->galao = null;
            $this->school = null;
            $this->instructor = null;
            $this->city = null;
            $this->state = null;
            $this->contry = null;
            return false;
        }
        $competidor = $rows[0];
        $this->setName($competidor["name"]);
        $this->setGenre($competidor["genre"]);
        $this->setAge($competidor["age"]);
        $this->setGraduation($competidor["graduation"]);
        $this->setGalao($competidor["galao"]);
        $this->setSchool($competidor["school"]);
        $this->setInstructor($competidor["instructor"]);
        $this->setCity($competidor["city"]);
        $this->setState($competidor["state"]);
        $this->setContry($competidor["contry"]);
        return true;
    }

    public function getCompetidores()
    {
        $crud = new Comp_crud();
        return $crud->read_all();
    }

    public function delCompetidor($id)
    {
        $crud = new Comp_crud();
        $crud->delete($id);
    }

    public function upCompetidor($id)
    {
        $crud = new Comp_crud();
        $crud->update($this->name, $this->genre, $this->age, $this->graduation, $this->galao, $this->school, $this->instructor, $this->city, $this->state, $this->contry, $id);
    }
}
