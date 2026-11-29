<?php

require_once __DIR__ . "/../../model/tempo.class.php";
require_once __DIR__ . "/../../model/ring_comp.class.php";

$ringId = isset($_POST['ring']) ? (int)$_POST['ring'] : 0;
if ($ringId <= 0) {
    echo '<p>Selecione um ringue válido.</p>';
    exit;
}

$ringModel = new Ring_Comp();
if (!$ringModel->setRing($ringId)) {
    echo '<p>Ringue não encontrado.</p>';
    exit;
}

$timer = new Temp();
$timer->set_info($ringModel->getRing_number());

switch ((int)$timer->getCategoria()) {
    case 1:
        require __DIR__ . "/categorias/formula.php";
        break;
    case 2:
        require __DIR__ . "/categorias/armas.php";
        break;
    case 3:
        require __DIR__ . "/categorias/sparring.php";
        break;
    case 4:
        require __DIR__ . "/categorias/combat.php";
        break;
    default:
        echo '<p>Nenhuma categoria ativa neste ringue.</p>';
        break;
}
