<?php

if (isset($_SESSION['user'])) {
    echo '
    <a href="logout.php" class="btn btn-primary btn-sm ms-auto me-3">
        <i class="fas fa-sign-out-alt me-1"></i> Logout
    </a>';
} else {
    echo '
    <a href="login.php" class="btn btn-primary btn-sm ms-auto me-3">
        <i class="fas fa-sign-in-alt me-1"></i> Login
    </a>';
}
