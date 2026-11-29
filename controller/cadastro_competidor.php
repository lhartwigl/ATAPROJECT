<?php

require_once __DIR__ . "/../model/competidor.class.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

$model = new Competidor();

$model->setName(trim((string)($_POST["name"] ?? '')));
$model->setGenre(trim((string)($_POST["genre"] ?? '')));
$model->setAge((int)($_POST["age"] ?? 0));
$model->setGraduation((int)($_POST["graduation"] ?? 0));
$model->setGalao((int)($_POST["galao"] ?? 0));
$model->setSchool(trim((string)($_POST["school"] ?? '')));
$model->setInstructor(trim((string)($_POST["instructor"] ?? '')));
$model->setCity(trim((string)($_POST["city"] ?? '')));
$model->setState(trim((string)($_POST["state"] ?? '')));
$model->setContry(trim((string)($_POST["contry"] ?? '')));

$model->insertCompetidor();

header('Location: ../index.html');
exit;
