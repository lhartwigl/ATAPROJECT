<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Ringues Cadastrados - ATA CONTROL</title>
    <link rel="stylesheet" type="text/css" href="../../assets/css/transition.css">
</head>
<body>

    <a href="../torneio.html" class="button button2">Voltar</a>

    <form action="" method="POST">
        <div class="box">
            <select name="ring" onchange="showRing(this.value)">
                <?php
                require_once __DIR__ . "/../../model/ring_comp.class.php";
                require_once __DIR__ . "/../../model/helpers.php";
                $crud1 = new Ring_Comp();
                $rings = $crud1->getRings();
                if (empty($rings)) {
                    echo '<option value="0">Não há ringues cadastrados</option>';
                } else {
                    echo '<option value="">Selecione um ringue:</option>';
                    foreach ($rings as $arrays) {
                        echo '<option value="' . h($arrays["id"]) . '">';
                        echo 'Idade: ' . h($arrays["age"]) . ' -/- ';
                        echo 'Ringue: ' . h($arrays["ring_number"]) . ' -/- ';
                        echo 'Graduação: ' . h($arrays["graduation"]);
                        echo '</option>';
                    }
                }
                ?>
            </select>
        </div>
    </form>
    <br>
    <div id="txtHint">Selecione um ringue para ver os detalhes...</div>

    <script>
        function showRing(str) {
            if (str === "" || str === "0") {
                document.getElementById("txtHint").innerHTML = "Selecione um ringue para ver os detalhes...";
                return;
            }
            var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if (this.readyState === 4 && this.status === 200) {
                    document.getElementById("txtHint").innerHTML = this.responseText;
                }
            };
            xhttp.open("POST", "ver_ring.php", true);
            xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhttp.send("ring_id=" + encodeURIComponent(str));
        }
    </script>

</body>
</html>