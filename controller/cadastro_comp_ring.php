<?php

require_once __DIR__ . "/../model/ring_comp.class.php";
require_once __DIR__ . "/../model/planilha_formula.class.php";
require_once __DIR__ . "/../model/planilha_armas.class.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST["ring_id"])) {
    http_response_code(400);
    exit('Ringue inválido.');
}

$ringId = (int)$_POST["ring_id"];
$ringModel = new Ring_Comp();
if (!$ringModel->setRing($ringId)) {
    http_response_code(404);
    exit('Ringue não encontrado.');
}

for ($i = 0; $i < 16; $i++) {
    $compId = $_POST["comp_" . $i] ?? "";
    if ($compId !== "") {
        $ringModel->insertCompRing((int)$compId);
    }
}

$formula = new Formula();
$formula->setId_ringue($ringId);
$formula->create_plan();

$armas = new Armas();
$armas->setId_ringue($ringId);
$armas->create_plan();

header('Location: ../index.html');
exit;
