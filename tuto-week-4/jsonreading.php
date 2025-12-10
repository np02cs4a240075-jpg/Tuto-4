<?php
$jsonData = file_get_contents('product.json');


$products = json_decode($jsonData, true);

foreach ($products as $product) {
    echo "Product: " . $product['name'] . " - Price: " . $product['price'] . "<br>";
}
?>