<?php
require_once '../include/init.php';
require_once '../models/prodotti_dao.php';

session_start();

// Controllo permesso
riservatoAdmin('CRUD');

// Recupero ID prodotto
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$tabella = $_GET['tabella'] ?? '';
if ($id <= 0) {
    popupEback('Id prodotto non valido.');
}

// Elimina dal DB
eliminaProdotto($conn, $id, $tabella); 

// Torna alla pagina catalogo
popupEindirizza('Prodotto eliminato con successo!', '../catalogo.php');
