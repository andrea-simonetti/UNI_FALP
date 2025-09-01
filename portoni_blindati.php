<?php
require_once("include/init.php");
require_once("models/prodotti_dao.php");


$result = getPortoniBlindati($conn);

// Template unico
$template = new Template("dtml/webarch/portoni_blindati");
$template->setTagStyle(SQUARE);

// Riempimento
while ($row = $result->fetch_assoc()) {
    $template->setContent("nome", $row["nome"]);
    $template->setContent("descrizione", $row["descrizione"]);
    $template->setContent("prezzo", $row["prezzo"]);
    $template->setContent("livello_sicurezza", $row["livello_sicurezza"]);
    $template->setContent("colore", $row["colore"]);
    $template->setContent("foto", $row["foto"]);

   $pulsanti = '';

// Pulsante WhatsApp se sei cliente
if (haServizio('Contatta per info')) {
    $pulsanti .= generaPulsanteWhatsApp($row["nome"]) . ' ';
}

// Pulsante admin
if (haServizio('CRUD')) {
    $idProdotto = intval($row['id']);

    $pulsanti .= '<a href="action/catalogo_elimina_action.php?id=' . $idProdotto . '&tabella=portoni_blindati"  
                    class="btn btn-danger"
                    onclick="return confirm(\'Sei sicuro di voler eliminare questo prodotto?\')">
                    <i class="fas fa-trash"></i> Elimina
                  </a>';
}


$template->setContent("pulsante", $pulsanti);



}

// Layout generico
$template->setContent("navbar", loadNavbarWithLoginLogout());
$template->setContent("footer", file_get_contents("include/tags/footer.php"));


$template->close();
