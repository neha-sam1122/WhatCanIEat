<?php
session_start();

if (isset($_SESSION['admin'])) {
    session_destroy();
    header("Location: admin_login.php"); // Changed from .html to .php
    exit();
} else {
    session_destroy();
    header("Location: index.php"); // Changed from .html to .php
    exit();
}
?>