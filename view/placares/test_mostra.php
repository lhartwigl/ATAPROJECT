<!DOCTYPE html>
<html>

<head>
    <script src="js/function.js" type="text/javascript"></script>
    <script src="js/jquery-3.4.1.min.js" type="text/javascript"></script>
    <link href="../../assets/css/tela_mostrar.css" rel="stylesheet" />

</head>

<body>
    <form action="" id="form">
        <div class="box">
            <select name="ring" onchange="showLuta(this.value)" class="select_ringue">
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
    </form>
    </div>
    <br>

    <div id="txtHint">Ring info will be listed here...</div>
</body>

</html>