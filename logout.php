<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// log out function 
    session_destroy();
    header("location:index.php");


