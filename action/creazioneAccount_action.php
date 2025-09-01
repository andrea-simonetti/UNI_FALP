<?php
require_once("../include/init.php");
require_once("../models/utente_dao.php");

riservatoAdmin('CRUD');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $cognome = trim($_POST['cognome']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $ruolo = $_POST['ruolo'];

    // Validazioni lato server base
    if (empty($nome) || empty($cognome) || empty($email) || empty($password) || empty($ruolo)) {
       popupEback('Compila tutti i campi richiesti.');
      
    }

   
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
       popupEback('Email non valida.');
    }
  
    // Controlla se esiste già un utente con questa email
    if (emailEsiste($conn, $email)) {
   popupEback('Email già registrata.');
    }

    // Controllo password
    if (strlen($password) < 6) {
        popupEback('La password deve essere di almeno 6 caratteri.');
    }

    // Controllo ruolo
    if (!in_array($ruolo, ['admin', 'cliente'])) {
        popupEback('Ruolo non valido. Scegli tra "admin" o "cliente".');
}

    // Hash della password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Inserisci utente nel database
    $utente_id = inserisciUtente($conn, $nome, $cognome, $email, $password_hash);
    if ($utente_id) {    // Associa il cliente al gruppo
        if ($ruolo === 'admin') {
            assegnaGruppoUtente($conn, $utente_id, 2); // ID gruppo "admin" = 2
        } else {
            // Default a cliente se non è admin
            assegnaGruppoUtente($conn, $utente_id, 1); // ID gruppo "cliente" = 1
        }
    } else {
    popupEback('Errore durante la creazione dell\'account. Riprova più tardi.');
        }
 popupEindirizza('Account creato con successo.', '../index.php');

    $stmt->close();
    $conn->close();
} else {
    header("Location: user_crud.php");
    exit;
}
