<?php
    session_start();
    session_destroy();
    
    unset($_SESSION["auth"]);
        
    header("Refresh:2; URL=login.php");
?>