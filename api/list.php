<?php
header('Content-Type: application/json');

try {

    $products = [
        [
            "id" => 1,
            "name" => "Samsung Galaxy A14 5G",
            "brand" => "Samsung",
            "price" => 20990
        ],
        [
            "id" => 2,
            "name" => "Oppo K14x 5G",
            "brand" => "Oppo",
            "price" => 16999
        ],
        [
            "id" => 3,
            "name" => "Vivo V23 5G",
            "brand" => "Vivo",
            "price" => 34990
        ],
        [
            "id" => 4,
            "name" => "Realme P4x 5G",
            "brand" => "Realme",
            "price" => 19499
        ],
        [
            "id" => 5,
            "name" => "Redmi Note 14 SE 5G",
            "brand" => "Redmi",
            "price" => 21990
        ],
        [
            "id" => 6,
            "name" => "Apple iPhone 17",
            "brand" => "Apple",
            "price" => 77900
        ]
    ];

    echo json_encode([
        "status" => true,
        "total_products" => count($products),
        "products" => $products
    ], JSON_PRETTY_PRINT);

} catch (Exception $e) {

    echo json_encode([
        "status" => false,
        "message" => $e->getMessage()
    ]);
}
?>