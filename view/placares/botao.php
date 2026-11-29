<?php

require_once __DIR__ . "/../../model/tempo.class.php";
require_once __DIR__ . "/../../model/ring_comp.class.php";
require_once __DIR__ . "/../../model/planilha_sparring.class.php";
require_once __DIR__ . "/../../model/planilha_combat.class.php";
require_once __DIR__ . "/../../model/competidor.class.php";
require_once __DIR__ . "/../../model/helpers.php";

$ringId = isset($_POST['ring']) ? (int)$_POST['ring'] : 0;
$cat = isset($_POST['cat']) ? (int)$_POST['cat'] : 0;

if ($ringId <= 0) {
    echo 'Ringue inválido.';
    exit;
}

$ringModel = new Ring_Comp();
if (!$ringModel->setRing($ringId)) {
    echo 'Ringue não encontrado.';
    exit;
}

$timer = new Temp();
$timer->set_info($ringModel->getRing_number());
$timer->setCategoria($cat);
$timer->up_cat();

function renderNotasPanel(string $titulo, string $submitFn): void
{
    echo '<section class="formulab">';
    echo '<span>' . h($titulo) . '</span><br><br>';
    echo '<table class="formulab2">';
    $juizes = ['a' => 'Nota Juiz A', 'b' => 'Nota Juiz B', 'c' => 'Nota Juiz C'];
    foreach ($juizes as $id => $label) {
        echo '<tr><td>';
        echo h($label) . ': <input type="number" id="' . $id . '" min="0" max="9" value="0"><br>';
        foreach ([1, 2, 3, 4, 5, 6, 7, 8, 9, 0] as $nota) {
            echo '<button type="button" onclick="Nota(' . $id . ', ' . $nota . ')" class="button button2 b2">' . $nota . '</button>';
        }
        echo '</td></tr>';
    }
    echo '<tr><td>';
    echo '<button type="button" onclick="' . $submitFn . '()" class="button button2" id="form_b">Enviar</button>';
    echo '</td></tr>';
    echo '</table>';
    echo '</section>';
}

function renderLutaPanel(Sparring $model, int $ringId, string $titulo, string $maisFn, string $menosFn, string $trocaFn): void
{
    $model->setId_ringue($ringId);
    $model->getId_plan_bd($ringId);
    $plan = $model->get_plan();

    $chaveId = null;
    $planilhaId = null;
    $aux = PHP_INT_MAX;
    foreach ($plan as $row) {
        if ((int)$row['tipo_chave'] < $aux && empty($row['completo'])) {
            $chaveId = (int)$row['id'];
            $planilhaId = (int)$row['id_planilha'];
            $aux = (int)$row['tipo_chave'];
        }
    }

    if ($chaveId === null) {
        echo '<span class="title">' . h($titulo) . '</span><br><p>Todas as lutas desta categoria foram finalizadas ou nenhuma chave foi cadastrada.</p>';
        return;
    }

    $model->setPlan_id($chaveId, $planilhaId);

    $compVer = new Competidor();
    $compVer->setCompetidor($model->getId_comp_ver());

    $compBra = new Competidor();
    $compBra->setCompetidor($model->getId_comp_bra());

    echo '<span class="title">' . h($titulo) . '</span><br><br>';
    echo '<section class="bfunctions">';
    echo '<button type="button" onclick="Reset()" id="reset" class="button button2">Reset</button>';
    echo '<button type="button" onclick="Start()" id="start" class="button button2">Início</button>';
    echo '<button type="button" onclick="Pause()" id="pause" class="button button2">Pause</button>';
    echo '<br>';
    echo '<button type="button" onclick="' . $trocaFn . '()" id="next" class="button button2 finalizar">Finalizar Luta</button>';
    echo '</section><br><br>';

    echo '<table class="sparring_functions"><tr><td>';
    echo '<strong>' . h($compVer->getName()) . '</strong><br>';
    echo '<label>Ponto vermelho: </label><input type="number" id="p_v" min="0" value="' . h($model->getComp_ver_ponto()) . '"><br>';
    echo '<button type="button" onclick="' . $maisFn . '(p_v)" class="button button2">+</button>';
    echo '<button type="button" onclick="' . $menosFn . '(p_v)" class="button button2 b2">-</button><br>';
    echo '<label>Advertência vermelha: </label><input type="number" id="a_v" min="0" value="' . h($model->getComp_ver_adv()) . '"><br>';
    echo '<button type="button" onclick="' . $maisFn . '(a_v)" class="button button2">+</button>';
    echo '<button type="button" onclick="' . $menosFn . '(a_v)" class="button button2 b2">-</button>';
    echo '</td></tr></table>';

    echo '<table class="sparring_functions2"><tr><td>';
    echo '<strong>' . h($compBra->getName()) . '</strong><br>';
    echo '<label>Ponto branco: </label><input type="number" id="p_b" min="0" value="' . h($model->getComp_bra_ponto()) . '"><br>';
    echo '<button type="button" onclick="' . $maisFn . '(p_b)" class="button button2">+</button>';
    echo '<button type="button" onclick="' . $menosFn . '(p_b)" class="button button2 b2">-</button><br>';
    echo '<label>Advertência branca: </label><input type="number" id="a_b" min="0" value="' . h($model->getComp_bra_adv()) . '"><br>';
    echo '<button type="button" onclick="' . $maisFn . '(a_b)" class="button button2">+</button>';
    echo '<button type="button" onclick="' . $menosFn . '(a_b)" class="button button2 b2">-</button>';
    echo '</td></tr></table>';
}

switch ($cat) {
    case 1:
        renderNotasPanel('Fórmula', 'Form');
        break;
    case 2:
        renderNotasPanel('Armas', 'Arm');
        break;
    case 3:
        renderLutaPanel(new Sparring(), $ringId, 'Sparring', 'Mais_spa', 'Menos_spa', 'Troca_spa');
        break;
    case 4:
        renderLutaPanel(new Combat(), $ringId, 'Combat', 'Mais_com', 'Menos_com', 'Troca_com');
        break;
    default:
        echo 'Não há uma categoria selecionada.';
        break;
}
