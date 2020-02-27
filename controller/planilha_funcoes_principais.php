<?php

require_once "../model/planilha_combat.class.php";
require_once "../model/planilha_armas.class.php";
require_once "../model/planilha_formula.class.php";
require_once "../model/planilha_sparring.class.php";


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

    public function create_spa($id_ringue, $array_chaves_basicas) //cria no bd
    {
        $crud = new Sparring();

        $crud->setId_ringue($id_ringue);
        $crud->create_plan();
        $this->id_planilha_spa = $crud->getId_planilha();

        $quanti = 0;

        foreach ($array_chaves_basicas as $array) {
            foreach ($array as $key => $value) {
                if (!empty($value)) {
                    $quanti++;
                }
            }
        }
        switch ($quanti) {
            case 1:
                $livre = 0;
                $chave_mim = 16;
                break;
            case 2:
                $livre = 0;
                $chave_mim = 16;
                break;
            case 3:
                $livre = 1;
                $chave_mim = 14;
                break;
            case 4:
                $livre = 0;
                $chave_mim = 13;
                break;
            case 5:
                $livre = 3;
                $chave_mim = 12;
                break;
            case 6:
                $livre = 2;
                $chave_mim = 11;
                break;
            case 7:
                $livre = 1;
                $chave_mim = 10;
                break;
            case 8:
                $livre = 0;
                $chave_mim = 9;
                break;
            case 9:
                $livre = 7;
                $chave_mim = 8;
                break;
            case 10:
                $livre = 6;
                $chave_mim = 7;
                break;
            case 11:
                $livre = 5;
                $chave_mim = 6;
                break;
            case 12:
                $livre = 4;
                $chave_mim = 5;
                break;
            case 13:
                $livre = 3;
                $chave_mim = 4;
                break;
            case 14:
                $livre = 2;
                $chave_mim = 3;
                break;
            case 15:
                $livre = 1;
                $chave_mim = 2;
                break;
            case 16:
                $livre = 0;
                $chave_mim = 1;
                break;
        }
        $array = array();
        $aux = 0;
        for ($i = $chave_mim; $i < 17; $i += 2) {
            $array = $array_chaves_basicas[$aux];
            $aux++;
            if (!empty($array)) {
                $veri = count($array);
                if ($veri == 2) {
                    $this->set_chave_spa($array[0], $array[1], $i);
                    $array = array();
                } else {
                    $this->set_chave_spa($array[0], "PASS", $i);
                    $array = array();
                }
            }
        }
    }

    public function set_chave_spa($id_comp_ver, $id_comp_bra, $chave)
    {
        $crud = new Sparring();
        $crud->setId_planilha($this->id_planilha_spa);
        $crud->setTipo_chave($chave);
        if ($id_comp_bra == "PASS") {
            $crud->setId_comp_bra(-1);
        } else {
            $crud->setId_comp_bra($id_comp_bra);
        }
        $crud->setId_comp_ver($id_comp_ver);
        $crud->insert_luta();
    }

    public function up_chave_ponto_spa($id_comp_ver, $id_comp_bra, $tipo_chave, $ponto_ver, $adv_ver, $ponto_bra, $adv_bra)
    {
        $crud = new Sparring();
        $crud->setId_comp_ver($id_comp_ver);
        $crud->setId_comp_bra($id_comp_bra);
        $crud->setTipo_chave($tipo_chave);
        $crud->setComp_bra_ponto($ponto_bra);
        $crud->setComp_ver_ponto($ponto_ver);
        $crud->setComp_bra_adv($adv_bra);
        $crud->setComp_ver_adv($adv_ver);
        $crud->setId();
        $crud->up_pontos();
    }

    public function create_com($id_ringue, $array_chaves_basicas) //cria no bd
    {
        $crud = new Combat();

        $crud->setId_ringue($id_ringue);
        $crud->create_plan();
        $this->id_planilha_com = $crud->getId_planilha();

        $quanti = 0;

        foreach ($array_chaves_basicas as $array) {
            foreach ($array as $key => $value) {
                if (!empty($value)) {
                    $quanti++;
                }
            }
        }
        switch ($quanti) {
            case 1:
                $livre = 0;
                $chave_mim = 16;
                break;
            case 2:
                $livre = 0;
                $chave_mim = 16;
                break;
            case 3:
                $livre = 1;
                $chave_mim = 14;
                break;
            case 4:
                $livre = 0;
                $chave_mim = 13;
                break;
            case 5:
                $livre = 3;
                $chave_mim = 12;
                break;
            case 6:
                $livre = 2;
                $chave_mim = 11;
                break;
            case 7:
                $livre = 1;
                $chave_mim = 10;
                break;
            case 8:
                $livre = 0;
                $chave_mim = 9;
                break;
            case 9:
                $livre = 7;
                $chave_mim = 8;
                break;
            case 10:
                $livre = 6;
                $chave_mim = 7;
                break;
            case 11:
                $livre = 5;
                $chave_mim = 6;
                break;
            case 12:
                $livre = 4;
                $chave_mim = 5;
                break;
            case 13:
                $livre = 3;
                $chave_mim = 4;
                break;
            case 14:
                $livre = 2;
                $chave_mim = 3;
                break;
            case 15:
                $livre = 1;
                $chave_mim = 2;
                break;
            case 16:
                $livre = 0;
                $chave_mim = 1;
                break;
        }
        $array = array();
        $aux = 0;
        for ($i = $chave_mim; $i < 17; $i++) {
            echo $aux;
            $array = $array_chaves_basicas[$aux];
            $aux++;
            if (!empty($array)) {
                $veri = count($array);
                if ($veri == 2) {
                    $this->set_chave_com($array[0], $array[1], $i);
                    $array = array();
                } else {
                    $this->set_chave_com($array[0], "PASS", $i);
                    $array = array();
                }
            }
        }
    }

    public function set_chave_com($id_comp_ver, $id_comp_bra, $chave)
    {
        $crud = new Combat();
        $crud->setId_planilha($this->id_planilha_com);
        $crud->setTipo_chave($chave);
        if ($id_comp_bra == "PASS") {
            $crud->setId_comp_bra(-1);
        } else {
            $crud->setId_comp_bra($id_comp_bra);
        }
        $crud->setId_comp_ver($id_comp_ver);
        $crud->insert_luta();
    }

    public function up_chave_ponto_com($id_comp_ver, $id_comp_bra, $tipo_chave, $ponto_ver, $adv_ver, $ponto_bra, $adv_bra)
    {
        $crud = new Combat();
        $crud->setId_comp_ver($id_comp_ver);
        $crud->setId_comp_bra($id_comp_bra);
        $crud->setTipo_chave($tipo_chave);
        $crud->setComp_bra_ponto($ponto_bra);
        $crud->setComp_ver_ponto($ponto_ver);
        $crud->setComp_bra_adv($adv_bra);
        $crud->setComp_ver_adv($adv_ver);
        $crud->setId();
        $crud->up_pontos();
    }
}
