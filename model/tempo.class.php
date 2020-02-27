<?php

require_once "CRUD/tempo.crud.class.php";

class Temp
{

    private $mim;
    private $sec;
    private $running;
    private $numero_ring;
    private $categoria;
    private $chave;

    /**
     * Get the value of mim
     */
    public function getMim()
    {
        return $this->mim;
    }

    /**
     * Set the value of mim
     *
     * @return  self
     */
    public function setMim($mim)
    {
        $this->mim = $mim;

        return $this;
    }

    /**
     * Get the value of sec
     */
    public function getSec()
    {
        return $this->sec;
    }

    /**
     * Set the value of sec
     *
     * @return  self
     */
    public function setSec($sec)
    {
        $this->sec = $sec;

        return $this;
    }

    /**
     * Get the value of running
     */
    public function getRunning()
    {
        return $this->running;
    }

    /**
     * Set the value of running
     *
     * @return  self
     */
    public function setRunning($running)
    {
        $this->running = $running;

        return $this;
    }

    /**
     * Get the value of numero_ring
     */
    public function getNumero_ring()
    {
        return $this->numero_ring;
    }

    /**
     * Set the value of numero_ring
     *
     * @return  self
     */
    public function setNumero_ring($numero_ring)
    {
        $this->numero_ring = $numero_ring;

        return $this;
    }

    /**
     * Get the value of categoria
     */
    public function getCategoria()
    {
        return $this->categoria;
    }

    /**
     * Set the value of categoria
     *
     * @return  self
     */
    public function setCategoria($categoria)
    {
        $this->categoria = $categoria;

        return $this;
    }

    /**
     * Get the value of chave
     */
    public function getChave()
    {
        return $this->chave;
    }

    /**
     * Set the value of chave
     *
     * @return  self
     */
    public function setChave($chave)
    {
        $this->chave = $chave;

        return $this;
    }

    public function cria_luta()
    {
        $crud = new Temp_crud();
        $this->mim = 2;
        $this->sec = 0;
        $this->running = 1;
        $info = $crud->read_one($this->numero_ring);
        if (!empty($info)) {
            $crud->delete($this->numero_ring);
        }
        $crud->insert_chave($this->numero_ring, $this->mim, $this->sec, $this->running, $this->categoria, $this->chave);
        $this->set_info($this->numero_ring);
    }

    public function set_info($numero_ring)
    {
        $crud = new Temp_crud();
        $info = $crud->read_one($numero_ring);
        if (empty($info)) {
            $this->numero_ring = $numero_ring;
            $this->cria_luta();
        } else {
            $info = $info[0];
        }
        $this->numero_ring = $info["numero_ringue"];
        $this->mim = $info["mim"];
        $this->sec = $info["sec"];
        $this->running = $info["running"];
        $this->categoria = $info["categoria"];
    }

    public function return_info()
    {
        return array(
            "numero_ring" => $this->numero_ring,
            "mim" => $this->mim,
            "sec" => $this->sec,
            "running" => $this->running,
            "categoria" => $this->categoria
        );
    }

    public function run()
    {
        $crud = new Temp_crud();
        $crud->up_running(0, $this->numero_ring);
        $this->running = 0;
    }

    public function pause()
    {
        $crud = new Temp_crud();
        $crud->up_running(1, $this->numero_ring);
        $this->running = 1;
    }

    public function read()
    {
        $crud = new Temp_crud();
        return $crud->read_one($this->numero_ring);
    }

    public function delete()
    {
        $crud = new Temp_crud();
        $crud->delete($this->numero_ring);
    }

    public function update()
    {
        $crud = new Temp_crud();
        $crud->update($this->mim, $this->sec, $this->running, $this->categoria, $this->numero_ring);
    }

    public function up_cat()
    {
        $crud = new Temp_crud();
        $crud->up_categoria($this->categoria, $this->numero_ring);
    }
}
