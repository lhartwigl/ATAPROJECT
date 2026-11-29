<?php

require_once __DIR__ . "/CRUD/tempo.crud.class.php";

class Temp
{
    public const DEFAULT_DURATION_SECONDS = 120;

    private $mim = 2;
    private $sec = 0;
    private $running = 1; // 0 = rodando, 1 = pausado
    private $numero_ring;
    private $categoria;
    private $chave;
    private $remaining_seconds = self::DEFAULT_DURATION_SECONDS;
    private $started_at = null;

    public function getMim()
    {
        return (int)$this->mim;
    }

    public function setMim($mim)
    {
        $this->mim = (int)$mim;
        $this->remaining_seconds = ($this->mim * 60) + (int)$this->sec;
        return $this;
    }

    public function getSec()
    {
        return (int)$this->sec;
    }

    public function setSec($sec)
    {
        $this->sec = (int)$sec;
        $this->remaining_seconds = ((int)$this->mim * 60) + $this->sec;
        return $this;
    }

    public function getRunning()
    {
        return (int)$this->running;
    }

    public function setRunning($running)
    {
        $this->running = (int)$running;
        return $this;
    }

    public function getNumero_ring()
    {
        return $this->numero_ring;
    }

    public function setNumero_ring($numero_ring)
    {
        $this->numero_ring = $numero_ring;
        return $this;
    }

    public function getCategoria()
    {
        return $this->categoria;
    }

    public function setCategoria($categoria)
    {
        $this->categoria = $categoria;
        return $this;
    }

    public function getChave()
    {
        return $this->chave;
    }

    public function setChave($chave)
    {
        $this->chave = $chave;
        return $this;
    }

    public function getRemainingSeconds(?int $now = null): int
    {
        $remaining = (int)$this->remaining_seconds;
        if ((int)$this->running === 0 && $this->started_at !== null) {
            $currentTime = $now ?? time();
            $elapsed = max(0, $currentTime - (int)$this->started_at);
            $remaining = max(0, $remaining - $elapsed);
        }
        return $remaining;
    }

    public function getFormattedTime(?int $now = null): string
    {
        $remaining = $this->getRemainingSeconds($now);
        $mim = intdiv($remaining, 60);
        $sec = $remaining % 60;
        return sprintf('%02d:%02d', $mim, $sec);
    }

    public function cria_luta()
    {
        $crud = new Temp_crud();
        $this->remaining_seconds = self::DEFAULT_DURATION_SECONDS;
        $this->mim = intdiv($this->remaining_seconds, 60);
        $this->sec = $this->remaining_seconds % 60;
        $this->running = 1;
        $this->started_at = null;

        $info = $crud->read_one($this->numero_ring);
        if (!empty($info)) {
            if ($this->categoria === null) {
                $this->categoria = $info[0]['categoria'];
            }
            $crud->delete($this->numero_ring);
        }
        $crud->insert_chave(
            $this->numero_ring,
            $this->mim,
            $this->sec,
            $this->running,
            $this->categoria,
            $this->chave,
            $this->remaining_seconds,
            $this->started_at
        );
    }

    public function set_info($numero_ring)
    {
        $crud = new Temp_crud();
        $rows = $crud->read_one($numero_ring);
        if (empty($rows)) {
            $this->numero_ring = $numero_ring;
            $this->cria_luta();
            return;
        }
        $info = $rows[0];
        $this->numero_ring = $info["numero_ringue"];
        $this->mim = (int)$info["mim"];
        $this->sec = (int)$info["sec"];
        $this->running = (int)$info["running"];
        $this->categoria = $info["categoria"];
        $this->chave = $info["chave"] ?? null;
        $this->remaining_seconds = isset($info["remaining_seconds"])
            ? (int)$info["remaining_seconds"]
            : (($this->mim * 60) + $this->sec);
        $this->started_at = isset($info["started_at"]) && $info["started_at"] !== null
            ? (int)$info["started_at"]
            : null;
    }

    public function return_info(?int $now = null)
    {
        $remaining = $this->getRemainingSeconds($now);
        return array(
            "numero_ring" => $this->numero_ring,
            "mim" => intdiv($remaining, 60),
            "sec" => $remaining % 60,
            "running" => $this->running,
            "categoria" => $this->categoria
        );
    }

    public function run(?int $now = null)
    {
        if ((int)$this->running === 0 && $this->started_at !== null) {
            return;
        }
        $remaining = $this->getRemainingSeconds($now);
        if ($remaining <= 0) {
            $this->pause($now);
            return;
        }
        $this->running = 0;
        $this->remaining_seconds = $remaining;
        $this->mim = intdiv($remaining, 60);
        $this->sec = $remaining % 60;
        $this->started_at = $now ?? time();

        $crud = new Temp_crud();
        $crud->up_timer_state($this->mim, $this->sec, $this->running, $this->remaining_seconds, $this->started_at, $this->numero_ring);
    }

    public function pause(?int $now = null)
    {
        $remaining = $this->getRemainingSeconds($now);
        $this->running = 1;
        $this->remaining_seconds = $remaining;
        $this->mim = intdiv($remaining, 60);
        $this->sec = $remaining % 60;
        $this->started_at = null;

        $crud = new Temp_crud();
        $crud->up_timer_state($this->mim, $this->sec, $this->running, $this->remaining_seconds, $this->started_at, $this->numero_ring);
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
        $crud->update($this->mim, $this->sec, $this->running, $this->categoria, $this->numero_ring, $this->remaining_seconds, $this->started_at);
    }

    public function up_cat()
    {
        $crud = new Temp_crud();
        $crud->up_categoria($this->categoria, $this->numero_ring);
    }
}
