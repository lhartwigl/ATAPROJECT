<?php

require_once "../model/ring_comp.class.php";
require_once "../model/planilha_formula.class.php";
require_once "../model/planilha_armas.class.php";

$crud = new Ring_Comp();
$crud->setRing($_POST["ring_id"]);

for ($i = 0; $i < 16; $i++) {
    if ($_POST["comp_" . $i] != "") {
        $crud->insertCompRing($_POST["comp_" . $i]);
    }
}

$crud = new Formula();

$crud->setId_ringue($_POST['ring_id']);
$crud->create_plan();

$crud = new Armas();

$crud->setId_ringue($_POST['ring_id']);
$crud->create_plan();

header('Location: ../index.html');
