<?php
    require_once "../classes/Product.php";

    $id = $_GET['id'];
    $product = new Product;

    $product->deleteProduct($id);
    
?>