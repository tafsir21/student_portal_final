<?php
    // logout.php - Simple version
    session_start();
    session_destroy();
    header("Location: signin.php");
    exit();
?>