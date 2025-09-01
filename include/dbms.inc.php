<?php

	$conn = new mysqli("localhost", "root", "", "uni_falp");

	if ($conn->connect_error) {
    die("Connessione al database fallita: " . $conn->connect_error);		exit();
	}

?>