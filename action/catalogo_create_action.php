<?php
require_once("../include/init.php");
require_once("../models/prodotti_dao.php");
riservatoAdmin('CRUD');

// Prendo i dati dal form
$categoria = $_POST['categoria'] ?? '';
$nome = $_POST['nome'] ?? '';
$descrizione = $_POST['descrizione'] ?? '';
$prezzo = $_POST['prezzo'] ?? '';
$foto = $_FILES['foto'] ?? null;

// Attributi extra
$larghezza = $_POST['larghezza'] ?? null;
$altezza = $_POST['altezza'] ?? null;
$materiale = $_POST['materiale'] ?? null;
$livello_sicurezza = $_POST['livello_sicurezza'] ?? null;
$colore = $_POST['colore'] ?? null;

// Controllo campi obbligatori
if (!$categoria || !$nome || !$prezzo) {
      popupEindirizza('Tutti i campi sono obbligatori', '../catalogo_crud.php');
    }
if (in_array($categoria, ['finestre','porte','sistemi_oscuranti'])) {
    if (empty($larghezza) || empty($altezza) || empty($materiale)) {
    popupEindirizza('Tutti i campi sono obbligatori', '../catalogo_crud.php');
    }
}

if ($categoria === 'portoni_blindati') {
    if (empty($livello_sicurezza) || empty($colore)) {
        popupEindirizza('Tutti i campi sono obbligatori', '../catalogo_crud.php');
    }
}

// Upload immagine
$upload_dir = "../img/catalogo/da_sito/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}
$foto_nome = basename($foto['name']);
move_uploaded_file($foto['tmp_name'], $upload_dir . $foto_nome);

// Percorso relativo da salvare nel DB
$foto_path = "img/catalogo/da_sito/" . $foto_nome;


// Inizio logica di inserimento
if (in_array($categoria, ['finestre','porte','sistemi_oscuranti'])) {
    // Inserisco in attributi_generali
    $id_gen = insertInAttributiGenerali($conn, $nome, $altezza, $larghezza, $materiale, $descrizione, $prezzo, $foto_path);

    if ($id_gen === false) {
        popupEback('Errore durante l’inserimento negli attributi generali');
        exit;
    }

    // Inserisco nella tabella figlia
    insertInCategoria($conn, $categoria, $id_gen);
}elseif (in_array($categoria, ['armadi','cucine','scale','zona_giorno','attivita_commerciali'])) {
    // Inserisco in attributi_minimi
    $id_min = insertInAttributiMinimi($conn, $nome, $descrizione, $prezzo, $foto_path);
    if ($id_min === false) {
        popupEback('Errore durante l’inserimento in attributi_minimi');
        exit;
    }

    // Inserisco nella tabella figlia
    insertInCategoria($conn, $categoria, $id_min);
}
elseif ($categoria === 'portoni_blindati') {
    // Inserisco direttamente in portoni_blindati
    addPortoneBlindato($conn, $nome, $livello_sicurezza, $prezzo, $descrizione, $colore, $foto_path);
} else {
        popupEback('Categoria non valida.');
    
    }

// Redirect alla pagina CRUD con messaggio
popupEindirizza('Prodotto inserito con successo!', '../dashboard.php');

?>
