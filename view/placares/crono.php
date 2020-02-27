<?php

require_once "../../model/ring_comp.class.php";
require_once "../../model/tempo.class.php";

$crud2 = new Ring_Comp();
$crud2->setRing($_POST['ring']);
$ring = $crud2->getRing_number();

$crud = new Temp();
$crud->set_info($ring);
$criou = 0;

if (!empty($_POST['action'])) {
    switch ($_POST['action']) {
        case 'create':
            $crud->cria_luta();
            $criou = 1;
            break;
        case 'pause':
            $crud->pause();
            break;
        case 'start':
            $crud->run();
            break;
    };
}

$sec = $crud->getSec();
$mim = $crud->getMim();

print_r('<table class="cronus">');
print_r('<tr>');
print_r('<th>');
print_r('CRONOMETRO');
print_r('</th>');
print_r('</tr>');
print_r('<th>');
if ($sec == 0) {
    print_r('0' . $mim . ':0' . $sec . ' ');
} else {
    print_r('0' . $mim . ':' . $sec . ' ');
}
print_r('</th>');
print_r('</tr>');
print_r('</table>');

if (($mim == 0) && ($sec == 0)) {
    $crud->pause();
} else if ($sec == 0) {
    $sec = 60;
    $mim--;
}

if (($mim >= 0) && ($sec > 0) && ($criou == 0)) {
    $sec--;
}

if (empty($crud->getRunning())) {
    $crud->setSec($sec);
    $crud->setMim($mim);
    $crud->update();
}
