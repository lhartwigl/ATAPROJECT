<?php

require_once __DIR__ . "/../../model/ring_comp.class.php";
require_once __DIR__ . "/../../model/competidor.class.php";
require_once __DIR__ . "/../../model/helpers.php";

$id = isset($_GET['q']) ? (int)$_GET['q'] : 0;
if ($id <= 0) {
    echo '<p>Ringue inválido.</p>';
    exit;
}

$crud1 = new Ring_Comp();
$crud2 = new Competidor();

if (!$crud1->setRing($id)) {
    echo '<p>Ringue não encontrado.</p>';
    exit;
}

$comp = $crud2->getCompetidores();

echo '<link rel="stylesheet" type="text/css" href="../assets/css/transition.css">';

if (empty($comp)) {
    echo '<p>Não há competidores cadastrados.</p>';
} else {
    echo '<form action="../controller/cadastro_comp_ring.php" method="POST">';
    echo '<div class="box">';
    echo '<input type="hidden" name="ring_id" value="' . h($id) . '">';
    for ($i = 0; $i < 16; $i++) {
        echo '<select name="comp_' . $i . '">';
        echo '<option value="">Vazio</option>';
        foreach ($comp as $array) {
            echo '<option value="' . h($array["id"]) . '">';
            echo 'Nome: ' . h($array["name"]) . ' -/- Idade: ' . h($array["age"]);
            echo '</option>';
        }
        echo '</select><br><br>';
    }
    echo '<button type="submit" class="button button2" formtarget="_self">Registrar</button>';
    echo '</div>';
    echo '</form>';
}
