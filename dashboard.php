<?php

require_once("include/init.php");

riservatoAdmin('Dashboard');

$template = new Template("dtml/webarch/dashboard");

$template->setContent("navbar", loadNavbarWithLoginLogout());
$template->setContent("footer", file_get_contents("include/tags/footer.php"));
$template->close();



?>

