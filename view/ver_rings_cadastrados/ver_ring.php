<html>

<head>
    <link rel="stylesheet" type="text/css" href="../assets/css/transition.css">
</head>

<body>
    <?php

    require_once "../../model/ring_comp.class.php";
    require_once "../../model/arbitro.class.php";
    require_once "../../model/competidor.class.php";

    $id_ring = $_POST["ring_id"];

    $crud1 = new Ring_Comp();
    $crud2 = new Arbitro();
    $crud3 = new Competidor();

    $crud1->setRing($id_ring);
    $array_ring = $crud1->getRing();
    $array_comp = $crud1->getRingueComp();

    echo '<link rel="stylesheet" type="text/css" href="../assets/css/transition.css">';
    echo "<table>";
    foreach ($array_ring as $key => $value) {
        if ($key != "id") {
            if ($key == "judge_a") {
                echo "<tr>";
                echo "<th>";
                echo $key;
                echo "</th>";
                $crud2->setArbitro($value);
                $array_arb = $crud2->getArbitro();
                echo "</table>";
                echo "<table>";
                foreach ($array_arb as $key2 => $value2) {
                    if ($key2 == "name") {
                        echo "<th>";
                        echo $key2;
                        echo "</th>";
                        echo "<td>";
                        echo $value2;
                        echo "</td>";
                    }
                    if ($key2 == "age") {
                        echo "<th>";
                        echo $key2;
                        echo "</th>";
                        echo "<td>";
                        echo $value2;
                        echo "</td>";
                    }
                    if ($key2 == "graduation") {
                        echo "<th>";
                        echo $key2;
                        echo "</th>";
                        echo "<td>";
                        echo $value2;
                        echo "</td>";
                    }
                    if ($key2 == "galao") {
                        echo "<th>";
                        echo $key2;
                        echo "</th>";
                        echo "<td>";
                        echo $value2;
                        echo "</td>";
                    }
                    if ($key2 == "rodada") {
                        echo "<th>";
                        echo $key2;
                        echo "</th>";
                        echo "<td>";
                        echo $value2;
                        echo "</td>";
                    }
                }
                echo "</table>";
                echo "<table>";
            } else if ($key == "judge_b") {
                echo "<tr>";
                echo "<th>";
                echo $key;
                echo "</th>";
                $crud2->setArbitro($value);
                $array_arb = $crud2->getArbitro();
                echo "</table>";
                echo "<table>";
                foreach ($array_arb as $key2 => $value2) {
                    if ($key2 == "name") {
                        echo "<th>";
                        echo $key2;
                        echo "</th>";
                        echo "<td>";
                        echo $value2;
                        echo "</td>";
                    }
                    if ($key2 == "age") {
                        echo "<th>";
                        echo $key2;
                        echo "</th>";
                        echo "<td>";
                        echo $value2;
                        echo "</td>";
                    }
                    if ($key2 == "graduation") {
                        echo "<th>";
                        echo $key2;
                        echo "</th>";
                        echo "<td>";
                        echo $value2;
                        echo "</td>";
                    }
                    if ($key2 == "galao") {
                        echo "<th>";
                        echo $key2;
                        echo "</th>";
                        echo "<td>";
                        echo $value2;
                        echo "</td>";
                    }
                    if ($key2 == "rodada") {
                        echo "<th>";
                        echo $key2;
                        echo "</th>";
                        echo "<td>";
                        echo $value2;
                        echo "</td>";
                    }
                }
                echo "</table>";
                echo "<table>";
            } else if ($key == "judge_c") {
                echo "<tr>";
                echo "<th>";
                echo $key;
                echo "</th>";
                $crud2->setArbitro($value);
                $array_arb = $crud2->getArbitro();
                echo "</table>";
                echo "<table>";
                foreach ($array_arb as $key2 => $value2) {
                    if ($key2 == "name") {
                        echo "<th>";
                        echo $key2;
                        echo "</th>";
                        echo "<td>";
                        echo $value2;
                        echo "</td>";
                    }
                    if ($key2 == "age") {
                        echo "<th>";
                        echo $key2;
                        echo "</th>";
                        echo "<td>";
                        echo $value2;
                        echo "</td>";
                    }
                    if ($key2 == "graduation") {
                        echo "<th>";
                        echo $key2;
                        echo "</th>";
                        echo "<td>";
                        echo $value2;
                        echo "</td>";
                    }
                    if ($key2 == "galao") {
                        echo "<th>";
                        echo $key2;
                        echo "</th>";
                        echo "<td>";
                        echo $value2;
                        echo "</td>";
                    }
                    if ($key2 == "rodada") {
                        echo "<th>";
                        echo $key2;
                        echo "</th>";
                        echo "<td>";
                        echo $value2;
                        echo "</td>";
                    }
                }
                echo "</table>";
                echo "<table>";
            } else {
                echo "<tr>";
                echo "<th>";
                echo $key;
                echo "</th>";
                echo "<td>";
                echo $value;
                echo "</td>";
                echo "</tr>";
            }
        }
    }
    echo "</table>";

    echo "<br/>";

    if (empty($array_comp)) {
        echo "Nao ha competidores";
    } else {
        echo "<table>";
        foreach ($array_comp as $array) {
            $crud3->setCompetidor($array["competidor"]);
            echo "<tr>";
            echo "<th>";
            echo "nome";
            echo "</th>";
            echo "<td>";
            echo $crud3->getName();
            echo "</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<th>";
            echo "genero";
            echo "</th>";
            echo "<td>";
            echo $crud3->getGenre();
            echo "</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<th>";
            echo "age";
            echo "</th>";
            echo "<td>";
            echo $crud3->getAge();
            echo "</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<th>";
            echo "graduacao";
            echo "</th>";
            echo "<td>";
            echo $crud3->getGraduation();
            echo "</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<th>";
            echo "galao";
            echo "</th>";
            echo "<td>";
            echo $crud3->getGalao();
            echo "</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<th>";
            echo "escola";
            echo "</th>";
            echo "<td>";
            echo $crud3->getSchool();
            echo "</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<th>";
            echo "instrutor";
            echo "</th>";
            echo "<td>";
            echo $crud3->getInstructor();
            echo "</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<th>";
            echo "cidade";
            echo "</th>";
            echo "<td>";
            echo $crud3->getCity();
            echo "</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<th>";
            echo "estado";
            echo "</th>";
            echo "<td>";
            echo $crud3->getState();
            echo "</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<th>";
            echo "pais";
            echo "</th>";
            echo "<td>";
            echo $crud3->getContry();
            echo "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }


    ?>
</body>

</html>