<?php
require_once("include/init.php");

$template = new Template("dtml/webarch/index");



$template->setContent("navbar", loadNavbarWithLoginLogout());
$template->setContent("carusel_home", file_get_contents("include/tags/home/carusel_home.php"));
$template->setContent("facts_home", file_get_contents("include/tags/home/facts_home.php"));
$template->setContent("chi_siamo_home", file_get_contents("include/tags/home/chi_siamo_home.php"));
$template->setContent("catalogo_home", file_get_contents("include/tags/home/catalogo_home.php"));
$template->setContent("footer", file_get_contents("include/tags/footer.php"));

$template->close();
