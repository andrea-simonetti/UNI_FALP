<?php

function getUtenteByEmail($conn, $email) {
    $stmt = $conn->prepare("SELECT id, password, nome, cognome FROM utenti WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    return $stmt->get_result(); // restituisci il result da usare nel chiamante
}

function getGruppiByUtenteId($conn, $utente_id) {
    $stmt = $conn->prepare("
        SELECT g.nome 
        FROM gruppi g
        JOIN utenti_has_gruppi ug ON g.id = ug.gruppi_id
        WHERE ug.utenti_id = ?
    ");
    $stmt->bind_param("i", $utente_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $gruppi = [];
    while ($row = $result->fetch_assoc()) {
        $gruppi[] = $row['nome'];
    }

    $stmt->close();
    return $gruppi;
}

function getServiziByUtenteId($conn, $utente_id) {
    $stmt = $conn->prepare("
        SELECT s.nome 
        FROM servizi s
        JOIN servizi_has_gruppi sg ON s.id = sg.servizi_id
        JOIN utenti_has_gruppi ug ON sg.gruppi_id = ug.gruppi_id
        WHERE ug.utenti_id = ?
    ");
    $stmt->bind_param("i", $utente_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $servizi = [];
    while ($row = $result->fetch_assoc()) {
        $servizi[] = $row['nome'];
    }

    $stmt->close();
    return $servizi;
}

function emailEsiste($conn, $email) {
    $stmt = $conn->prepare("SELECT id FROM utenti WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();  // serve per usare num_rows
    $esiste = $stmt->num_rows > 0;
    $stmt->close();
    return $esiste;
}

function inserisciUtente($conn, $nome, $cognome, $email, $password_hash) {
    $stmt = $conn->prepare("INSERT INTO utenti (nome, cognome, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nome, $cognome, $email, $password_hash);

    if ($stmt->execute()) {
        $id = $stmt->insert_id; // restituisci l’ID del nuovo utente
        $stmt->close();
        return $id;
    } else {
        $stmt->close();
        return false;
    }
}

function assegnaGruppoUtente($conn, $utente_id, $gruppo_id) {
    $stmt = $conn->prepare("INSERT INTO utenti_has_gruppi (utenti_id, gruppi_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $utente_id, $gruppo_id);
    $stmt->execute();
    $stmt->close();
}
