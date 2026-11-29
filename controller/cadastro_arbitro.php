<?php

require_once __DIR__ . "/../model/arbitro.class.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

$model = new Arbitro();

$model->setName(trim((string)($_POST["name"] ?? '')));
$model->setAge((int)($_POST["age"] ?? 0));
$model->setGraduation((int)($_POST["graduation"] ?? 0));
$model->setGalao((int)($_POST["galao"] ?? 0));
$model->setRodada((int)($_POST["rodada"] ?? 1));
$model->setSchool(trim((string)($_POST["school"] ?? '')));
$model->setState(trim((string)($_POST["state"] ?? '')));
$model->setContry(trim((string)($_POST["contry"] ?? '')));

$model->insertArbitro();

header('Location: ../index.html');
exit;
