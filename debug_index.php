<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Step 1: Starting\n";

try {
    include "includes/header.php";
    echo "Step 2: Header included\n";
    
    $products = getProducts();
    echo "Step 3: Products loaded\n";
    echo "Found " . count($products) . " products\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
