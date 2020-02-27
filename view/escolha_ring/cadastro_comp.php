
<?php

require_once "../../model/ring_comp.class.php";
require_once "../../model/competidor.class.php";


$crud1 = new Ring_Comp();
$crud2 = new Competidor();

$id = $_GET['q'];

$crud1->setRing($id);

$comp = $crud2->getCompetidores();

echo '<link rel="stylesheet" type="text/css" href="../assets/css/transition.css">';

if (empty($comp)) {
    echo '<label>Nao tem competidor cadastrado<labe/>';
} else {
    echo '<form action="../controller/cadastro_comp_ring.php" method="POST">';
    echo "<div class='box'>";
    echo '<input type="hidden" name="ring_id" value="' . $id . '">';
    for ($i = 0; $i < 16; $i++) {
        echo '<select name="comp_' . $i . '">';
        echo '<option value="">Vazio</option>';
        foreach ($comp as $array) {
            echo '<option value="' . $array["id"] . '">';
            echo "nome: " . $array["name"];
            echo " -/- idade: " . $array["age"];
            echo "</option>";
        }
        echo '</select>';
        echo "<br/>";
        echo "<br/>";
    }
    echo '<button type="submit" class="button button2" formtarget="_self">Registrar</button>';
    echo "</form>";
    echo "</div>";
}

