<?php require '../header.php'; ?>
<?php require 'menu.php'; ?>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'cart.php';
?>
<?php require '../footer.php'; ?>
