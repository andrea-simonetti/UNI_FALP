<?php
if (isset($_SESSION['user'])) {
    // Utente loggato: mostra textbox con messaggio 
    echo '<small class="text-muted ms-2">Ciao ' . htmlspecialchars($_SESSION['user']['name']) . '!</small>';
} else {
    // Utente non loggato:  messaggio diverso
    echo '<small class="text-muted ms-2"> Accedi per avere delle funzionalità riservate</small>'; ;
}
