<?php
require_once("include/init.php");
require_once("models/descrizioni_dao.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Se arriva un POST ed ha CRUD -> aggiorna
if ($_SERVER['REQUEST_METHOD'] === 'POST' && haServizio('CRUD')) {
    $id     = (int)($_POST['id'] ?? 0);
    $titolo = $_POST['titolo'] ?? '';
    $testo  = $_POST['testo'] ?? '';
    updateDescrizione($conn, $id, $titolo, $testo);
}

$indirizzo = getDescrizione($conn, 5);
$telefono = getDescrizione($conn, 6);
$email = getDescrizione($conn, 7);

$canEdit = haServizio('CRUD');

// Genera captcha e salva in sessione
$captcha_code = (string)random_int(1000, 9999);
$_SESSION['captcha_code'] = $captcha_code;

$template = new Template("dtml/webarch/contatti");

$template->setContent("navbar", loadNavbarWithLoginLogout());
$template->setContent("footer", file_get_contents("include/tags/footer.php"));

// Se l'utente può vedere il form
if (haServizio('Visualizza Form')) {
    // Eseguo il PHP del form invece di leggerlo come testo
    ob_start();
    include("include/tags/form_contatti.php");
    $form_html = ob_get_clean();
    $template->setContent("form", $form_html);
} else {
    $template->setContent("form", '<p class="text-danger text-center">Effettua l\'accesso per <a href="login.php" class="text-decoration-underline">contattarci direttamente dal sito</a>.</p>');
}
// Dati indirizzo
$template->setContent("indirizzo_id", 5);
$template->setContent("indirizzo_titolo", htmlspecialchars($indirizzo['titolo'] ?? ""));
$template->setContent("indirizzo_testo", $indirizzo['testo'] ?? "");

// Dati telefono
$template->setContent("telefono_id", 6);
$template->setContent("telefono_titolo", htmlspecialchars($telefono['titolo'] ?? ""));
$template->setContent("telefono_testo", $telefono['testo'] ?? "");

// Dati email
$template->setContent("email_id", 7);
$template->setContent("email_titolo", htmlspecialchars($email['titolo'] ?? ""));
$template->setContent("email_testo", $email['testo'] ?? "");

// Bottone visibile solo se CRUD (uso solo hidden)
$template->setContent("indirizzo_edit_btn_hidden", $canEdit ? "" : "hidden");
$template->setContent("telefono_edit_btn_hidden", $canEdit ? "" : "hidden");
$template->setContent("email_edit_btn_hidden", $canEdit ? "" : "hidden");

// CSRF token (opzionale: ricordati di verificarlo in POST se vuoi usarlo davvero)
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}
$template->setContent("csrf_token", $_SESSION['csrf']);
$template->close();
