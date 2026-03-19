<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller') {
    header('Location: ../login.php');
    exit();
}

if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    $seller_id = $_SESSION['user_id'];
    
    $query = "DELETE FROM products WHERE id = $product_id AND seller_id = $seller_id";
    mysqli_query($conn, $query);
}

header('Location: dashboard.php');
exit();
?>
