<?php

require_once __DIR__ . "/../model/competidor.class.php";
require_once __DIR__ . "/../model/helpers.php";

$compModel = new Competidor();
$competidores = $compModel->getCompetidores();
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <title>Lista de Competidores - ATA CONTROL</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/transition.css">
    <style>
        .page-wrap { max-width: 1100px; margin: 30px auto; background: #fff; padding: 24px; border-radius: 8px; font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ddd; padding: 8px 10px; text-align: left; font-size: 14px; }
        th { background-color: #DC143C; color: #fff; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>

<body>
    <div class="page-wrap">
        <a href="torneio.html" class="button button2">Voltar</a>
        <a href="cadastro_competidor.html" class="button button2">Novo Competidor</a>
        <h2>Competidores Cadastrados</h2>

        <?php if (empty($competidores)): ?>
            <p>Nenhum competidor cadastrado.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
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
                            <td><?php echo h($c['id']); ?></td>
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
    </div>
</body>

</html>
