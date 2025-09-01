<?php
require_once("include/init.php");
require_once("models/form_dao.php");

riservatoAdmin('CRUD');

$result = getRichiesteForm($conn);

$template = new Template("dtml/webarch/form_crud");
$template->setTagStyle(SQUARE);

while ($row = $result->fetch_assoc()) {
    $email     = htmlspecialchars($row["email"], ENT_QUOTES, "UTF-8");
    $messaggio = htmlspecialchars($row["messaggio"], ENT_QUOTES, "UTF-8");

    $template->setContent("id", (int)$row["id"]);
    $template->setContent("email", $email);
    $template->setContent("messaggio", nl2br($messaggio));
    $template->setContent("data_invio", $row["data_invio"] ?: "-");

    // mailto con messaggio incluso
    $subject = rawurlencode("Risposta alla tua richiesta");
    $body    = rawurlencode("Salve,\n\nIn riferimento alla tua richiesta:\n'$messaggio'");
    $template->setContent("mailto_link", "mailto:$email?subject=$subject&body=$body");
}

$template->setContent("navbar", loadNavbarWithLoginLogout());
$template->setContent("footer", file_get_contents("include/tags/footer.php"));

$template->close();
