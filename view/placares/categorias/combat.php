<?php

require_once __DIR__ . "/_render_helpers.php";
require_once __DIR__ . "/../../../model/planilha_combat.class.php";

renderCategoriaLuta(new Combat(), 'Combat', 'save_com', 'troca_com');
