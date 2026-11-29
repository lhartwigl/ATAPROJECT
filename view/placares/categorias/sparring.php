<?php

require_once __DIR__ . "/_render_helpers.php";
require_once __DIR__ . "/../../../model/planilha_sparring.class.php";

renderCategoriaLuta(new Sparring(), 'Sparring', 'save_spa', 'troca_spa');
