<?php

require_once "../../model/tempo.class.php";
require_once "../../model/ring_comp.class.php";
require_once "../../model/planilha_sparring.class.php";
require_once "../../model/planilha_combat.class.php";
require_once "../../model/competidor.class.php";

$crud = new Temp();
$crud2 = new Ring_Comp();

$crud2->setRing($_POST['ring']);
$crud->set_info($crud2->getRing_number());

$crud->setCategoria($_POST['cat']);
$crud->up_cat();

$crud->setNumero_ring($crud2->getRing_number());

switch ($_POST['cat']) {
    case 1:
        print_r('<section class="formulab">');
        print_r('<span > Formula </span></br><br>');

        print_r('<table class="formulab2">');
        print_r('<tr>');
        print_r('Nota Juiz A: <input type="number" id="a"><br/>');
        print_r('<button onclick="Nota(a, 1)" class="button button2 b2">1</button><button onclick="Nota(a, 2)" class="button button2 b2">2</button>');
        print_r('<button onclick="Nota(a, 3)" class="button button2 b2">3</button><button onclick="Nota(a, 4)" class="button button2 b2">4</button>');
        print_r('<button onclick="Nota(a, 5)" class="button button2 b2">5</button><button onclick="Nota(a, 6)" class="button button2 b2">6</button>');
        print_r('<button onclick="Nota(a, 7)" class="button button2 b2">7</button><button onclick="Nota(a, 8)" class="button button2 b2">8</button>');
        print_r('<button onclick="Nota(a, 9)" class="button button2 b2">9</button><button onclick="Nota(a, 0)" class="button button2 b2">0</button>');
        print_r('</tr>');
        print_r('<br />');
        print_r('<br />');
        print_r('<tr>');
        print_r('Nota Juiz B: <input type="number" id="b"><br/>');
        print_r('<button onclick="Nota(b, 1)" class="button button2 b2">1</button><button onclick="Nota(b, 2)" class="button button2 b2">2</button>');
        print_r('<button onclick="Nota(b, 3)" class="button button2 b2">3</button><button onclick="Nota(b, 4)" class="button button2 b2">4</button>');
        print_r('<button onclick="Nota(b, 5)" class="button button2 b2">5</button><button onclick="Nota(b, 6)" class="button button2 b2">6</button>');
        print_r('<button onclick="Nota(b, 7)" class="button button2 b2">7</button><button onclick="Nota(b, 8)" class="button button2 b2">8</button>');
        print_r('<button onclick="Nota(b, 9)" class="button button2 b2">9</button><button onclick="Nota(b, 0)" class="button button2 b2">0</button>');
        print_r('</tr>');
        print_r('<br />');
        print_r('<br />');
        print_r('<tr>');
        print_r('Nota Juiz C: <input type="number" id="c"><br/>');
        print_r('<button onclick="Nota(c, 1)" class="button button2 b2">1</button><button onclick="Nota(c, 2)" class="button button2 b2">2</button>');
        print_r('<button onclick="Nota(c, 3)" class="button button2 b2">3</button><button onclick="Nota(c, 4)" class="button button2 b2">4</button>');
        print_r('<button onclick="Nota(c, 5)" class="button button2 b2">5</button><button onclick="Nota(c, 6)" class="button button2 b2">6</button>');
        print_r('<button onclick="Nota(c, 7)" class="button button2 b2">7</button><button onclick="Nota(c, 8)" class="button button2 b2">8</button>');
        print_r('<button onclick="Nota(c, 9)" class="button button2 b2">9</button><button onclick="Nota(c, 0)" class="button button2 b2">0</button>');
        print_r('</tr>');
        print_r('<br />');
        print_r('<br />');
        print_r('<tr>');
        print_r('<button onclick="Form()" class="button button2" id="form_b">Enviar</button>');
        print_r('</td>');
        print_r('<br />');
        print_r('<br />');
        print_r('</tr>');
        print_r('</table>');
        print_r('</section>');

        break;
    case 2:
        print_r('<section class="formulab">');
        print_r('<span > Armas </span></br><br>');
        print_r('<table class="formulab2">');
        print_r('<tr>');
        print_r('Nota Juiz A: <input type="number" id="a"><br/>');
        print_r('<button onclick="Nota(a, 1)" class="button button2 b2">1</button><button onclick="Nota(a, 2)" class="button button2 b2">2</button>');
        print_r('<button onclick="Nota(a, 3)" class="button button2 b2">3</button><button onclick="Nota(a, 4)" class="button button2 b2">4</button>');
        print_r('<button onclick="Nota(a, 5)" class="button button2 b2">5</button><button onclick="Nota(a, 6)" class="button button2 b2">6</button>');
        print_r('<button onclick="Nota(a, 7)" class="button button2 b2">7</button><button onclick="Nota(a, 8)" class="button button2 b2">8</button>');
        print_r('<button onclick="Nota(a, 9)" class="button button2 b2">9</button><button onclick="Nota(a, 0)" class="button button2 b2">0</button>');
        print_r('</tr>');
        print_r('<br />');
        print_r('<br />');
        print_r('<tr>');
        print_r('Nota Juiz B: <input type="number" id="b"><br/>');
        print_r('<button onclick="Nota(b, 1)" class="button button2 b2">1</button><button onclick="Nota(b, 2)" class="button button2 b2">2</button>');
        print_r('<button onclick="Nota(b, 3)" class="button button2 b2">3</button><button onclick="Nota(b, 4)" class="button button2 b2">4</button>');
        print_r('<button onclick="Nota(b, 5)" class="button button2 b2">5</button><button onclick="Nota(b, 6)" class="button button2 b2">6</button>');
        print_r('<button onclick="Nota(b, 7)" class="button button2 b2">7</button><button onclick="Nota(b, 8)" class="button button2 b2">8</button>');
        print_r('<button onclick="Nota(b, 9)" class="button button2 b2">9</button><button onclick="Nota(b, 0)" class="button button2 b2">0</button>');
        print_r('</tr>');
        print_r('<br />');
        print_r('<br />');
        print_r('<tr>');
        print_r('Nota Juiz C: <input type="number" id="c"><br/>');
        print_r('<button onclick="Nota(c, 1)" class="button button2 b2">1</button><button onclick="Nota(c, 2)" class="button button2 b2">2</button>');
        print_r('<button onclick="Nota(c, 3)" class="button button2 b2">3</button><button onclick="Nota(c, 4)" class="button button2 b2">4</button>');
        print_r('<button onclick="Nota(c, 5)" class="button button2 b2">5</button><button onclick="Nota(c, 6)" class="button button2 b2">6</button>');
        print_r('<button onclick="Nota(c, 7)" class="button button2 b2">7</button><button onclick="Nota(c, 8)" class="button button2 b2">8</button>');
        print_r('<button onclick="Nota(c, 9)" class="button button2 b2">9</button><button onclick="Nota(c, 0)" class="button button2 b2">0</button>');
        print_r('</tr>');
        print_r('<br />');
        print_r('<br />');
        print_r('<tr>');
        print_r('<button onclick="Arm()" class="button button2" id="form_b">Enviar</button>');
        print_r('</td>');
        print_r('<br />');
        print_r('<br />');
        print_r('</tr>');
        print_r('</table>');
        print_r('</section>');
        break;
    case 3:
        $crud = new Sparring();
        $ring = $_POST['ring'];
        $crud->setId_ringue($ring);
        $crud->getId_plan_bd($ring);
        $plan = $crud->get_plan();
        $aux = 20;
        foreach ($plan as $array) {
            if (($array['tipo_chave'] < $aux) && (empty($array['completo']))) {
                $chave_id = $array['id'];
                $planilha_id = $array['id_planilha'];
                $aux = $array['tipo_chave'];
            }
        }

        $crud->setPlan_id($chave_id, $planilha_id);
        $plan = $crud->get_plan();
        $plan = $plan[0];
        $crud = new Competidor();
        $crud->setCompetidor($plan['id_competidor_vermelho']);

        print_r('<span class="title"> Sparring </span></br><br>');
        print_r('<section class="bfunctions">');
        print_r('<button onclick="Reset()" id="reset" class="button button2">Reset</button>');
        print_r('<button onclick="Start()" id="start" class="button button2">Inicio</button>');
        print_r('<button onclick="Pause()" id="pause" class="button button2">Pause</button>');
        print_r('<br />');
        print_r('<button onclick="Troca_spa()" id="next"  class="button button2 finalizar">Finalizar Luta</button>');

        print_r('</section>');

        print_r('<br />');
        print_r('<br />');
        print_r('<table class="sparring_functions">');
        print_r('<tr>');
        print_r('<td>');
        print_r($crud->getName() . '<br/>');
        print_r('<label>Ponto vermelho: </label><input type="number" id="p_v"><br/>');
        print_r('<button onclick="Mais_spa(p_v)" id="mais" class="button button2">+</button><button onclick="Menos_spa(p_v)" id="menos" class="button button2 b2">-</button>');
        print_r('<br />');
        print_r('<label>Advertencia vermelha: </label><input type="number" id="a_v"><br/>');
        print_r('<button onclick="Mais_spa(a_v)" id="mais" class="button button2">+</button><button onclick="Menos_spa(a_v)" id="menos" class="button button2 b2">-</button>');
        print_r('</td>');
        print_r('</tr>');
        print_r('</table>');

        $crud = new Competidor();
        $crud->setCompetidor($plan['id_competidor_branco']);

        print_r('<table class="sparring_functions2">');
        print_r('<tr>');
        print_r('<td>');
        print_r($crud->getName() . '<br/>');
        print_r('<label>Ponto branco: </label><input type="number" id="p_b"><br/>');
        print_r('<button onclick="Mais_spa(p_b)" id="mais" class="button button2">+</button><button onclick="Menos_spa(p_b)" id="menos" class="button button2 b2">-</button>');
        print_r('<br />');
        print_r('<label>Advertencia branca: </label><input type="number"   id="a_b"><br/>');
        print_r('<button onclick="Mais_spa(a_b)" id="mais" class="button button2">+</button><button onclick="Menos_spa(a_b)" id="menos"  class="button button2 b2">-</button>');
        print_r('</td>');
        print_r('</tr>');
        print_r('</table>');
        break;
    case 4:
        $crud = new Combat();
        $crud->setId_ringue($_POST['ring']);
        $crud->getId_plan_bd($_POST['ring']);
        $plan = $crud->get_plan();
        $aux = 20;
        foreach ($plan as $array) {
            if (($array['tipo_chave'] < $aux) && (empty($array['completo']))) {
                $chave_id = $array['id'];
                $planilha_id = $array['id_planilha'];
                $aux = $array['tipo_chave'];
            }
        }

        $crud->setPlan_id($chave_id, $planilha_id);
        $plan = $crud->get_plan();
        $plan = $plan[0];
        $crud = new Competidor();
        $crud->setCompetidor($plan['id_competidor_vermelho']);

        print_r('<span class="title"> Sparring </span></br><br>');
        print_r('<section class="bfunctions">');
        print_r('<button onclick="Reset()" id="reset" class="button button2">Reset</button>');
        print_r('<button onclick="Start()" id="start" class="button button2">Inicio</button>');
        print_r('<button onclick="Pause()" id="pause" class="button button2">Pause</button>');
        print_r('<br />');
        print_r('<button onclick="Troca_spa()" id="next"  class="button button2 finalizar">Finalizar Luta</button>');

        print_r('</section>');

        print_r('<br />');
        print_r('<br />');
        print_r('<table class="sparring_functions">');
        print_r('<tr>');
        print_r('<td>');
        print_r($crud->getName() . '<br/>');
        print_r('<label>Ponto vermelho: </label><input type="number" id="p_v"><br/>');
        print_r('<button onclick="Mais_spa(p_v)" id="mais" class="button button2">+</button><button onclick="Menos_spa(p_v)" id="menos" class="button button2 b2">-</button>');
        print_r('<br />');
        print_r('<label>Advertencia vermelha: </label><input type="number" id="a_v"><br/>');
        print_r('<button onclick="Mais_spa(a_v)" id="mais" class="button button2">+</button><button onclick="Menos_spa(a_v)" id="menos" class="button button2 b2">-</button>');
        print_r('</td>');
        print_r('</tr>');
        print_r('</table>');

        $crud = new Competidor();
        $crud->setCompetidor($plan['id_competidor_branco']);

        print_r('<table class="sparring_functions2">');
        print_r('<tr>');
        print_r('<td>');
        print_r($crud->getName() . '<br/>');
        print_r('<label>Ponto branco: </label><input type="number" id="p_b"><br/>');
        print_r('<button onclick="Mais_spa(p_b)" id="mais" class="button button2">+</button><button onclick="Menos_spa(p_b)" id="menos" class="button button2 b2">-</button>');
        print_r('<br />');
        print_r('<label>Advertencia branca: </label><input type="number"   id="a_b"><br/>');
        print_r('<button onclick="Mais_spa(a_b)" id="mais" class="button button2">+</button><button onclick="Menos_spa(a_b)" id="menos"  class="button button2 b2">-</button>');
        print_r('</td>');
        print_r('</tr>');
        print_r('</table>');
        break;
    default:
        print_r('Nao ha uma categoria selecionada');
        break;
};
