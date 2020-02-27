<?php

require_once "../model/competidor.class.php";

$model = new Competidor();

$model->setName($_POST["name"]);
$model->setGenre($_POST["genre"]);
$model->setAge($_POST["age"]);
$model->setGraduation($_POST["graduation"]);
$model->setGalao($_POST["galao"]);
$model->setSchool($_POST["school"]);
$model->setInstructor($_POST["instructor"]);
$model->setCity($_POST["city"]);
$model->setState($_POST["state"]);
$model->setContry($_POST["contry"]);

$model->insertCompetidor();

header('Location: ../index.html');
