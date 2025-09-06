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

// Prendo dal DB la descrizione "Chi siamo"
$chiSiamo = getDescrizione($conn, 1);

// Check permesso CRUD
$canEdit = haServizio('CRUD');

// Creo il template
$template = new Template("dtml/webarch/about");

// Navbar + footer
$template->setContent("navbar", loadNavbarWithLoginLogout());
$template->setContent("footer", file_get_contents("include/tags/footer.php"));

// Dati descrizione
$template->setContent("chi_siamo_id", 1);
$template->setContent("chi_siamo_titolo", htmlspecialchars($chiSiamo['titolo'] ?? ""));
$template->setContent("chi_siamo_testo", $chiSiamo['testo'] ?? "");

// Bottone visibile solo se CRUD
$template->setContent("chi_siamo_edit_btn_style", $canEdit ? "" : "display:none");
$template->setContent("chi_siamo_edit_btn_hidden", $canEdit ? "" : "hidden");

// CSRF token (opzionale)
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}
$template->setContent("csrf_token", $_SESSION['csrf']);

$template->close();
