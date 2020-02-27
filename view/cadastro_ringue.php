<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Register</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/registro.css">
</head>

<body>
    <a class="home-b" href="../index.html"> Home </a>

    <div class="form">
        <form action="../controller/cadastro_ringue.php" method="POST">

            <label id="genre"> Genêro </label>
            <label class="container"> Masculino
                <input type="radio" checked="checked" name="genre" value="masculino">
                <span class="checkmark"></span>
            </label>


            <label class="container"> Feminino
                <input type="radio" name="genre" value="feminino">
                <span class="checkmark"></span>
            </label>


            </table>
            <table>
                <tr>
                    <!-- Inicio da table -->
                    <th>
                        <div class="box">
                            <label>Numero do ringue:</label>
                            <select class="div-select2" name="ring_number" required>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                                <option value="6">6</option>
                                <option value="7">7</option>
                                <option value="8">8</option>
                                <option value="9">9</option>
                                <option value="10">10</option>
                                <option value="11">11</option>
                                <option value="12">12</option>
                                <option value="13">13</option>
                                <option value="14">14</option>
                                <option value="15">15</option>
                                <option value="16">16</option>
                            </select><br />
                        </div>
                    </th>

                    <th>
                        <div class="box">
                            <label>Hora de inicio:</label>
                            <select name="start_time" class="div-select2">
                                <option value="test">00:00</option>
                            </select>
                        </div>
                    </th>
                    <th>
                        <div class="box">
                            <label>Hora de termino:</label>
                            <select name="finish_time" class="div-select2">
                                <option value="test">00:00</option>
                            </select><br />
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
                                <option value="10">60 - X</option>
                            </select><br />
                        </div>
                    </th>
                    <th>
                        <div class="box">
                            <label>Graduação:</label>
                            <select name="graduation" class="grad div-select2">
                                <option value="1">Nivel 1</option>
                                <option value="2">Nivel 2</option>
                                <option value="3">Nivel 3</option>
                                <option value="4">Vermelha e Preta</option>
                                <option value="5">1º Dan</option>
                                <option value="6">2º & 3º Dan</option>
                                <option value="7">4º & 5º Dan</option>
                                <option value="8">6º & 7º Dan</option>
                                <option value="9">8º & 9º Dan</option>
                            </select><br />
                        </div>
                    </th>
                </tr>
                <tr>
                    <td>
                        <div class="box">
                            <label>Juiz A:</label>
                            <select name="judge_a" class="Judd div-select2">
                                <?php
                                require_once "../model/arbitro.class.php";
                                $crud = new Arbitro();
                                $judges = $crud->getArbitros();
                                if (empty($judges)) {
                                    echo '<option value="0">' . '<label>There is no judge<labe/>' . '</option>';
                                } else {
                                    foreach ($judges as $arrays) {
                                        echo '<option value="' . $arrays["id"] . '">';
                                        echo $arrays["name"];
                                        echo '</option>';
                                    }
                                }
                                ?>
                        </div>
                    </td>
                    </select><br />

                    <td>
                        <div class="box">
                            <label>Juiz B:</label>
                            <select name="judge_b" class="div-select2">
                                <?php
                                require_once "../model/arbitro.class.php";
                                $crud = new Arbitro();
                                $judges = $crud->getArbitros();
                                if (empty($judges)) {
                                    echo '<option value="0">' . '<label>There is no judge<labe/>' . '</option>';
                                } else {
                                    foreach ($judges as $arrays) {
                                        echo '<option value="' . $arrays["id"] . '">';
                                        echo $arrays["name"];
                                        echo '</option>';
                                    }
                                }
                                ?>
                        </div>
                    </td>
                    </select><br />
                    <td>
                        <div class="box">
                            <label>Juiz C:</label>
                            <select name="judge_c" class="div-select2">
                                <?php
                                require_once "../model/arbitro.class.php";
                                $crud = new Arbitro();
                                $judges = $crud->getArbitros();
                                if (empty($judges)) {
                                    echo '<option value="0">' . '<label>There is no judge<labe/>' . '</option>';
                                } else {
                                    foreach ($judges as $arrays) {
                                        echo '<option value="' . $arrays["id"] . '">';
                                        echo $arrays["name"];
                                        echo '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </td>
                    <br />

                </tr>
            </table>


            <button class="button2 button" type="reset">Redefinir</button>
            <button class="button2 button" type="submit">Registrar</button>

        </form>
    </div>
</body>

</html>