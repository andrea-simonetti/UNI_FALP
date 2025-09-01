<?php


function getRichiesteForm($conn) {
    $query = "SELECT * FROM richieste_form ORDER BY data_invio DESC";
    $result = $conn->query($query);

    if (!$result) {
        die("Errore nella query: " . $conn->error);
    }

    return $result;
}

function deleteRichiestaForm($conn, $id) {
    $stmt = $conn->prepare("DELETE FROM richieste_form WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $righe = $stmt->affected_rows;
    $stmt->close();
    return $righe; // ritorna quante righe ha eliminato
}

function insertRichiestaForm($conn, $email, $messaggio) {
    $stmt = $conn->prepare(
        "INSERT INTO richieste_form (email, messaggio) VALUES (?, ?)"
    );
    $stmt->bind_param("ss", $email, $messaggio);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

?>