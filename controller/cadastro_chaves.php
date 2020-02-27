<?php

require_once "planilha_funcoes_principais.php";

$fun = new Fun_plan();

$array = array();
$ring_id = $_POST['ring_id'];
$cat = $_POST['cat'];

for ($i = 1; $i < 9; $i++) {
    if (($_POST['chave-' . $i . 'B'] != 0) && ($_POST['chave-' . $i . 'A'] != 0)) {
        $aux = array();
        array_push($aux, $_POST['chave-' . $i . 'B']);
        array_push($aux, $_POST['chave-' . $i . 'A']);
        array_push($array, $aux);
    } else {
        if ($_POST['chave-' . $i . 'B'] != 0) {
            $aux = array();
            array_push($aux, $_POST['chave-' . $i . 'B']);
            array_push($array, $aux);
        }
        if ($_POST['chave-' . $i . 'A'] != 0) {
            $aux = array();
            array_push($aux, $_POST['chave-' . $i . 'A']);
            array_push($array, $aux);
        }
    }
}

if ($cat == "spa") {
    $fun->create_spa($ring_id, $array);
} else if ($cat == "com") {
    $fun->create_com($ring_id, $array);
}

header('Location: ../index.html');
