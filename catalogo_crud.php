<?php

require_once("include/init.php");

riservatoAdmin('CRUD');

$template = new Template("dtml/webarch/catalogo_crud");

$template->setContent("navbar", loadNavbarWithLoginLogout());
$template->setContent("footer", file_get_contents("include/tags/footer.php"));
$template->close();



?>

