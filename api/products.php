<?php
/** Products JSON API */
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');
header('Cache-Control: public, max-age=60');

$filters = [];
if (!empty($_GET['category']))  $filters['category'] = $_GET['category'];
if (!empty($_GET['featured']))  $filters['featured'] = true;
if (!empty($_GET['id']))        $filters['id'] = $_GET['id'];
if (!empty($_GET['stock']))     $filters['stock'] = $_GET['stock'];
if (!empty($_GET['q']))         $filters['q'] = $_GET['q'];

$products = get_products($filters);
echo json_encode(['ok' => true, 'products' => $products, 'count' => count($products)], JSON_UNESCAPED_UNICODE);
