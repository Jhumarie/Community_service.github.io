<?php
    session_start();
    session_destroy();
    header("Location: admin_resident_login.php")
?>