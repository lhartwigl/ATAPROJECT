<?php

require_once __DIR__ . "/../model/ring_comp.class.php";
require_once __DIR__ . "/../model/helpers.php";

$ringId = isset($_GET['q']) ? (int)$_GET['q'] : 0;
$competidores = [];
if ($ringId > 0) {
    $ringModel = new Ring_Comp();
    if ($ringModel->setRing($ringId)) {
        $competidores = $ringModel->getRingueCompetidoresDetalhes();
    }
}

function renderChaveSelect(string $name, array $competidores): void
{
    echo '<select name="' . h($name) . '">';
    if (empty($competidores)) {
        echo '<option value="0">Sem competidores no ringue</option>';
    } else {
        echo '<option value="0">Vazio</option>';
        foreach ($competidores as $comp) {
            echo '<option value="' . h($comp["id"]) . '">' . h($comp["name"]) . '</option>';
        }
    }
    echo '</select>';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <title>Montar Chaves - ATA CONTROL</title>
    <meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="../assets/css/brackets.css">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Holtwood+One+SC" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Kaushan+Script|Herr+Von+Muellerhoff" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Abel" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Istok+Web|Roboto+Condensed:700" rel="stylesheet" type="text/css">
</head>

<body>
    <header class="hero">
        <div class="hero-wrap">
            <p class="intro" id="intro">ATA CONTROL</p>
            <h1 id="headline">Torneio</h1>
        </div>
    </header>

    <section id="bracket">
        <div class="container">
            <div class="split split-one">
                <div class="round round-one current">
                    <form class="chaves" action="../controller/cadastro_chaves.php" method="post">
                        <input type="hidden" value="<?php echo h($ringId); ?>" name="ring_id">
                        <div class="round-details">Round 1<br /></div>
                        <?php for ($i = 1; $i <= 8; $i++): ?>
                            <ul class="matchup">
                                <li class="team team-top">
                                    <?php renderChaveSelect("chave-{$i}A", $competidores); ?>
                                    <span class="score">Branco</span>
                                </li>
                                <li class="team team-bottom">
                                    <?php renderChaveSelect("chave-{$i}B", $competidores); ?>
                                    <span class="score">Vermelho</span>
                                </li>
                            </ul>
                        <?php endfor; ?>

                        <input type="radio" name="cat" value="spa" checked> Sparring
                        <br />
                        <input type="radio" name="cat" value="com"> Combat
                        <br />
                        <input type="submit" value="Salvar Chaves">
                    </form>
                </div>

                <div class="round round-two">
                    <div class="round-details">Round 2<br /></div>
                    <?php for ($i = 0; $i < 4; $i++): ?>
                        <ul class="matchup">
                            <li class="team team-top">&nbsp;<span class="score">&nbsp;</span></li>
                            <li class="team team-bottom">&nbsp;<span class="score">&nbsp;</span></li>
                        </ul>
                    <?php endfor; ?>
                </div>

                <div class="round round-three">
                    <div class="round-details">Semifinal<br /></div>
                    <?php for ($i = 0; $i < 2; $i++): ?>
                        <ul class="matchup">
                            <li class="team team-top">&nbsp;<span class="score">&nbsp;</span></li>
                            <li class="team team-bottom">&nbsp;<span class="score">&nbsp;</span></li>
                        </ul>
                    <?php endfor; ?>
                </div>

                <div class="round round-four">
                    <div class="round-details">Final<br /></div>
                    <ul class="matchup">
                        <li class="team team-top">&nbsp;<span class="score">&nbsp;</span></li>
                        <li class="team team-bottom">&nbsp;<span class="score">&nbsp;</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

</body>

</html>