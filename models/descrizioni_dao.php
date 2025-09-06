<?php

function getDescrizione($conn, $id) {
    $query = "SELECT * FROM descrizioni WHERE id = " . intval($id);
    $result = $conn->query($query);

    if (!$result) {
        die("Errore nella query: " . $conn->error);
    }

    return $result->fetch_assoc(); // ritorna direttamente l’array 
}

function updateDescrizione(mysqli $conn, int $id, string $titolo, string $testo): bool{
    $sql = "UPDATE descrizioni SET titolo = ?, testo = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        // loggare se vuoi: error_log("Prepare fallita: " . $conn->error);
        return false;
    }

    // ssi = string, string, int
    if (!$stmt->bind_param("ssi", $titolo, $testo, $id)) {
        $stmt->close();
        return false;
    }

    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

?>