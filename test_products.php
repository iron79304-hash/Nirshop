<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Test 1: Config\n<br>";
require_once "includes/config.php";

echo "Test 2: DB\n<br>";
require_once "includes/db.php";

echo "Test 3: Functions\n<br>";
require_once "includes/functions.php";

echo "Test 4: Get Products\n<br>";
$products = getProducts();

echo "Got " . count($products) . " products\n<br>";

foreach($products as $p) {
    echo $p['id'] . " - " . $p['title'] . "<br>";
}
?>
