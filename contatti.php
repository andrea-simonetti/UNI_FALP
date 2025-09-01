<?php
require_once("include/init.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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

$template->close();
