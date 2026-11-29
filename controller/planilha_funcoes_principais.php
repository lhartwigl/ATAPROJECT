<?php

require_once __DIR__ . "/../model/planilha_combat.class.php";
require_once __DIR__ . "/../model/planilha_armas.class.php";
require_once __DIR__ . "/../model/planilha_formula.class.php";
require_once __DIR__ . "/../model/planilha_sparring.class.php";

class Fun_plan
{
    private $id_planilha_spa;
    private $id_planilha_com;

    public function delete_form($id_ringue)
    {
        $crud = new Formula();
        $crud->getId_plan_bd($id_ringue);
        $crud->delete_id_plan();
    }

    public function delete_arm($id_ringue)
    {
        $crud = new Armas();
        $crud->getId_plan_bd($id_ringue);
        $crud->delete_id_plan();
    }

    public function delete_spa($id_ringue)
    {
        $crud = new Sparring();
        $crud->getId_plan_bd($id_ringue);
        $crud->delete_id_plan();
    }

    public function delete_com($id_ringue)
    {
        $crud = new Combat();
        $crud->getId_plan_bd($id_ringue);
        $crud->delete_id_plan();
    }

    public function create_form($id_ringue)
    {
        $crud = new Formula();
        $crud->setId_ringue($id_ringue);
        $crud->create_plan();
    }

    public function create_arm($id_ringue)
    {
        $crud = new Armas();
        $crud->setId_ringue($id_ringue);
        $crud->create_plan();
    }

    public function setNotas_form($a, $b, $c, $id_comp)
    {
        $crud = new Formula();
        $crud->setNota_a($a);
        $crud->setNota_b($b);
        $crud->setNota_c($c);
        $crud->update_comp($id_comp);
    }

    public function setNotas_arm($a, $b, $c, $id_comp)
    {
        $crud = new Armas();
        $crud->setNota_a($a);
        $crud->setNota_b($b);
        $crud->setNota_c($c);
        $crud->update_comp($id_comp);
    }

    private function resolveChaveInicial(int $quantidadeCompetidores): int
    {
        $map = [
            1 => 16,
            2 => 16,
            3 => 14,
            4 => 13,
            5 => 12,
            6 => 11,
            7 => 10,
            8 => 9,
            9 => 8,
            10 => 7,
            11 => 6,
            12 => 5,
            13 => 4,
            14 => 3,
            15 => 2,
            16 => 1,
        ];
        return $map[$quantidadeCompetidores] ?? 1;
    }

    private function createBracketMatches(Sparring $model, $id_ringue, array $array_chaves_basicas): int
    {
        $model->setId_ringue($id_ringue);
        $model->create_plan();
        $planilhaId = (int)$model->getId_planilha();

        $quanti = 0;
        foreach ($array_chaves_basicas as $pair) {
            foreach ($pair as $value) {
                if (!empty($value)) {
                    $quanti++;
                }
            }
        }

        if ($quanti === 0) {
            return $planilhaId;
        }

        $chave_min = $this->resolveChaveInicial($quanti);
        $totalPairs = count($array_chaves_basicas);

        for ($idx = 0; $idx < $totalPairs; $idx++) {
            $pair = $array_chaves_basicas[$idx];
            if (empty($pair)) {
                continue;
            }
            $tipoChave = min(16, $chave_min + $idx);
            $compVer = $pair[0];
            $compBra = (count($pair) >= 2) ? $pair[1] : "PASS";
            $this->insertBracketMatch($model, $planilhaId, $compVer, $compBra, $tipoChave);
        }

        return $planilhaId;
    }

    private function insertBracketMatch(Sparring $model, int $planilhaId, $id_comp_ver, $id_comp_bra, $chave): void
    {
        $model->setId_planilha($planilhaId);
        $model->setTipo_chave($chave);
        $model->setId_comp_bra($id_comp_bra === "PASS" ? -1 : $id_comp_bra);
        $model->setId_comp_ver($id_comp_ver);
        $model->insert_luta();
    }

    public function create_spa($id_ringue, $array_chaves_basicas)
    {
        $this->id_planilha_spa = $this->createBracketMatches(new Sparring(), $id_ringue, $array_chaves_basicas);
    }

    public function set_chave_spa($id_comp_ver, $id_comp_bra, $chave)
    {
        $this->insertBracketMatch(new Sparring(), (int)$this->id_planilha_spa, $id_comp_ver, $id_comp_bra, $chave);
    }

    public function up_chave_ponto_spa($id_comp_ver, $id_comp_bra, $tipo_chave, $ponto_ver, $adv_ver, $ponto_bra, $adv_bra, $id_planilha = null)
    {
        $crud = new Sparring();
        $crud->setId_planilha($id_planilha ?? $this->id_planilha_spa);
        $crud->setId_comp_ver($id_comp_ver);
        $crud->setId_comp_bra($id_comp_bra);
        $crud->setTipo_chave($tipo_chave);
        $crud->setComp_bra_ponto($ponto_bra);
        $crud->setComp_ver_ponto($ponto_ver);
        $crud->setComp_bra_adv($adv_bra);
        $crud->setComp_ver_adv($adv_ver);
        $crud->setid();
        $crud->up_pontos();
    }

    public function create_com($id_ringue, $array_chaves_basicas)
    {
        $this->id_planilha_com = $this->createBracketMatches(new Combat(), $id_ringue, $array_chaves_basicas);
    }

    public function set_chave_com($id_comp_ver, $id_comp_bra, $chave)
    {
        $this->insertBracketMatch(new Combat(), (int)$this->id_planilha_com, $id_comp_ver, $id_comp_bra, $chave);
    }

    public function up_chave_ponto_com($id_comp_ver, $id_comp_bra, $tipo_chave, $ponto_ver, $adv_ver, $ponto_bra, $adv_bra, $id_planilha = null)
    {
        $crud = new Combat();
        $crud->setId_planilha($id_planilha ?? $this->id_planilha_com);
        $crud->setId_comp_ver($id_comp_ver);
        $crud->setId_comp_bra($id_comp_bra);
        $crud->setTipo_chave($tipo_chave);
        $crud->setComp_bra_ponto($ponto_bra);
        $crud->setComp_ver_ponto($ponto_ver);
        $crud->setComp_bra_adv($adv_bra);
        $crud->setComp_ver_adv($adv_ver);
        $crud->setid();
        $crud->up_pontos();
    }
}
