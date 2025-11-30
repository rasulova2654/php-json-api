<?php
header("Content-Type: application/json");

// JSON fayl manzili
$dataFile = __DIR__ . "/../../data/products.json";

// Fayl mavjudligini tekshirish
if (!file_exists($dataFile)) {
    echo json_encode(["error" => "products.json topilmadi"]);
    exit;
}

// JSONni o'qiymiz
$json = file_get_contents($dataFile);
$products = json_decode($json, true);

// Agar JSON noto‘g‘ri bo‘lsa
if ($products === null) {
    echo json_encode(["error" => "JSON noto‘g‘ri"]);
    exit;
}

// GET parametrlar
$min = isset($_GET['min']) ? (int) $_GET['min'] : 0;
$max = isset($_GET['max']) ? (int) $_GET['max'] : PHP_INT_MAX;

// Filtrlash
$result = array_filter($products, function($p) use ($min, $max) {
    return $p["price"] >= $min && $p["price"] <= $max;
});

// Natijani chiqarish
echo json_encode(array_values($result));
