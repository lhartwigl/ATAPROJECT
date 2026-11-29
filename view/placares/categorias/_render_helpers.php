<?php

require_once __DIR__ . "/../../../model/planilha_formula.class.php";
require_once __DIR__ . "/../../../model/planilha_sparring.class.php";
require_once __DIR__ . "/../../../model/helpers.php";

function renderCategoriaNotas(Formula $model, string $titulo, string $saveAction): void
{
    $ringId = isset($_POST['ring']) ? (int)$_POST['ring'] : 0;
    if ($ringId <= 0) {
        echo '<p>Ringue inválido.</p>';
        return;
    }

    $model->setId_ringue($ringId);
    $plan = $model->getPlanWithNames($ringId);

    if (!empty($_POST['action']) && $_POST['action'] === $saveAction) {
        $targetId = null;
        foreach ($plan as $row) {
            if ((int)$row['soma_notas'] === 0) {
                $targetId = (int)$row['id'];
                break;
            }
        }
        if ($targetId !== null) {
            $model->setNota_a((int)($_POST['j_a'] ?? 0));
            $model->setNota_b((int)($_POST['j_b'] ?? 0));
            $model->setNota_c((int)($_POST['j_c'] ?? 0));
            $model->update_comp($targetId);
            $plan = $model->getPlanWithNames($ringId);
        }
    }

    usort($plan, static function (array $a, array $b): int {
        $cmp = ((int)$b['soma_notas']) <=> ((int)$a['soma_notas']);
        return $cmp !== 0 ? $cmp : ((int)$a['id'] <=> (int)$b['id']);
    });

    echo '<table class="judd">';
    echo '<tr><th colspan="5">' . h($titulo) . '</th></tr>';
    echo '<tr><th>Nome</th><th>Juiz A</th><th>Juiz B</th><th>Juiz C</th><th>Soma</th></tr>';

    if (empty($plan)) {
        echo '<tr><td colspan="5">Nenhum competidor nesta planilha.</td></tr>';
    } else {
        foreach ($plan as $row) {
            $notaA = (int)$row['nota_judge_a'];
            $notaB = (int)$row['nota_judge_b'];
            $notaC = (int)$row['nota_judge_c'];
            $soma = (int)$row['soma_notas'];

            echo '<tr>';
            echo '<td>' . h($row['competidor_nome']) . '</td>';
            echo '<td>' . ($notaA === 0 ? '-/-' : '9.' . $notaA) . '</td>';
            echo '<td>' . ($notaB === 0 ? '-/-' : '9.' . $notaB) . '</td>';
            echo '<td>' . ($notaC === 0 ? '-/-' : '9.' . $notaC) . '</td>';
            echo '<td>' . $soma . '</td>';
            echo '</tr>';
        }
    }
    echo '</table>';

    echo '<table class="winners">';
    echo '<tr><th colspan="2">Vencedores</th></tr>';
    echo '<tr><th>Nome</th><th>Colocação</th></tr>';
    $ranked = array_values(array_filter($plan, static fn(array $r): bool => (int)$r['soma_notas'] > 0));
    $limit = min(4, count($ranked));
    for ($i = 0; $i < $limit; $i++) {
        echo '<tr>';
        echo '<td>' . h($ranked[$i]['competidor_nome']) . '</td>';
        echo '<td>' . ($i + 1) . 'º</td>';
        echo '</tr>';
    }
    echo '</table>';
}

function renderCategoriaLuta(Sparring $model, string $titulo, string $saveAction, string $trocaAction): void
{
    $ringId = isset($_POST['ring']) ? (int)$_POST['ring'] : 0;
    if ($ringId <= 0) {
        echo '<p>Ringue inválido.</p>';
        return;
    }

    $model->setId_ringue($ringId);
    $model->getId_plan_bd($ringId);
    $plan = $model->get_plan_with_names();

    $findActive = static function (array $rows): ?array {
        $best = null;
        foreach ($rows as $row) {
            if (empty($row['completo'])) {
                if ($best === null || (int)$row['tipo_chave'] < (int)$best['tipo_chave']) {
                    $best = $row;
                }
            }
        }
        return $best;
    };

    $action = $_POST['action'] ?? '';
    if ($action === $saveAction || $action === $trocaAction) {
        $active = $findActive($plan);
        if ($active !== null) {
            $model->setPlan_id((int)$active['id'], (int)$active['id_planilha']);
            if ($action === $saveAction) {
                $model->setComp_bra_ponto((int)($_POST['p_b'] ?? 0));
                $model->setComp_bra_adv((int)($_POST['a_b'] ?? 0));
                $model->setComp_ver_ponto((int)($_POST['p_v'] ?? 0));
                $model->setComp_ver_adv((int)($_POST['a_v'] ?? 0));
                $model->up_pontos();
            } else {
                $model->complete();
            }
            $plan = $model->get_plan_with_names();
        }
    }

    echo '<span class="titletela">' . h($titulo) . '</span>';

    $active = $findActive($plan);
    if ($active !== null) {
        echo '<div class="ver_pontos">' . h($active['competidor_vermelho_pontos']) . '</div>';
        echo '<div class="b_pontos">' . h($active['competidor_branco_pontos']) . '</div>';
    } else {
        echo '<div class="ver_pontos">0</div>';
        echo '<div class="b_pontos">0</div>';
    }

    require __DIR__ . "/../crono.php";

    echo '<table class="show">';
    echo '<tr class="mostra">';
    echo '<th>Competidor Branco</th>';
    echo '<th>Pontos</th>';
    echo '<th>Advertências</th>';
    echo '<th class="ver">Competidor Vermelho</th>';
    echo '<th class="ver">Pontos</th>';
    echo '<th class="ver">Advertências</th>';
    echo '</tr>';

    if (empty($plan)) {
        echo '<tr><td colspan="6">Nenhuma chave cadastrada para esta categoria.</td></tr>';
    } else {
        foreach ($plan as $row) {
            $nomeBranco = ((int)$row['id_competidor_branco'] === -1)
                ? 'PASS (W.O.)'
                : ($row['competidor_branco_nome'] ?? '—');
            $nomeVermelho = $row['competidor_vermelho_nome'] ?? '—';

            echo '<tr>';
            echo '<td>' . h($nomeBranco) . '</td>';
            echo '<td>' . h($row['competidor_branco_pontos']) . '</td>';
            echo '<td>' . h($row['competidor_branco_advertencias']) . '</td>';
            echo '<td>' . h($nomeVermelho) . '</td>';
            echo '<td>' . h($row['competidor_vermelho_pontos']) . '</td>';
            echo '<td>' . h($row['competidor_vermelho_advertencias']) . '</td>';
            echo '</tr>';
        }
    }
    echo '</table>';
}
