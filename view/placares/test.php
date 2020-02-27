<?php

require_once "../../model/tempo.class.php";
require_once "../../model/ring_comp.class.php";

$crud = new Temp();
$crud2 = new Ring_Comp();

$crud2->setRing($_POST['ring']);
$crud->set_info($crud2->getRing_number());

switch ($crud->getCategoria()) {
    case 1:
        require "categorias/formula.php";
        break;
    case 2:
        require "categorias/armas.php";
        break;
    case 3:
        require "categorias/sparring.php";
        break;
    case 4:
        require "categorias/combat.php";
        break;
}

$post_data = $_POST['ring'];
$filename = 'ring_info.txt';
$handle = fopen($filename, "w");
if (empty($post_data)) {
    fwrite($handle, $post_data);
}
if (!empty($post_data)) {
    fwrite($handle, $post_data);
}
fclose($handle);
