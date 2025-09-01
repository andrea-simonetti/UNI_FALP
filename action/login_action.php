<?php
require_once("../include/init.php");
require_once("../models/utente_dao.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        popupEback("Email e password sono obbligatori.");
    }

    $result = getUtenteByEmail($conn, $email);

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

if (password_verify($password, $user['password'])) {
    // Login OK, salva dati utente in sessione
    $_SESSION['user'] = [
        'id' => $user['id'],
        'username' => $email,
        'name' => $user['nome'],
        'surname' => $user['cognome'],
        'email' => $email
    ];

   $_SESSION['gruppi'] = getGruppiByUtenteId($conn, $user['id']);

   $_SESSION['servizi'] = getServiziByUtenteId($conn, $user['id']);

if (in_array('admin', $_SESSION['gruppi'])) {
    header("Location: ../index.php"); //prima reindirizzavo ad un altra pagina, tengo l'if nel caso dovessi cambiare idea
} else {
    header("Location: ../index.php");
}
exit;

} else {
         popupEback("Password errata.");
        }
    } else {
       popupEback("Nessun utente trovato con questa email.");
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: login.php");
    exit;
}
