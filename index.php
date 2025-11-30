<?php
$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// API papkasiga to‘g‘ri yo‘naltirish
$file = __DIR__ . $request . ".php";

if (file_exists($file)) {
    require $file;
    exit;
}

echo "API ishlayapti!";


