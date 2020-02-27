
<?php

require_once "../../model/planilha_sparring.class.php";
require_once "../../model/competidor.class.php";

$crud1 = new Sparring();

$crud1->setId_ringue($_POST['ring']);
$crud1->getId_plan_bd($_POST['ring']);

$plan = $crud1->get_plan();

if (!empty($_POST['action'])) {
    switch ($_POST['action']) {
        case 'save_spa':
            $aux = 20;
            foreach ($plan as $array) {
                if (($array['tipo_chave'] < $aux) && (empty($array['completo']))) {
                    $chave_id = $array['id'];
                    $planilha_id = $array['id_planilha'];
                    $aux = $array['tipo_chave'];
                }
            }
            $p_v = $_POST['p_v'];
            $a_v = $_POST['a_v'];
            $p_b = $_POST['p_b'];
            $a_b = $_POST['a_b'];
            $crud1->setPlan_id($chave_id, $planilha_id);
            $crud1->set_chave();
            $crud1->setComp_bra_ponto($p_b);
            $crud1->setComp_bra_adv($a_b);
            $crud1->setComp_ver_ponto($p_v);
            $crud1->setComp_ver_adv($a_v);
            $crud1->up_pontos();
            break;
        case 'troca_spa':
            $aux = 20;
            foreach ($plan as $array) {
                if (($array['tipo_chave'] < $aux) && (empty($array['completo']))) {
                    $chave_id = $array['id'];
                    $planilha_id = $array['id_planilha'];
                    $aux = $array['tipo_chave'];
                }
            }
            $crud1->setPlan_id($chave_id, $planilha_id);
            $crud1->set_chave();
            $crud1->complete();
            break;
    }
}
echo '<span class="titletela"> Sparring </span>';

$aux = 20;
foreach ($plan as $array) {
    if (($array['tipo_chave'] < $aux) && (empty($array['completo']))) {
        $chave_id = $array['id'];
        $planilha_id = $array['id_planilha'];
        $aux = $array['tipo_chave'];
    }
}
$crud1->setPlan_id($chave_id, $planilha_id);
$crud1->set_chave();
echo '<div class="ver_pontos">';
echo $crud1->getComp_ver_ponto();
echo '</div>';
echo '<div class="b_pontos">';
echo $crud1->getComp_bra_ponto();
echo '</div>';
require_once "crono.php";



///echo '<section class="show">';

echo '<table class="show">';
echo '<tr class="mostra">';
echo "<th>Competidor Branco</th>";
echo "<th>Pontos</th>";
echo "<th>Advertencias</th>";



//echo '<tr  class="mostra2">';
echo '<th class="ver">Competidor Vermelho</th>';
echo '<th class="ver">Pontos</th>';
echo '<th class="ver">Advertencias</th>';
echo "</tr>";

foreach ($plan as $array) {
    $crud2 = new Competidor();
    echo "<tr>";
    $crud1->setPlan_id($array['id'], $array['id_planilha']);
    $crud2->setCompetidor($array['id_competidor_branco']);
    echo "<td>" . $crud2->getName() . "</td>";
    echo "<td>" . $crud1->getComp_bra_ponto() . "</td>";
    echo "<td>" . $crud1->getComp_bra_adv() . "</td>";
    $crud2->setCompetidor($array['id_competidor_vermelho']);
    echo "<td>" . $crud2->getName() . "</td>";
    echo "<td>" . $crud1->getComp_ver_ponto() . "</td>";
    echo "<td>" . $crud1->getComp_ver_adv() . "</td>";
    echo "</tr>";
}
echo "</table>";
//echo "</section>";
