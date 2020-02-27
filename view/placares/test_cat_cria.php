<?php

/*require_once "../../model/planilha_formula.class.php";
require_once "../../model/planilha_armas.class.php";

$crud = new Formula();

$crud->setId_ringue(2);
$crud->create_plan();

$crud = new Armas();

$crud->setId_ringue(2);
$crud->create_plan();*/

require_once "../../model/planilha_sparring.class.php";

$crud = new Sparring();

$crud->setPlan_id(1, 1);

$plan = $crud->get_plan();

echo "<pre>";
print_r($plan);
echo "</pre>";

echo "<pre>";
print_r($crud->get_chave(1));
echo "</pre>";

$crud->set_chave();

echo $crud->getComp_bra_adv();
$crud->setComp_bra_ponto(1);
$crud->setComp_bra_adv(1);
$crud->setComp_ver_ponto(1);
$crud->setComp_ver_adv(1);
$crud->up_pontos();
