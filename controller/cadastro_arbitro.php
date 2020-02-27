<?php

require_once "../model/arbitro.class.php";

$model = new Arbitro();

$model->setName($_POST["name"]);
$model->setAge($_POST["age"]);
$model->setGraduation($_POST["graduation"]);
$model->setGalao($_POST["galao"]);
$model->setRodada($_POST["rodada"]);
$model->setSchool($_POST["school"]);
$model->setState($_POST["state"]);
$model->setContry($_POST["contry"]);

$model->insertArbitro();

header('Location: ../index.html');
