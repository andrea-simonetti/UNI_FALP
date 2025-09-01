<?php

function getFinestre($conn) {
    $sql = "
        SELECT ag.id, ag.nome, ag.descrizione, ag.prezzo, ag.foto, ag.altezza, ag.larghezza, ag.materiale
        FROM finestre f
        JOIN attributi_generali ag ON f.id = ag.id
    ";
    return $conn->query($sql);
}

function getPorte($conn) {
    $sql = "
        SELECT ag.id, ag.nome, ag.descrizione, ag.prezzo, ag.foto, ag.altezza, ag.larghezza, ag.materiale
        FROM porte p
        JOIN attributi_generali ag ON p.id = ag.id
    ";
    return $conn->query($sql);
}

function getSistemiOscuranti($conn) {
    $sql = "
        SELECT ag.id, ag.nome, ag.descrizione, ag.prezzo, ag.foto, ag.altezza, ag.larghezza, ag.materiale
        FROM sistemi_oscuranti s
        JOIN attributi_generali ag ON s.id = ag.id
    ";
    return $conn->query($sql);
}

function getArmadi($conn) {
    $sql = "
        SELECT am.id, am.nome, am.descrizione, am.prezzo, am.foto
        FROM armadi a
        JOIN attributi_minimi am ON a.id = am.id
    ";
    return $conn->query($sql);
}

function getCucine($conn) {
    $sql = "
        SELECT cu.id, cu.nome, cu.descrizione, cu.prezzo, cu.foto
        FROM cucine c
        JOIN attributi_minimi cu ON c.id = cu.id
    ";
    return $conn->query($sql);
}

function getZonaGiorno($conn) {
    $sql = "
        SELECT am.id, am.nome, am.descrizione, am.prezzo, am.foto
        FROM zona_giorno zg
        JOIN attributi_minimi am ON zg.id = am.id
    ";
    return $conn->query($sql);
}

function getScale($conn) {
    $sql = "
        SELECT sc.id, sc.nome, sc.descrizione, sc.prezzo, sc.foto
        FROM scale s
        JOIN attributi_minimi sc ON s.id = sc.id
    ";
    return $conn->query($sql);
}

function getAttivitaCommerciali($conn) {
    $sql = "
        SELECT am.id, am.nome, am.descrizione, am.prezzo, am.foto
        FROM attivita_commerciali ac
        JOIN attributi_minimi am ON ac.id = am.id
    ";
    return $conn->query($sql);
}

function getPortoniBlindati($conn) {
    $sql = "
        SELECT pb.id, pb.nome, pb.livello_sicurezza, pb.descrizione, pb.prezzo, pb.foto, pb.colore
        FROM portoni_blindati pb
       
    ";
    return $conn->query($sql);
}

function eliminaProdotto($conn, $id, $tabella) {
    // Qui $tabella è il nome della tabella "genitore"
    // Deve essere attributi_generali o attributi_minimi
    $allowed = ['attributi_generali', 'attributi_minimi', 'portoni_blindati'];
    if (!in_array($tabella, $allowed, true)) {
        die("Tabella non valida");
    }

    $sql = "DELETE FROM `$tabella` WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Errore nella preparazione della query ($tabella): " . $conn->error);
    }

    $stmt->bind_param("i", $id);
    if (!$stmt->execute()) {
        die("Errore nell'eliminazione da $tabella: " . $stmt->error);
    }
    $stmt->close();
}

function addPortoneBlindato($conn, $nome, $livello_sicurezza, $prezzo, $descrizione, $colore, $foto_path) {
    $stmt = $conn->prepare(
        "INSERT INTO portoni_blindati (nome, livello_sicurezza, prezzo, descrizione, colore, foto)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("ssdsss", $nome, $livello_sicurezza, $prezzo, $descrizione, $colore, $foto_path);
    return $stmt->execute();
}

function insertInCategoria($conn, $categoria, $id_min) {
    $stmt = $conn->prepare("INSERT INTO {$categoria} (id) VALUES (?)");
    $stmt->bind_param("i", $id_min);
    return $stmt->execute();
}


function insertInAttributiGenerali($conn, $nome, $altezza, $larghezza, $materiale, $descrizione, $prezzo, $foto_path) {
    $stmt = $conn->prepare(
        "INSERT INTO attributi_generali (nome, altezza, larghezza, materiale, descrizione, prezzo, foto)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("sddssds", $nome, $altezza, $larghezza, $materiale, $descrizione, $prezzo, $foto_path);
    $ok = $stmt->execute();
    $id = $stmt->insert_id;
    $stmt->close();
    return $ok ? $id : false;
}

function insertInAttributiMinimi($conn, $nome, $descrizione, $prezzo, $foto_path) {
    $stmt = $conn->prepare(
        "INSERT INTO attributi_minimi (nome, descrizione, prezzo, foto)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssds", $nome, $descrizione, $prezzo, $foto_path);
    $ok = $stmt->execute();
    $id = $stmt->insert_id;
    $stmt->close();
    return $ok ? $id : false;
}







   
   


