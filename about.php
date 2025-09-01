<?php
require_once("include/init.php");


$template = new Template("dtml/webarch/about");

$template->setContent("navbar", loadNavbarWithLoginLogout());
$template->setContent("footer", file_get_contents("include/tags/footer.php"));
$template->close();