<?php

require_once __DIR__ . "/_render_helpers.php";
require_once __DIR__ . "/../../../model/planilha_armas.class.php";

renderCategoriaNotas(new Armas(), 'Armas', 'save_arm');
