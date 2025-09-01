<?php
require_once("include/init.php");
require_once("models/prodotti_dao.php");

$tipo = $_GET["tipo"] ?? "finestre"; //finestre di default

// Mappa tipo funzione
$funzioni = [
    "finestre" => "getFinestre",
    "porte" => "getPorte",
    "sistemi_oscuranti" => "getSistemiOscuranti"
];

// Validazione
if (!isset($funzioni[$tipo])) {
    die("Categoria non valida.");
}

$funzione = $funzioni[$tipo];
$result = $funzione($conn);

// Template unico
$template = new Template("dtml/webarch/porte_finestre_sistemioscuranti");
$template->setTagStyle(SQUARE);

// Riempimento
while ($row = $result->fetch_assoc()) {
    $template->setContent("id", $row["id"]);
    $template->setContent("nome", $row["nome"]);
    $template->setContent("descrizione", $row["descrizione"]);
    $template->setContent("prezzo", $row["prezzo"]);
    $template->setContent("foto", $row["foto"]);
    $template->setContent("altezza", $row["altezza"]);
    $template->setContent("larghezza", $row["larghezza"]);
    $template->setContent("materiale", $row["materiale"]);

$pulsanti = '';

// Pulsante WhatsApp se sei cliente
if (haServizio('Contatta per info')) {
    $pulsanti .= generaPulsanteWhatsApp($row["nome"]) . ' ';
}

// Pulsante admin
if (haServizio('CRUD')) { 
    $idProdotto = intval($row['id']);
    
    $pulsanti .= '<a href="action/catalogo_elimina_action.php?id=' . $idProdotto . '&tabella=attributi_generali"  
                    class="btn btn-danger"
                    onclick="return confirm(\'Sei sicuro di voler eliminare questo prodotto?\')">
                    <i class="fas fa-trash"></i> Elimina
                  </a>';
}


$template->setContent("pulsante", $pulsanti);



}
$tipo_lavorato= str_replace("_", " ", $tipo);
$tipo_lavorato= ucfirst($tipo_lavorato);
// Layout generico
$template->setContent("navbar", loadNavbarWithLoginLogout());
$template->setContent("footer", file_get_contents("include/tags/footer.php"));
$template->setContent("titolo_categoria", $tipo_lavorato);

$template->close();
