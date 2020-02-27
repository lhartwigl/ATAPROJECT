
<?php

require_once "../../model/planilha_formula.class.php";
require_once "../../model/competidor.class.php";

$crud1 = new Formula();
$crud2 = new Competidor();

$crud1->setId_ringue($_POST['ring']);
$crud1->getId_plan_bd($_POST['ring']);

$plan = $crud1->getPlan($_POST['ring']);

if (!empty($_POST['action'])) {
    switch ($_POST['action']) {
        case 'save_form':
            foreach ($plan as $array) {
                if ($array['soma_notas'] == 0) {
                    $id = $array['id'];
                    break;
                }
            }
            $crud1->setNota_a($_POST['j_a']);
            $crud1->setNota_b($_POST['j_b']);
            $crud1->setNota_c($_POST['j_c']);
            $crud1->update_comp($id);
            break;
    }
}

$aux = array();
foreach ($plan as $array) {
    if ($array['soma_notas'] > -1) {
        if (!empty($aux)) {
            $aux1 = $aux[0];
            if ($array['soma_notas'] > $aux1['soma_notas']) {
                array_unshift($aux, $array);
            } else {
                array_push($aux, $array);
            }
        } else {
            array_push($aux, $array);
        }
    }
}

$plan = $aux;

echo '<table class="judd">';
echo '<tr>';
echo '<th colspan="5">Formula</th>';
echo '</tr>';
echo "<tr>";
echo "<th>Nome</th>";
echo "<th>Juiz A</th>";
echo "<th>Juiz B</th>";
echo "<th>Juiz C</th>";
echo "<th>Soma</th>";
echo "</tr>";
foreach ($plan as $array) {
    echo "<tr>";
    $crud1->setPlan_comp($array['id_competidor']);
    $crud2->setCompetidor($array['id_competidor']);
    echo "<td>" . $crud2->getName() . "</td>";
    if ($crud1->getNota_a() == 0) {
        echo "<td> -/- </td>";
    } else {
        echo "<td> 9." . $crud1->getNota_a() . "</td>";
    }
    if ($crud1->getNota_b() == 0) {
        echo "<td> -/- </td>";
    } else {
        echo "<td> 9." . $crud1->getNota_b() . "</td>";
    }
    if ($crud1->getNota_c() == 0) {
        echo "<td> -/- </td>";
    } else {
        echo "<td> 9." . $crud1->getNota_c() . "</td>";
    }
    $crud1->setSoma();
    echo "<td>" . $crud1->getSoma() . "</td>";
    echo "</tr>";
}
echo "</table>";

echo '<table class="winners">';
echo '<tr>';
echo '<th colspan="5">Vencedores</th>';
echo '</tr>';
echo "<tr>";
echo "<th>Nome</th>";
echo "<th>Colocação</th>";
echo "</tr>";
$cout = count($plan);
if ($cout > 4) {
    $n = 4;
} else {
    $n = $cout;
}
for ($i = 0; $i < $n; $i++) {
    $array = $plan[$i];
    echo "<tr>";
    $crud2->setCompetidor($array['id_competidor']);
    echo "<td>" . $crud2->getName() . "</td>";
    $aux = $i + 1;
    echo '<td>' . $aux . 'º</td>';
    echo "</tr>";
}
echo "</table>";
