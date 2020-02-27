<!DOCTYPE html>
<html>

<head>
    <title>Montar Chaves</title>
    <meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="../assets/css/brackets.css">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet">
    <link href='https://fonts.googleapis.com/css?family=Holtwood+One+SC' rel='stylesheet' type='text/css'>
    <link href='https://fonts.googleapis.com/css?family=Kaushan+Script|Herr+Von+Muellerhoff' rel='stylesheet' type='text/css'>
    <link href='https://fonts.googleapis.com/css?family=Abel' rel='stylesheet' type='text/css'>
    <link href='https://fonts.googleapis.com/css?family=Istok+Web|Roboto+Condensed:700' rel='stylesheet' type='text/css'>

</head>

<body>
    <header class="hero">
        <div class="hero-wrap">
            <p class="intro" id="intro">ATA CONTROL</p>
            <h1 id="headline">Torneio</h1>
            <p class="year"><i class="fa fa-star"></i> 2019 <i class="fa fa-star"></i></p>

        </div>
    </header>


    <section id="bracket">
        <div class="container">
            <div class="split split-one">
                <div class="round round-one current">
                    <form class="chaves" action="../controller/cadastro_chaves.php" method="post">
                        <?php
                        echo '<input type="hidden" value="' . $_GET['q'] . '" name="ring_id">';
                        ?>
                        <div class="round-details">Round 1<br /></div>
                        <ul class="matchup">
                            <li class="team team-top">
                                <select name="chave-1A">
                                    <?php
                                    require_once "../model/ring_comp.class.php";
                                    require_once "../model/competidor.class.php";
                                    $crud1 = new Ring_Comp();
                                    $crud2 = new Competidor();
                                    $crud1->setRing($_GET['q']);
                                    $comp_ring = $crud1->getRingueComp();
                                    if (empty($comp_ring)) {
                                        echo '<option value="0">' . '<label>Selecione Competidor<label/>' . '</option>';
                                    } else {
                                        echo '<option value="0">' . '<label>Vazio<labe/>' . '</option>';
                                        foreach ($comp_ring as $arrays) {
                                            echo '<option value="' . $arrays["competidor"] . '">';
                                            $crud2->setCompetidor($arrays["competidor"]);
                                            echo $crud2->getName();
                                            echo '</option>';
                                        }
                                    }
                                    ?>
                                </select><span class="score">Name</span>

                            </li>
                            <li class="team team-bottom">
                                <select name="chave-1B">
                                    <?php
                                    require_once "../model/ring_comp.class.php";
                                    require_once "../model/competidor.class.php";
                                    $crud1 = new Ring_Comp();
                                    $crud2 = new Competidor();
                                    $crud1->setRing($_GET['q']);
                                    $comp_ring = $crud1->getRingueComp();
                                    if (empty($comp_ring)) {
                                        echo '<option value="0">' . '<label>Selecione Competidor<label/>' . '</option>';
                                    } else {
                                        echo '<option value="0">' . '<label>Vazio<labe/>' . '</option>';
                                        foreach ($comp_ring as $arrays) {
                                            echo '<option value="' . $arrays["competidor"] . '">';
                                            $crud2->setCompetidor($arrays["competidor"]);
                                            echo $crud2->getName();
                                            echo '</option>';
                                        }
                                    }
                                    ?>
                                </select><span class="score">Name</span></li>
                        </ul>

                        <ul class="matchup">
                            <li class="team team-top">
                                <select name="chave-2A">
                                    <?php
                                    require_once "../model/ring_comp.class.php";
                                    require_once "../model/competidor.class.php";
                                    $crud1 = new Ring_Comp();
                                    $crud2 = new Competidor();
                                    $crud1->setRing($_GET['q']);
                                    $comp_ring = $crud1->getRingueComp();
                                    if (empty($comp_ring)) {
                                        echo '<option value="0">' . '<label>Selecione Competidor<label/>' . '</option>';
                                    } else {
                                        echo '<option value="0">' . '<label>Vazio<labe/>' . '</option>';
                                        foreach ($comp_ring as $arrays) {
                                            echo '<option value="' . $arrays["competidor"] . '">';
                                            $crud2->setCompetidor($arrays["competidor"]);
                                            echo $crud2->getName();
                                            echo '</option>';
                                        }
                                    }
                                    ?>
                                </select><span class="score">Name</span>

                            </li>
                            <li class="team team-bottom">
                                <select name="chave-2B">
                                    <?php
                                    require_once "../model/ring_comp.class.php";
                                    require_once "../model/competidor.class.php";
                                    $crud1 = new Ring_Comp();
                                    $crud2 = new Competidor();
                                    $crud1->setRing($_GET['q']);
                                    $comp_ring = $crud1->getRingueComp();
                                    if (empty($comp_ring)) {
                                        echo '<option value="0">' . '<label>Selecione Competidor<label/>' . '</option>';
                                    } else {
                                        echo '<option value="0">' . '<label>Vazio<labe/>' . '</option>';
                                        foreach ($comp_ring as $arrays) {
                                            echo '<option value="' . $arrays["competidor"] . '">';
                                            $crud2->setCompetidor($arrays["competidor"]);
                                            echo $crud2->getName();
                                            echo '</option>';
                                        }
                                    }
                                    ?>
                                </select><span class="score">Name</span></li>
                        </ul>

                        <ul class="matchup">
                            <li class="team team-top">
                                <select name="chave-3A">
                                    <?php
                                    require_once "../model/ring_comp.class.php";
                                    require_once "../model/competidor.class.php";
                                    $crud1 = new Ring_Comp();
                                    $crud2 = new Competidor();
                                    $crud1->setRing($_GET['q']);
                                    $comp_ring = $crud1->getRingueComp();
                                    if (empty($comp_ring)) {
                                        echo '<option value="0">' . '<label>Selecione Competidor<label/>' . '</option>';
                                    } else {
                                        echo '<option value="0">' . '<label>Vazio<labe/>' . '</option>';
                                        foreach ($comp_ring as $arrays) {
                                            echo '<option value="' . $arrays["competidor"] . '">';
                                            $crud2->setCompetidor($arrays["competidor"]);
                                            echo $crud2->getName();
                                            echo '</option>';
                                        }
                                    }
                                    ?>
                                </select><span class="score">Name</span>

                            </li>
                            <li class="team team-bottom">
                                <select name="chave-3B">
                                    <?php
                                    require_once "../model/ring_comp.class.php";
                                    require_once "../model/competidor.class.php";
                                    $crud1 = new Ring_Comp();
                                    $crud2 = new Competidor();
                                    $crud1->setRing($_GET['q']);
                                    $comp_ring = $crud1->getRingueComp();
                                    if (empty($comp_ring)) {
                                        echo '<option value="0">' . '<label>Selecione Competidor<label/>' . '</option>';
                                    } else {
                                        echo '<option value="0">' . '<label>Vazio<labe/>' . '</option>';
                                        foreach ($comp_ring as $arrays) {
                                            echo '<option value="' . $arrays["competidor"] . '">';
                                            $crud2->setCompetidor($arrays["competidor"]);
                                            echo $crud2->getName();
                                            echo '</option>';
                                        }
                                    }
                                    ?>
                                </select><span class="score">Name</span></li>
                        </ul>

                        <ul class="matchup">
                            <li class="team team-top">
                                <select name="chave-4A">
                                    <?php
                                    require_once "../model/ring_comp.class.php";
                                    require_once "../model/competidor.class.php";
                                    $crud1 = new Ring_Comp();
                                    $crud2 = new Competidor();
                                    $crud1->setRing($_GET['q']);
                                    $comp_ring = $crud1->getRingueComp();
                                    if (empty($comp_ring)) {
                                        echo '<option value="0">' . '<label>Selecione Competidor<label/>' . '</option>';
                                    } else {
                                        echo '<option value="0">' . '<label>Vazio<labe/>' . '</option>';
                                        foreach ($comp_ring as $arrays) {
                                            echo '<option value="' . $arrays["competidor"] . '">';
                                            $crud2->setCompetidor($arrays["competidor"]);
                                            echo $crud2->getName();
                                            echo '</option>';
                                        }
                                    }
                                    ?>
                                </select><span class="score">Name</span>

                            </li>
                            <li class="team team-bottom">
                                <select name="chave-4B">
                                    <?php
                                    require_once "../model/ring_comp.class.php";
                                    require_once "../model/competidor.class.php";
                                    $crud1 = new Ring_Comp();
                                    $crud2 = new Competidor();
                                    $crud1->setRing($_GET['q']);
                                    $comp_ring = $crud1->getRingueComp();
                                    if (empty($comp_ring)) {
                                        echo '<option value="0">' . '<label>Selecione Competidor<label/>' . '</option>';
                                    } else {
                                        echo '<option value="0">' . '<label>Vazio<labe/>' . '</option>';
                                        foreach ($comp_ring as $arrays) {
                                            echo '<option value="' . $arrays["competidor"] . '">';
                                            $crud2->setCompetidor($arrays["competidor"]);
                                            echo $crud2->getName();
                                            echo '</option>';
                                        }
                                    }
                                    ?>
                                </select><span class="score">Name</span></li>
                        </ul>

                        <ul class="matchup">
                            <li class="team team-top">
                                <select name="chave-5A">
                                    <?php
                                    require_once "../model/ring_comp.class.php";
                                    require_once "../model/competidor.class.php";
                                    $crud1 = new Ring_Comp();
                                    $crud2 = new Competidor();
                                    $crud1->setRing($_GET['q']);
                                    $comp_ring = $crud1->getRingueComp();
                                    if (empty($comp_ring)) {
                                        echo '<option value="0">' . '<label>Selecione Competidor<label/>' . '</option>';
                                    } else {
                                        echo '<option value="0">' . '<label>Vazio<labe/>' . '</option>';
                                        foreach ($comp_ring as $arrays) {
                                            echo '<option value="' . $arrays["competidor"] . '">';
                                            $crud2->setCompetidor($arrays["competidor"]);
                                            echo $crud2->getName();
                                            echo '</option>';
                                        }
                                    }
                                    ?>
                                </select><span class="score">Name</span>

                            </li>
                            <li class="team team-bottom">
                                <select name="chave-5B">
                                    <?php
                                    require_once "../model/ring_comp.class.php";
                                    require_once "../model/competidor.class.php";
                                    $crud1 = new Ring_Comp();
                                    $crud2 = new Competidor();
                                    $crud1->setRing($_GET['q']);
                                    $comp_ring = $crud1->getRingueComp();
                                    if (empty($comp_ring)) {
                                        echo '<option value="0">' . '<label>Selecione Competidor<label/>' . '</option>';
                                    } else {
                                        echo '<option value="0">' . '<label>Vazio<labe/>' . '</option>';
                                        foreach ($comp_ring as $arrays) {
                                            echo '<option value="' . $arrays["competidor"] . '">';
                                            $crud2->setCompetidor($arrays["competidor"]);
                                            echo $crud2->getName();
                                            echo '</option>';
                                        }
                                    }
                                    ?>
                                </select><span class="score">Name</span></li>
                        </ul>

                        <ul class="matchup">
                            <li class="team team-top">
                                <select name="chave-6A">
                                    <?php
                                    require_once "../model/ring_comp.class.php";
                                    require_once "../model/competidor.class.php";
                                    $crud1 = new Ring_Comp();
                                    $crud2 = new Competidor();
                                    $crud1->setRing($_GET['q']);
                                    $comp_ring = $crud1->getRingueComp();
                                    if (empty($comp_ring)) {
                                        echo '<option value="0">' . '<label>Selecione Competidor<label/>' . '</option>';
                                    } else {
                                        echo '<option value="0">' . '<label>Vazio<labe/>' . '</option>';
                                        foreach ($comp_ring as $arrays) {
                                            echo '<option value="' . $arrays["competidor"] . '">';
                                            $crud2->setCompetidor($arrays["competidor"]);
                                            echo $crud2->getName();
                                            echo '</option>';
                                        }
                                    }
                                    ?>
                                </select><span class="score">Name</span>

                            </li>
                            <li class="team team-bottom">
                                <select name="chave-6B">
                                    <?php
                                    require_once "../model/ring_comp.class.php";
                                    require_once "../model/competidor.class.php";
                                    $crud1 = new Ring_Comp();
                                    $crud2 = new Competidor();
                                    $crud1->setRing($_GET['q']);
                                    $comp_ring = $crud1->getRingueComp();
                                    if (empty($comp_ring)) {
                                        echo '<option value="0">' . '<label>Selecione Competidor<label/>' . '</option>';
                                    } else {
                                        echo '<option value="0">' . '<label>Vazio<labe/>' . '</option>';
                                        foreach ($comp_ring as $arrays) {
                                            echo '<option value="' . $arrays["competidor"] . '">';
                                            $crud2->setCompetidor($arrays["competidor"]);
                                            echo $crud2->getName();
                                            echo '</option>';
                                        }
                                    }
                                    ?>
                                </select><span class="score">Name</span></li>
                        </ul>

                        <ul class="matchup">
                            <li class="team team-top">
                                <select name="chave-7A">
                                    <?php
                                    require_once "../model/ring_comp.class.php";
                                    require_once "../model/competidor.class.php";
                                    $crud1 = new Ring_Comp();
                                    $crud2 = new Competidor();
                                    $crud1->setRing($_GET['q']);
                                    $comp_ring = $crud1->getRingueComp();
                                    if (empty($comp_ring)) {
                                        echo '<option value="0">' . '<label>Selecione Competidor<label/>' . '</option>';
                                    } else {
                                        echo '<option value="0">' . '<label>Vazio<labe/>' . '</option>';
                                        foreach ($comp_ring as $arrays) {
                                            echo '<option value="' . $arrays["competidor"] . '">';
                                            $crud2->setCompetidor($arrays["competidor"]);
                                            echo $crud2->getName();
                                            echo '</option>';
                                        }
                                    }
                                    ?>
                                </select><span class="score">Name</span>

                            </li>
                            <li class="team team-bottom">
                                <select name="chave-7B">
                                    <?php
                                    require_once "../model/ring_comp.class.php";
                                    require_once "../model/competidor.class.php";
                                    $crud1 = new Ring_Comp();
                                    $crud2 = new Competidor();
                                    $crud1->setRing($_GET['q']);
                                    $comp_ring = $crud1->getRingueComp();
                                    if (empty($comp_ring)) {
                                        echo '<option value="0">' . '<label>Selecione Competidor<label/>' . '</option>';
                                    } else {
                                        echo '<option value="0">' . '<label>Vazio<labe/>' . '</option>';
                                        foreach ($comp_ring as $arrays) {
                                            echo '<option value="' . $arrays["competidor"] . '">';
                                            $crud2->setCompetidor($arrays["competidor"]);
                                            echo $crud2->getName();
                                            echo '</option>';
                                        }
                                    }
                                    ?>
                                </select><span class="score">Name</span></li>
                        </ul>

                        <ul class="matchup">
                            <li class="team team-top">
                                <select name="chave-8A">
                                    <?php
                                    require_once "../model/ring_comp.class.php";
                                    require_once "../model/competidor.class.php";
                                    $crud1 = new Ring_Comp();
                                    $crud2 = new Competidor();
                                    $crud1->setRing($_GET['q']);
                                    $comp_ring = $crud1->getRingueComp();
                                    if (empty($comp_ring)) {
                                        echo '<option value="0">' . '<label>Selecione Competidor<label/>' . '</option>';
                                    } else {
                                        echo '<option value="0">' . '<label>Vazio<labe/>' . '</option>';
                                        foreach ($comp_ring as $arrays) {
                                            echo '<option value="' . $arrays["competidor"] . '">';
                                            $crud2->setCompetidor($arrays["competidor"]);
                                            echo $crud2->getName();
                                            echo '</option>';
                                        }
                                    }
                                    ?>
                                </select><span class="score">Name</span>

                            </li>
                            <li class="team team-bottom">
                                <select name="chave-8B">
                                    <?php
                                    require_once "../model/ring_comp.class.php";
                                    require_once "../model/competidor.class.php";
                                    $crud1 = new Ring_Comp();
                                    $crud2 = new Competidor();
                                    $crud1->setRing($_GET['q']);
                                    $comp_ring = $crud1->getRingueComp();
                                    if (empty($comp_ring)) {
                                        echo '<option value="0">' . '<label>Selecione Competidor<label/>' . '</option>';
                                    } else {
                                        echo '<option value="0">' . '<label>Vazio<labe/>' . '</option>';
                                        foreach ($comp_ring as $arrays) {
                                            echo '<option value="' . $arrays["competidor"] . '">';
                                            $crud2->setCompetidor($arrays["competidor"]);
                                            echo $crud2->getName();
                                            echo '</option>';
                                        }
                                    }
                                    ?>
                                </select><span class="score">Name</span></li>
                        </ul>
                        <input type="radio" name="cat" value="spa" checked> Sparring
                        <br />
                        <input type="radio" name="cat" value="com"> Combat
                        <input type="submit">
                    </form>
                </div> <!-- END ROUND ONE -->

                <div class="round round-two">
                    <div class="round-details">Round 2<br /></div>
                    <ul class="matchup">
                        <li class="team team-top">&nbsp;<span class="score">&nbsp;</span></li>
                        <li class="team team-bottom">&nbsp;<span class="score">&nbsp;</span></li>
                    </ul>
                    <ul class="matchup">
                        <li class="team team-top">&nbsp;<span class="score">&nbsp;</span></li>
                        <li class="team team-bottom">&nbsp;<span class="score">&nbsp;</span></li>
                    </ul>
                    <ul class="matchup">
                        <li class="team team-top">&nbsp;<span class="score">&nbsp;</span></li>
                        <li class="team team-bottom">&nbsp;<span class="score">&nbsp;</span></li>
                    </ul>
                    <ul class="matchup">
                        <li class="team team-top">&nbsp;<span class="score">&nbsp;</span></li>
                        <li class="team team-bottom">&nbsp;<span class="score">&nbsp;</span></li>
                    </ul>


                </div> <!-- END ROUND TWO -->

                <div class="round round-three">
                    <div class="round-details">Round 3<br /></div>
                    <ul class="matchup">
                        <li class="team team-top">&nbsp;<span class="score">&nbsp;</span></li>
                        <li class="team team-bottom">&nbsp;<span class="score">&nbsp;</span></li>
                    </ul>
                    <ul class="matchup">
                        <li class="team team-top">&nbsp;<span class="score">&nbsp;</span></li>
                        <li class="team team-bottom">&nbsp;<span class="score">&nbsp;</span></li>
                    </ul>
                </div> <!-- END ROUND THREE -->

                <div class="round round-four">
                    <div class="round-details">Round 3<br /></div>
                    <ul class="matchup">
                        <li class="team team-top">&nbsp;<span class="score">&nbsp;</span></li>
                        <li class="team team-bottom">&nbsp;<span class="score">&nbsp;</span></li>
                    </ul>
                </div>
            </div>


        </div>
        </div>
    </section>
    <section class="share">
        <div class="share-wrap">
            <a class="share-icon" href="https://twitter.com/_joebeason"><i class="fa fa-twitter"></i></a>
            <a class="share-icon" href="#"><i class="fa fa-facebook"></i></a>
            <a class="share-icon" href="#"><i class="fa fa-envelope"></i></a>
        </div>
    </section>




</body>

</html>