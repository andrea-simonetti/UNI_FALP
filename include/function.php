<?php

function loadNavbarWithLoginLogout() {
    $navbar = file_get_contents("include/tags/navbar.php");
    ob_start();
    include("include/tags/login_logout.php");
    $login_logout_html = ob_get_clean();

    ob_start();
    include("include/tags/textbox.php");
    $textbox_html = ob_get_clean();

    $dashboard_button = "";
    if (isset($_SESSION["servizi"]) && in_array("Dashboard", $_SESSION["servizi"])) {
        $dashboard_button = '<a href="dashboard.php" class="nav-item nav-link">Dashboard</a>';
    }

    $navbar = str_replace("<[pulsante_dashboard]>", $dashboard_button, $navbar);
    $navbar = str_replace("<[login_logout]>", $login_logout_html, $navbar);
    $navbar = str_replace("<[textbox]>", $textbox_html, $navbar);

    return $navbar;
}

function generaPulsanteWhatsApp($nome_prodotto) {
    if (!isset($_SESSION["servizi"]) || !in_array("Contatta per info", $_SESSION["servizi"])) {
        return '';
    }

    $utente_nome = $_SESSION["user"]["name"] ?? '';
    $utente_email = $_SESSION["user"]["email"] ?? '';

    $messaggio = "Ciao, sono $utente_nome ($utente_email)\nVorrei informazioni su \"$nome_prodotto\".\nGrazie!";
    $whatsapp_link = "https://wa.me/393313768030?text=" . urlencode($messaggio);

    return '<a href="' . $whatsapp_link . '" target="_blank" class="btn btn-success w-100">
                <i class="fab fa-whatsapp me-2"></i>Contatta su WhatsApp</a>';
}

function riservatoAdmin($servizio) {
    if (!isset($_SESSION['servizi']) || !in_array($servizio, $_SESSION['servizi'])) {
        echo "<script>
            alert('Accesso riservato agli amministratori.');
            window.location.href = '../index.php';
        </script>";
        exit;
    }
}

function popupEindirizza($messaggio, $url) {
    echo "<script>
        alert(" . json_encode($messaggio) . ");
        window.location.href = " . json_encode($url) . ";
    </script>";
    exit;
}

function popupEback($messaggio) {
    echo "<script>
        alert(" . json_encode($messaggio) . ");
        window.history.back();
    </script>";
    exit;
}

function haServizio($servizio) {
    // se non è settato o non è un array niente servizi
    if (empty($_SESSION['servizi']) || !is_array($_SESSION['servizi'])) {
        return false;
    }
    // controllo presenza del servizio
    return in_array($servizio, $_SESSION['servizi'], true);
}
