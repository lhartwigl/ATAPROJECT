<?php

require_once __DIR__ . "/../../model/ring_comp.class.php";
require_once __DIR__ . "/../../model/tempo.class.php";
require_once __DIR__ . "/../../model/helpers.php";

$ringId = isset($_POST['ring']) ? (int)$_POST['ring'] : 0;
if ($ringId <= 0) {
    exit;
}

$ringModel = new Ring_Comp();
if (!$ringModel->setRing($ringId)) {
    exit;
}
$ringNumber = $ringModel->getRing_number();

$timer = new Temp();
$timer->set_info($ringNumber);

if (!empty($_POST['action'])) {
    switch ($_POST['action']) {
        case 'create':
            $timer->cria_luta();
            break;
        case 'pause':
            $timer->pause();
            break;
        case 'start':
            $timer->run();
            break;
    }
}

$remaining = $timer->getRemainingSeconds();
if ($remaining === 0 && $timer->getRunning() === 0) {
    $timer->pause();
}

echo '<table class="cronus">';
echo '<tr><th>CRONOMETRO</th></tr>';
echo '<tr><th>' . h($timer->getFormattedTime()) . '</th></tr>';
echo '</table>';
