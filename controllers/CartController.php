<?php

class CartController
{
    private $productModel;
    private $cartModel;

    public function __construct($productModel, $cartModel)
    {
        $this->productModel = $productModel;
        $this->cartModel = $cartModel;
    }

    public function index()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $action = $_POST["action"] ?? "";

            if ($action === "checkout") {
                $this->cartModel->clearCart();

                header("Location: index.php");
                exit;
            }
        }

        $products = $this->productModel->getAllProducts();

        $cartProducts = $this->cartModel->getCartProducts($products);

        $totals = $this->cartModel->calculateTotals($cartProducts);

        require __DIR__ . "/../views/CartView.php";
    }
}