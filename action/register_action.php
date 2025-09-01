<?php
require_once("../include/init.php");
require_once("../models/utente_dao.php");


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $cognome = trim($_POST['cognome']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    // Validazioni lato server base
    if (empty($nome) || empty($cognome) || empty($email) || empty($password) || empty($password_confirm)) {
        popupEback("Compila tutti i campi richiesti.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    popupEback("Email non valida.");
       
    }
    if ($password !== $password_confirm) {
    popupEback("Le password non corrispondono.");
      
    }

    // Controlla se esiste già un utente con questa email
    if (emailEsiste($conn, $email)) {
popupEback("Un utente con questa email esiste già.");
    }

    // Controlla la lunghezza della password
    if (strlen($password) < 8) {
        popupEback("La password deve essere lunga almeno 8 caratteri.");
    }

    // Prepara la query per inserire l'utente
    $stmt = $conn->prepare("INSERT INTO utenti (nome, cognome, email, password) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        die("Errore nella preparazione della query: " . $conn->error);
    }

    // Associa i parametri alla query
    $stmt->bind_param("ssss", $nome, $cognome, $email, $password);

    // Esegui la query
    if (!$stmt->execute()) {
        die("Errore nell'esecuzione della query: " . $stmt->error);
}

    // Hash della password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Inserisci utente nel database
    $utente_id = inserisciUtente($conn, $nome, $cognome, $email, $password_hash);
    if ($utente_id) {    // Associa il cliente al gruppo
    assegnaGruppoUtente($conn, $utente_id, 1); // ID gruppo "cliente" = 1
    } else {
    die("Errore nella registrazione utente.");
        }
    // Messaggio + redirect
   popupEindirizza("Registrazione completata con successo. Ora puoi accedere.", "login.php");

    $stmt->close();
    $conn->close();
} else {
    header("Location: register.php");
    exit;
}
