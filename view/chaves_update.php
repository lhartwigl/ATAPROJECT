<?php

require_once __DIR__ . "/../model/ring_comp.class.php";
require_once __DIR__ . "/../model/planilha_sparring.class.php";
require_once __DIR__ . "/../model/planilha_combat.class.php";
require_once __DIR__ . "/../model/helpers.php";

$ringModel = new Ring_Comp();
$rings = $ringModel->getRings();

$selectedRing = isset($_GET['ring']) ? (int)$_GET['ring'] : 0;
$selectedCat = $_GET['cat'] ?? 'spa';
if ($selectedCat !== 'spa' && $selectedCat !== 'com') {
    $selectedCat = 'spa';
}

$matches = [];
if ($selectedRing > 0) {
    $planModel = ($selectedCat === 'com') ? new Combat() : new Sparring();
    $planModel->getId_plan_bd($selectedRing);
    $matches = $planModel->get_plan_with_names();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <title>Consultar Chaves - ATA CONTROL</title>
    <meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="../assets/css/chaves.css">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <style>
        .filter-bar { max-width: 960px; margin: 20px auto; padding: 16px; background: #fff; border-radius: 6px; font-family: Arial, sans-serif; display: flex; gap: 12px; align-items: center; flex-wrap: wrap; }
        .bracket-table { max-width: 960px; margin: 20px auto; width: 100%; border-collapse: collapse; background: #fff; font-family: Arial, sans-serif; }
        .bracket-table th, .bracket-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .bracket-table th { background: #DC143C; color: #fff; }
        .status-done { color: #2e7d32; font-weight: bold; }
        .status-open { color: #c62828; font-weight: bold; }
    </style>
</head>

<body>
    <header class="hero">
        <div class="hero-wrap">
            <p class="intro" id="intro">ATA CONTROL</p>
            <h1 id="headline">Consultar Chaves</h1>
        </div>
    </header>

    <form class="filter-bar" method="GET" action="">
        <a href="torneio.html">Voltar</a>
        <label for="ring">Ringue:</label>
        <select name="ring" id="ring">
            <option value="0">Selecione um ringue</option>
            <?php foreach ($rings as $r): ?>
                <option value="<?php echo h($r['id']); ?>" <?php echo ($selectedRing === (int)$r['id']) ? 'selected' : ''; ?>>
                    Ringue <?php echo h($r['ring_number']); ?> - Idade <?php echo h($r['age']); ?> - Graduação <?php echo h($r['graduation']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="cat">Categoria:</label>
        <select name="cat" id="cat">
            <option value="spa" <?php echo ($selectedCat === 'spa') ? 'selected' : ''; ?>>Sparring</option>
            <option value="com" <?php echo ($selectedCat === 'com') ? 'selected' : ''; ?>>Combat</option>
        </select>

        <button type="submit">Consultar</button>
    </form>

    <?php if ($selectedRing > 0): ?>
        <table class="bracket-table">
            <thead>
                <tr>
                    <th>Chave</th>
                    <th>Competidor Vermelho</th>
                    <th>Pts / Adv (Verm.)</th>
                    <th>Competidor Branco</th>
                    <th>Pts / Adv (Branco)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($matches)): ?>
                    <tr><td colspan="6">Nenhuma chave encontrada para este ringue e categoria.</td></tr>
                <?php else: ?>
                    <?php foreach ($matches as $m): ?>
                        <?php
                        $nomeVer = $m['competidor_vermelho_nome'] ?? '—';
                        $nomeBra = ((int)$m['id_competidor_branco'] === -1)
                            ? 'PASS (W.O.)'
                            : ($m['competidor_branco_nome'] ?? '—');
                        $completo = !empty($m['completo']);
                        ?>
                        <tr>
                            <td>#<?php echo h($m['tipo_chave']); ?></td>
                            <td><?php echo h($nomeVer); ?></td>
                            <td><?php echo h($m['competidor_vermelho_pontos']) . ' / ' . h($m['competidor_vermelho_advertencias']); ?></td>
                            <td><?php echo h($nomeBra); ?></td>
                            <td><?php echo h($m['competidor_branco_pontos']) . ' / ' . h($m['competidor_branco_advertencias']); ?></td>
                            <td class="<?php echo $completo ? 'status-done' : 'status-open'; ?>">
                                <?php echo $completo ? 'Finalizada' : 'Em aberto'; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>

</body>

</html>