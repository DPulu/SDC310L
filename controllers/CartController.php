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
        $products = $this->productModel->getAllProducts();

        $cartProducts = $this->cartModel->getCartProducts($products);

        $totals = $this->cartModel->calculateTotals($cartProducts);

        require __DIR__ . "/../views/CartView.php";
    }
}