<?php
session_start();
include 'db.php';

if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Cart mein add karein
    if(!isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = 1;
    } else {
        $_SESSION['cart'][$id] += 1;
    }
    
    header("Location: cart.php");
    exit();
}
?>