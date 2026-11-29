<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <title>Controle de Match - ATA CONTROL</title>
    <script src="js/jquery-3.4.1.min.js" type="text/javascript"></script>
    <script src="js/function.js" type="text/javascript"></script>
    <link href="../../assets/css/tela_mostrar.css" rel="stylesheet" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
</head>

<body>

    <form action="" id="form">
        <span>Ringue
            <div class="box">
                <select id="ring" class="div-select3">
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
        </span>
    </form>
    <br>

    <span>Categoria:
        <button type="button" value="1" onclick="change_screen(this.value)" class="button button2">Fórmula</button>
        <button type="button" value="2" onclick="change_screen(this.value)" class="button button2">Armas</button>
        <button type="button" value="3" onclick="change_screen(this.value)" class="button button2">Sparring</button>
        <button type="button" value="4" onclick="change_screen(this.value)" class="button button2">Combat</button>
    </span>

    <div id="functions"></div>

</body>

</html>