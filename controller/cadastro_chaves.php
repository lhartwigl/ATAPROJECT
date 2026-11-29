<?php

require_once __DIR__ . "/planilha_funcoes_principais.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['ring_id']) || empty($_POST['cat'])) {
    http_response_code(400);
    exit('Dados inválidos para criação de chaves.');
}

$fun = new Fun_plan();

$array = array();
$ring_id = (int)$_POST['ring_id'];
$cat = $_POST['cat'];

for ($i = 1; $i < 9; $i++) {
    $compB = (int)($_POST['chave-' . $i . 'B'] ?? 0);
    $compA = (int)($_POST['chave-' . $i . 'A'] ?? 0);

    if ($compB !== 0 && $compA !== 0) {
        $array[] = array($compB, $compA);
    } else {
        if ($compB !== 0) {
            $array[] = array($compB);
        }
        if ($compA !== 0) {
            $array[] = array($compA);
        }
    }
}

if ($cat === "spa") {
    $fun->create_spa($ring_id, $array);
} elseif ($cat === "com") {
    $fun->create_com($ring_id, $array);
}

header('Location: ../index.html');
exit;
