<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" type="text/css" href="../assets/css/transition.css">
</head>

<body>

    <form action="">
        <div class="box">
            <select name="ring" class="div-select1" onchange="showRing(this.value)">
                <?php
                require_once "../model/ring_comp.class.php";
                $crud1 = new Ring_Comp();
                $rings = $crud1->getRings();
                if (empty($rings)) {
                    echo '<option value="0">' . '<label>Nao tem Ringues<labe/>' . '</option>';
                } else {
                    echo '<option value="">Selecione um ringue:</option>';
                    foreach ($rings as $arrays) {
                        echo '<option value="' . $arrays["id"] . '">';
                        echo 'Idade: ' . $arrays["age"];
                        echo ' -/- ';
                        echo 'Numero do Ringue: ' . $arrays["ring_number"];
                        echo ' -/- ';
                        echo 'Graduação: ' . $arrays["graduation"];
                        echo '</option>';
                    }
                }
                ?>
            </select>
        </div>
    </form>
    <br>
    <div id="txtHint"></div>

    <script>
        function showRing(str) {
            var xhttp;
            if (str == "") {
                document.getElementById("txtHint").innerHTML = "Ring info will be listed here...";
                return;
            }
            xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById("txtHint").innerHTML = this.responseText;
                }
            };
            xhttp.open("GET", "escolha_ring/cadastro_comp.php?q=" + str, true);
            xhttp.send();
        }
    </script>

</body>

</html>