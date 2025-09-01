<?php
require_once("../include/init.php");
require_once("../models/form_dao.php");
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user']['email'])) {
    popupEindirizza('Devi essere loggato per inviare un messaggio.', '../index.php');
}

$email           = $_SESSION['user']['email'];
$messaggio       = isset($_POST['messaggio']) ? trim((string)$_POST['messaggio']) : '';
$captcha_input   = isset($_POST['captcha']) ? trim((string)$_POST['captcha']) : '';
$captcha_session = isset($_SESSION['captcha_code']) ? (string)$_SESSION['captcha_code'] : '';

// Controllo compilazione
if ($messaggio === '' || $captcha_input === '') {
    popupEback('Compila tutti i campi richiesti.');
}

// Controllo captcha
if ($captcha_input !== $captcha_session) {
    popupEback('Codice di verifica errato. Riprova.');
}

// Inserimento in DB
if (insertRichiestaForm($conn, $email, $messaggio)) {
    popupEindirizza("Richiesta inviata con successo.", "../index.php");
} else {
    popupEback("Errore durante l'invio della richiesta.");
}


$stmt->close();
?>
