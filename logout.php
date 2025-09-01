<?php
session_start();

// Cancella tutte le variabili di sessione
$_SESSION = [];

// Distruggi la sessione
session_destroy();

// Elimina il cookie della sessione (opzionale ma consigliato)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Reindirizza alla home o login
header("Location: index.php");
exit;
