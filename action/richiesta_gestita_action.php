<?php
require_once("../include/init.php");
require_once("../models/form_dao.php");

// Solo admin/CRUD
riservatoAdmin('CRUD');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
popupEindirizza("ID non valido.", "../form_crud.php");
}

try {
    $righeEliminate = deleteRichiestaForm($conn, $id);

    if ($righeEliminate > 0) {
        popupEindirizza("Richiesta eliminata con successo.", "../form_crud.php");
    } else {
        popupEindirizza("Nessuna richiesta trovata con l'ID specificato.", "../form_crud.php");
    }
} catch (Throwable $e) {
    popupEindirizza("Errore durante l'eliminazione della richiesta", "../form_crud.php");
}
exit;

