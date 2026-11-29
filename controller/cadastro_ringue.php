<?php

require_once __DIR__ . "/../model/ring_comp.class.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

$model = new Ring_Comp();

$model->setGenre(trim((string)($_POST["genre"] ?? '')));
$model->setAge((int)($_POST["age"] ?? 0));
$model->setGraduation((int)($_POST["graduation"] ?? 0));
$model->setJudge_a((int)($_POST["judge_a"] ?? 0));
$model->setJudge_b((int)($_POST["judge_b"] ?? 0));
$model->setJudge_c((int)($_POST["judge_c"] ?? 0));
$model->setRing_number((int)($_POST["ring_number"] ?? 0));
$model->setStart_time(trim((string)($_POST["start_time"] ?? '00:00')));
$model->setFinish_time(trim((string)($_POST["finish_time"] ?? '00:00')));

$model->insertRing();

header('Location: ../index.html');
exit;
