<!DOCTYPE html>
<html>

<head>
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
                    require_once "../../model/ring_comp.class.php";
                    $crud = new Ring_Comp();
                    $rings = $crud->getRings();
                    if (empty($rings)) {
                        echo '<option value="0">' . '<label>Nao ha ringues<labe/>' . '</option>';
                    } else {
                        echo '<option value="">' . '<label>Escolha um ringue<labe/>' . '</option>';
                        foreach ($rings as $arrays) {
                            echo '<option value="' . $arrays["id"] . '">';
                            echo $arrays["ring_number"] . " -/- " . $arrays['age'];
                            echo '</option>';
                        }
                    }
                    ?>
                </select>
            </div>
        </span>
    </form>
    </br>


    <span>Categoria:
        <button value="1" onclick="change_screen(this.value)" id="categoria" class="button button2 ">Formula</button>
        <button value="2" onclick="change_screen(this.value)" id="categoria" class="button button2 ">Armas</button>
        <button value="3" onclick="change_screen(this.value)" id="categoria" class="button button2 ">Sparring</button>
        <button value="4" onclick="change_screen(this.value)" id="categoria" class="button button2 ">Combat</button>
    </span>

    <div id="functions"></div>







</body>

</html>