<?php

require_once "../model/ring_comp.class.php";

$model = new Ring_Comp();

$model->setGenre($_POST["genre"]);
$model->setAge($_POST["age"]);
$model->setGraduation($_POST["graduation"]);
$model->setJudge_a($_POST["judge_a"]);
$model->setJudge_b($_POST["judge_b"]);
$model->setJudge_c($_POST["judge_a"]);
$model->setRing_number($_POST["ring_number"]);
$model->setStart_time($_POST["start_time"]);
$model->setFinish_time($_POST["finish_time"]);

$model->insertRing();

header('Location: ../index.html');
