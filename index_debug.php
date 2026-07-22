<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Starting Index\n<br>";

include "includes/header.php";
echo "Header loaded\n<br>";

$products = getProducts();
echo "Got " . count($products) . " products\n<br>";

echo "<h2>Featured Resumes</h2>";
foreach($products as $product) {
    echo "Product: " . htmlspecialchars($product['title']) . "<br>";
}

echo "About to include footer\n<br>";
include "includes/footer.php";
echo "Footer loaded\n<br>";
?>
