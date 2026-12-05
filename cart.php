<?php

session_start();

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/models/ProductModel.php";
require_once __DIR__ . "/models/CartModel.php";
require_once __DIR__ . "/controllers/CartController.php";

$productModel = new ProductModel($conn);
$cartModel = new CartModel();

$controller = new CartController($productModel, $cartModel);
$controller->index();

$conn->close();