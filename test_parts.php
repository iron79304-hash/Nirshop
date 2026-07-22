<?php
echo "Test 1: Starting\n<br>";

// Test config
require_once "includes/config.php";
echo "Test 2: Config loaded\n<br>";

// Test db connection
require_once "includes/db.php";
echo "Test 3: DB connected\n<br>";

// Test functions
require_once "includes/functions.php";
echo "Test 4: Functions loaded\n<br>";

// Test getProducts
$products = getProducts();
echo "Test 5: Got " . count($products) . " products\n<br>";
?>
