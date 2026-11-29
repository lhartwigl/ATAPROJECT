<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <title>Tela de Placar - ATA CONTROL</title>
    <script src="js/jquery-3.4.1.min.js" type="text/javascript"></script>
    <script src="js/function.js" type="text/javascript"></script>
    <link href="../../assets/css/tela_mostrar.css" rel="stylesheet" />
</head>

<body>
    <form action="" id="form">
        <div class="box">
            <select name="ring" onchange="showLuta(this.value)" class="select_ringue">
                <?php
                require_once __DIR__ . "/../../model/ring_comp.class.php";
                require_once __DIR__ . "/../../model/helpers.php";
                $crud = new Ring_Comp();
                $rings = $crud->getRings();
                if (empty($rings)) {
                    echo '<option value="0">Não há ringues</option>';
                } else {
                    echo '<option value="">Escolha um ringue</option>';
                    foreach ($rings as $arrays) {
                        echo '<option value="' . h($arrays["id"]) . '">';
                        echo h($arrays["ring_number"]) . ' -/- ' . h($arrays['age']);
                        echo '</option>';
                    }
                }
                ?>
            </select>
        </div>
    </form>
    <br>

    <div id="txtHint">Selecione um ringue para visualizar o placar...</div>
</body>

</html>