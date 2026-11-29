<?php

declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/../model/CRUD/connection.php';
require_once __DIR__ . '/../model/arbitro.class.php';
require_once __DIR__ . '/../model/competidor.class.php';
require_once __DIR__ . '/../model/ring_comp.class.php';
require_once __DIR__ . '/../model/planilha_formula.class.php';
require_once __DIR__ . '/../model/planilha_armas.class.php';
require_once __DIR__ . '/../model/planilha_sparring.class.php';
require_once __DIR__ . '/../model/planilha_combat.class.php';
require_once __DIR__ . '/../model/tempo.class.php';
require_once __DIR__ . '/../controller/planilha_funcoes_principais.php';

$passed = 0;
$failed = 0;

function assertTrue(bool $condition, string $message): void
{
    global $passed, $failed;
    if ($condition) {
        $passed++;
        echo "[PASS] $message\n";
    } else {
        $failed++;
        echo "[FAIL] $message\n";
    }
}

function assertSame($expected, $actual, string $message): void
{
    assertTrue($expected === $actual, $message . " (expected: " . var_export($expected, true) . ", got: " . var_export($actual, true) . ")");
}

function initSqliteDb(): PDO
{
    $pdo = new PDO('sqlite::memory:');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON;');

    $pdo->exec('
        CREATE TABLE arbitro (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            age INTEGER NOT NULL,
            graduation INTEGER NOT NULL,
            galao INTEGER NOT NULL DEFAULT 0,
            rodada INTEGER NOT NULL DEFAULT 1,
            school TEXT NOT NULL,
            state TEXT NOT NULL,
            contry TEXT NOT NULL
        );
        CREATE TABLE competidor (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            genre TEXT NOT NULL,
            age INTEGER NOT NULL,
            graduation INTEGER NOT NULL,
            galao INTEGER NOT NULL DEFAULT 0,
            school TEXT NOT NULL,
            instructor TEXT NOT NULL,
            city TEXT NOT NULL,
            state TEXT NOT NULL,
            contry TEXT NOT NULL
        );
        CREATE TABLE ringue (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            genre TEXT NOT NULL,
            age INTEGER NOT NULL,
            graduation INTEGER NOT NULL,
            judge_a INTEGER NOT NULL DEFAULT 0,
            judge_b INTEGER NOT NULL DEFAULT 0,
            judge_c INTEGER NOT NULL DEFAULT 0,
            ring_number INTEGER NOT NULL,
            start_time TEXT NOT NULL DEFAULT "00:00",
            finish_time TEXT NOT NULL DEFAULT "00:00"
        );
        CREATE TABLE ringue_competidor (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            ringue INTEGER NOT NULL,
            competidor INTEGER NOT NULL,
            FOREIGN KEY (ringue) REFERENCES ringue(id) ON DELETE CASCADE,
            FOREIGN KEY (competidor) REFERENCES competidor(id) ON DELETE CASCADE
        );
        CREATE TABLE planilha (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            id_ringue INTEGER NOT NULL,
            categoria INTEGER NOT NULL,
            FOREIGN KEY (id_ringue) REFERENCES ringue(id) ON DELETE CASCADE
        );
        CREATE TABLE planilha_tipo_formula (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            id_planilha INTEGER NOT NULL,
            id_competidor INTEGER NOT NULL,
            nota_judge_a INTEGER NOT NULL DEFAULT 0,
            nota_judge_b INTEGER NOT NULL DEFAULT 0,
            nota_judge_c INTEGER NOT NULL DEFAULT 0,
            soma_notas INTEGER NOT NULL DEFAULT 0,
            FOREIGN KEY (id_planilha) REFERENCES planilha(id) ON DELETE CASCADE,
            FOREIGN KEY (id_competidor) REFERENCES competidor(id) ON DELETE CASCADE
        );
        CREATE TABLE planilha_tipo_sparring (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            id_planilha INTEGER NOT NULL,
            tipo_chave INTEGER NOT NULL,
            id_competidor_vermelho INTEGER NOT NULL,
            competidor_vermelho_pontos INTEGER NOT NULL DEFAULT 0,
            competidor_vermelho_advertencias INTEGER NOT NULL DEFAULT 0,
            id_competidor_branco INTEGER NOT NULL,
            competidor_branco_pontos INTEGER NOT NULL DEFAULT 0,
            competidor_branco_advertencias INTEGER NOT NULL DEFAULT 0,
            completo INTEGER NOT NULL DEFAULT 0,
            FOREIGN KEY (id_planilha) REFERENCES planilha(id) ON DELETE CASCADE
        );
        CREATE TABLE tempo_lutas (
            numero_ringue INTEGER PRIMARY KEY,
            mim INTEGER NOT NULL DEFAULT 2,
            sec INTEGER NOT NULL DEFAULT 0,
            running INTEGER NOT NULL DEFAULT 1,
            categoria INTEGER NULL,
            chave INTEGER NULL,
            remaining_seconds INTEGER NOT NULL DEFAULT 120,
            started_at INTEGER NULL
        );
    ');

    Connection::setConnection($pdo);
    return $pdo;
}

initSqliteDb();

// 1. Arbitro::setArbitro() populates $this
$arb = new Arbitro();
$arb->setName('Juiz Um')->setAge(35)->setGraduation(11)->setGalao(2)->setRodada(1)->setSchool('ATA Sul')->setState('RS')->setContry('Brasil');
$arb->insertArbitro();
$arb->setName('Juiz Dois')->setAge(30)->setGraduation(12)->setGalao(3)->setRodada(2)->setSchool('ATA Norte')->setState('SP')->setContry('Brasil');
$arb->insertArbitro();
$arb->setName('Juiz Três')->setAge(40)->setGraduation(13)->setGalao(3)->setRodada(3)->setSchool('ATA Centro')->setState('PR')->setContry('Brasil');
$arb->insertArbitro();

$arbLoaded = new Arbitro();
assertTrue($arbLoaded->setArbitro(2), 'Arbitro::setArbitro(2) returns true');
assertSame('Juiz Dois', $arbLoaded->getName(), 'Arbitro::setArbitro() populates $this->name');
assertSame(false, $arbLoaded->setArbitro(999), 'Arbitro::setArbitro(999) returns false cleanly');

// 2. Competidor + XSS payload + PASS (-1)
$comp = new Competidor();
foreach (['Alice <script>xss</script>', 'Bruno', 'Carlos'] as $idx => $nome) {
    $comp->setName($nome)->setGenre('masculino')->setAge(15 + $idx)->setGraduation(5)->setGalao(1)
        ->setSchool('ATA')->setInstructor('Mestre')->setCity('POA')->setState('RS')->setContry('Brasil');
    $comp->insertCompetidor();
}
$compLoaded = new Competidor();
assertSame(false, $compLoaded->setCompetidor(-1), 'Competidor::setCompetidor(-1) returns false');
assertSame('PASS (W.O.)', $compLoaded->getName(), 'Competidor::setCompetidor(-1) sets PASS (W.O.) label');

// 3. Ring_Comp + 3 distinct judges + JOIN
$ring = new Ring_Comp();
$ring->setGenre('masculino')->setAge(5)->setGraduation(3)->setJudge_a(1)->setJudge_b(2)->setJudge_c(3)
    ->setRing_number(7)->setStart_time('09:00')->setFinish_time('12:00');
$ring->insertRing();

$ringLoaded = new Ring_Comp();
assertTrue($ringLoaded->setRing(1), 'Ring_Comp::setRing(1) returns true');
assertSame(1, (int)$ringLoaded->getJudge_a(), 'Ring judge_a = 1');
assertSame(2, (int)$ringLoaded->getJudge_b(), 'Ring judge_b = 2');
assertSame(3, (int)$ringLoaded->getJudge_c(), 'Ring judge_c = 3');

$ringLoaded->insertCompRing(1);
$ringLoaded->insertCompRing(2);
$ringLoaded->insertCompRing(3);
$detalhes = $ringLoaded->getRingueCompetidoresDetalhes();
assertSame(3, count($detalhes), 'Ring JOIN returns 3 competitors');

// 4. Formula & Armas inheritance + Ranking sort + XSS escaping
$formula = new Formula();
$formula->setId_ringue(1);
$formula->create_plan();

$armas = new Armas();
$armas->setId_ringue(1);
$armas->create_plan();
assertSame(0, $formula->getCategoria(), 'Formula categoria = 0');
assertSame(1, $armas->getCategoria(), 'Armas categoria = 1');

$rowsForm = $formula->getPlan(1);
// Score [10, 5, 8] -> previously broken sort kept [10, 5, 8]; must sort to [10, 8, 5]
$formula->setNota_a(4)->setNota_b(3)->setNota_c(3)->update_comp($rowsForm[0]['id']); // 10 (Alice)
$formula->setNota_a(2)->setNota_b(2)->setNota_c(1)->update_comp($rowsForm[1]['id']); // 5  (Bruno)
$formula->setNota_a(3)->setNota_b(3)->setNota_c(2)->update_comp($rowsForm[2]['id']); // 8  (Carlos)

$_POST = ['ring' => '1'];
ob_start();
require __DIR__ . '/../view/placares/categorias/formula.php';
$formulaHtml = ob_get_clean();

assertTrue(strpos($formulaHtml, '<script>xss</script>') === false, 'Formula view escapes XSS');
assertTrue(strpos($formulaHtml, '&lt;script&gt;xss&lt;/script&gt;') !== false, 'Formula view renders escaped competitor name');
$posAlice = strpos($formulaHtml, 'Alice &lt;script&gt;xss&lt;/script&gt;');
$posCarlos = strpos($formulaHtml, 'Carlos');
$posBruno = strpos($formulaHtml, 'Bruno');
assertTrue($posAlice < $posCarlos && $posCarlos < $posBruno, 'Formula ranking sorted descending: Alice(10) > Carlos(8) > Bruno(5)');

// 5. Spa_crud bind fix & SQL typo fix
$spaCrud = new Spa_crud();
$fun = new Fun_plan();
ob_start();
$fun->create_spa(1, [[1, 2], [3]]);
$fun->create_com(1, [[1, 2], [3]]);
$createOutput = ob_get_clean();
assertSame('', $createOutput, 'Fun_plan::create_spa/create_com produce no stray echo output');

$spaModel = new Sparring();
$spaModel->getId_plan_bd(1);
$spaPlan = $spaModel->get_plan();
assertSame(2, count($spaPlan), 'Sparring created 2 matches (including PASS)');

$spaCrud->insert($spaModel->getId_planilha(), 15, 1, 5, 2, 2, 4, 3);
$allSpa = $spaCrud->read_plan($spaModel->getId_planilha());
$lastMatch = end($allSpa);
assertSame(4, (int)$lastMatch['competidor_branco_pontos'], 'Spa_crud::insert stores white points correctly');
assertSame(3, (int)$lastMatch['competidor_branco_advertencias'], 'Spa_crud::insert stores white warnings correctly (bug fixed)');

$spaCrud->update($spaModel->getId_planilha(), 15, 1, 6, 1, 2, 7, 2, $lastMatch['id']);
$updatedMatch = $spaCrud->read_id($lastMatch['id'])[0];
assertSame(7, (int)$updatedMatch['competidor_branco_pontos'], 'Spa_crud::update stores white points correctly');
assertSame(2, (int)$updatedMatch['competidor_branco_advertencias'], 'Spa_crud::update stores white warnings correctly (SQL typo & bind fixed)');

// 6. Fun_plan::up_chave_ponto_spa works with id_planilha
$fun->up_chave_ponto_spa(1, 2, $spaPlan[0]['tipo_chave'], 3, 1, 2, 0);
$refreshedFirst = $spaCrud->read_id($spaPlan[0]['id'])[0];
assertSame(3, (int)$refreshedFirst['competidor_vermelho_pontos'], 'Fun_plan::up_chave_ponto_spa updates red points');
assertSame(2, (int)$refreshedFirst['competidor_branco_pontos'], 'Fun_plan::up_chave_ponto_spa updates white points');

// 7. Timer decoupled from polling + set_info() bug fixed
$timer = new Temp();
$timer->set_info(7); // auto-creates on empty table without warning
assertSame(120, $timer->getRemainingSeconds(1000), 'New timer starts at 120s paused');
assertSame('02:00', $timer->getFormattedTime(1000), 'Formatted time is 02:00');
$timer->run(1000);
// Multiple reads at t=1055 must all return 65s (01:05) without double decrementing!
assertSame(65, $timer->getRemainingSeconds(1055), 'Timer at +55s is 65s (read #1)');
assertSame(65, $timer->getRemainingSeconds(1055), 'Timer at +55s is still 65s (read #2 — polling-safe)');
assertSame('01:05', $timer->getFormattedTime(1055), 'Formatted time pads single-digit seconds (01:05)');
$timer->pause(1055);
assertSame(65, $timer->getRemainingSeconds(2000), 'Paused timer freezes at 65s regardless of elapsed time');

// 8. Combat panel in botao.php uses Combat title & *_com JS functions
$_POST = ['ring' => '1', 'cat' => '4'];
ob_start();
require __DIR__ . '/../view/placares/botao.php';
$botaoHtml = ob_get_clean();
assertTrue(strpos($botaoHtml, '>Combat<') !== false, 'botao.php cat=4 displays Combat title');
assertTrue(strpos($botaoHtml, 'Mais_com(') !== false, 'botao.php cat=4 wires Mais_com()');
assertTrue(strpos($botaoHtml, 'Troca_com()') !== false, 'botao.php cat=4 wires Troca_com()');
assertTrue(strpos($botaoHtml, 'Mais_spa(') === false, 'botao.php cat=4 does not leak Mais_spa()');

// 9. Smoke-test lista_competidor, chaves, chaves_update, ver_ring, sparring, combat
$_GET = ['q' => '1', 'ring' => '1', 'cat' => 'spa'];
$_POST = ['ring' => '1', 'ring_id' => '1'];
foreach ([
    __DIR__ . '/../view/lista_competidor.php',
    __DIR__ . '/../view/chaves.php',
    __DIR__ . '/../view/chaves_update.php',
    __DIR__ . '/../view/ver_rings_cadastrados/ver_ring.php',
    __DIR__ . '/../view/placares/categorias/sparring.php',
    __DIR__ . '/../view/placares/categorias/combat.php',
] as $viewFile) {
    ob_start();
    require $viewFile;
    $html = ob_get_clean();
    assertTrue(strlen($html) > 50, 'View renders cleanly: ' . basename($viewFile));
    assertTrue(strpos($html, '<script>xss</script>') === false, 'View escapes XSS: ' . basename($viewFile));
}

// 10. Ring_Comp::delRing() works cleanly without missing require or FK errors
$ringLoaded->delRing(1);
assertSame(0, count($ringLoaded->getRings()), 'Ring_Comp::delRing(1) deletes ring and dependent plans cleanly');

echo "\nTotal: $passed passed, $failed failed.\n";
exit($failed > 0 ? 1 : 0);
