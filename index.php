<?php
require_once("include/init.php");
require_once("models/descrizioni_dao.php");

// Se arriva un POST ed ha CRUD -> aggiorna
if ($_SERVER['REQUEST_METHOD'] === 'POST' && haServizio('CRUD')) {
    $id     = (int)($_POST['id'] ?? 0);
    $titolo = $_POST['titolo'] ?? '';
    $testo  = $_POST['testo'] ?? '';
    updateDescrizione($conn, $id, $titolo, $testo);
}

// Prendo le tre card (supponiamo: id 2,3,4)
$d1 = getDescrizione($conn, 2);
$d2 = getDescrizione($conn, 3);
$d3 = getDescrizione($conn, 4);

$canEdit = haServizio('CRUD');

$template = new Template("dtml/webarch/index");

// Blocchi riutilizzabili
$template->setContent("navbar", loadNavbarWithLoginLogout());
$template->setContent("carusel_home", file_get_contents("include/tags/home/carusel_home.php"));
// $template->setContent("facts_home", file_get_contents("include/tags/home/facts_home.php"));
$template->setContent("catalogo_home", file_get_contents("include/tags/home/catalogo_home.php"));
$template->setContent("footer", file_get_contents("include/tags/footer.php"));

// Dati d1
$template->setContent("d1_id", 2);
$template->setContent("d1_titolo", htmlspecialchars($d1['titolo'] ?? ""));
$template->setContent("d1_testo", $d1['testo'] ?? "");

// Dati d2
$template->setContent("d2_id", 3);
$template->setContent("d2_titolo", htmlspecialchars($d2['titolo'] ?? ""));
$template->setContent("d2_testo", $d2['testo'] ?? "");

// Dati d3
$template->setContent("d3_id", 4);
$template->setContent("d3_titolo", htmlspecialchars($d3['titolo'] ?? ""));
$template->setContent("d3_testo", $d3['testo'] ?? "");

// Bottone visibile solo se CRUD (uso solo hidden)
$template->setContent("d1_edit_btn_hidden", $canEdit ? "" : "hidden");
$template->setContent("d2_edit_btn_hidden", $canEdit ? "" : "hidden");
$template->setContent("d3_edit_btn_hidden", $canEdit ? "" : "hidden");

// CSRF token (opzionale: ricordati di verificarlo in POST se vuoi usarlo davvero)
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}
$template->setContent("csrf_token", $_SESSION['csrf']);

$template->close();
