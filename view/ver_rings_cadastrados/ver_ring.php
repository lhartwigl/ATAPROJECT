<?php

require_once __DIR__ . "/../../model/ring_comp.class.php";
require_once __DIR__ . "/../../model/arbitro.class.php";
require_once __DIR__ . "/../../model/helpers.php";

$id_ring = isset($_POST["ring_id"]) ? (int)$_POST["ring_id"] : (isset($_GET["ring_id"]) ? (int)$_GET["ring_id"] : 0);
if ($id_ring <= 0) {
    echo '<p>Ringue inválido.</p>';
    exit;
}

$ringModel = new Ring_Comp();
if (!$ringModel->setRing($id_ring)) {
    echo '<p>Ringue não encontrado.</p>';
    exit;
}

$array_ring = $ringModel->getRing();
$competidores = $ringModel->getRingueCompetidoresDetalhes();
$arbModel = new Arbitro();

$judgeFields = ['judge_a' => 'Juiz A', 'judge_b' => 'Juiz B', 'judge_c' => 'Juiz C'];
?>
<link rel="stylesheet" type="text/css" href="../../assets/css/transition.css">

<h3>Detalhes do Ringue #<?php echo h($array_ring['ring_number']); ?></h3>
<table border="1" cellpadding="6" cellspacing="0">
    <tr><th>Gênero</th><td><?php echo h($array_ring['genre']); ?></td></tr>
    <tr><th>Idade</th><td><?php echo h($array_ring['age']); ?></td></tr>
    <tr><th>Graduação</th><td><?php echo h($array_ring['graduation']); ?></td></tr>
    <tr><th>Horário</th><td><?php echo h($array_ring['start_time']) . ' - ' . h($array_ring['finish_time']); ?></td></tr>
    <?php foreach ($judgeFields as $col => $label): ?>
        <?php
        $judgeId = (int)($array_ring[$col] ?? 0);
        $judgeInfo = 'Não definido';
        if ($judgeId > 0 && $arbModel->setArbitro($judgeId)) {
            $judgeInfo = $arbModel->getName()
                . ' (Idade: ' . $arbModel->getAge()
                . ', Graduação: ' . $arbModel->getGraduation()
                . ', Galão: ' . $arbModel->getGalao()
                . ', Rodada: ' . $arbModel->getRodada() . ')';
        }
        ?>
        <tr><th><?php echo h($label); ?></th><td><?php echo h($judgeInfo); ?></td></tr>
    <?php endforeach; ?>
</table>

<br>

<h3>Competidores no Ringue</h3>
<?php if (empty($competidores)): ?>
    <p>Não há competidores cadastrados neste ringue.</p>
<?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Gênero</th>
                <th>Idade</th>
                <th>Graduação</th>
                <th>Galão</th>
                <th>Escola</th>
                <th>Instrutor</th>
                <th>Cidade / Estado / País</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($competidores as $c): ?>
                <tr>
                    <td><?php echo h($c['name']); ?></td>
                    <td><?php echo h($c['genre']); ?></td>
                    <td><?php echo h($c['age']); ?></td>
                    <td><?php echo h($c['graduation']); ?></td>
                    <td><?php echo h($c['galao']); ?></td>
                    <td><?php echo h($c['school']); ?></td>
                    <td><?php echo h($c['instructor']); ?></td>
                    <td><?php echo h($c['city']) . ' / ' . h($c['state']) . ' / ' . h($c['contry']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>