<?php

require_once("include/init.php");

$template = new Template("dtml/webarch/catalogo");



$template->setContent("navbar", loadNavbarWithLoginLogout());$template->setContent("catalogo_home", file_get_contents("include/tags/home/catalogo_home.php"));
$template->setContent("footer", file_get_contents("include/tags/footer.php"));
$template->close();
