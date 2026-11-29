<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <title>Cadastro de Ringue - ATA CONTROL</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/registro.css">
</head>

<body>
    <a class="home-b" href="../index.html"> Home </a>

    <?php
    require_once __DIR__ . "/../model/arbitro.class.php";
    require_once __DIR__ . "/../model/helpers.php";
    $arbModel = new Arbitro();
    $judges = $arbModel->getArbitros();

    function renderJudgeOptions(array $judges): void
    {
        if (empty($judges)) {
            echo '<option value="0">Nenhum árbitro cadastrado</option>';
            return;
        }
        foreach ($judges as $judge) {
            echo '<option value="' . h($judge["id"]) . '">' . h($judge["name"]) . '</option>';
        }
    }
    ?>

    <div class="form">
        <form action="../controller/cadastro_ringue.php" method="POST">

            <label id="genre">Gênero</label>
            <label class="container"> Masculino
                <input type="radio" checked="checked" name="genre" value="masculino">
                <span class="checkmark"></span>
            </label>

            <label class="container"> Feminino
                <input type="radio" name="genre" value="feminino">
                <span class="checkmark"></span>
            </label>

            <table>
                <tr>
                    <th>
                        <div class="box">
                            <label>Número do ringue:</label>
                            <select class="div-select2" name="ring_number" required>
                                <?php for ($n = 1; $n <= 16; $n++): ?>
                                    <option value="<?php echo $n; ?>"><?php echo $n; ?></option>
                                <?php endfor; ?>
                            </select><br />
                        </div>
                    </th>

                    <th>
                        <div class="box">
                            <label>Hora de início:</label>
                            <input type="time" name="start_time" value="08:00" class="div-select2" required>
                        </div>
                    </th>
                    <th>
                        <div class="box">
                            <label>Hora de término:</label>
                            <input type="time" name="finish_time" value="18:00" class="div-select2" required><br />
                        </div>
                    </th>
                </tr>

                <tr>
                    <th>
                        <div class="box">
                            <label>Idade:</label>
                            <select name="age" class="idade div-select2">
                                <option value="1">5 - 6</option>
                                <option value="2">7 - 8</option>
                                <option value="3">9 - 11</option>
                                <option value="4">12 - 14</option>
                                <option value="5">15 - 17</option>
                                <option value="6">18 - 29</option>
                                <option value="7">30 - 39</option>
                                <option value="8">40 - 49</option>
                                <option value="9">50 - 59</option>
                                <option value="10">60+</option>
                            </select><br />
                        </div>
                    </th>
                    <th>
                        <div class="box">
                            <label>Graduação:</label>
                            <select name="graduation" class="grad div-select2">
                                <option value="1">Nível 1</option>
                                <option value="2">Nível 2</option>
                                <option value="3">Nível 3</option>
                                <option value="4">Vermelha e Preta</option>
                                <option value="5">1º Dan</option>
                                <option value="6">2º &amp; 3º Dan</option>
                                <option value="7">4º &amp; 5º Dan</option>
                                <option value="8">6º &amp; 7º Dan</option>
                                <option value="9">8º &amp; 9º Dan</option>
                            </select><br />
                        </div>
                    </th>
                </tr>
                <tr>
                    <td>
                        <div class="box">
                            <label>Juiz A:</label>
                            <select name="judge_a" class="Judd div-select2">
                                <?php renderJudgeOptions($judges); ?>
                            </select>
                        </div>
                    </td>
                    <td>
                        <div class="box">
                            <label>Juiz B:</label>
                            <select name="judge_b" class="div-select2">
                                <?php renderJudgeOptions($judges); ?>
                            </select>
                        </div>
                    </td>
                    <td>
                        <div class="box">
                            <label>Juiz C:</label>
                            <select name="judge_c" class="div-select2">
                                <?php renderJudgeOptions($judges); ?>
                            </select>
                        </div>
                    </td>
                </tr>
            </table>

            <button class="button2 button" type="reset">Redefinir</button>
            <button class="button2 button" type="submit">Registrar</button>

        </form>
    </div>
</body>

</html>