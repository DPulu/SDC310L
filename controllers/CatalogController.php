<?php

class CatalogController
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
            $id = (int) ($_POST["product_id"] ?? 0);
            $action = $_POST["action"] ?? "";

            if ($this->productModel->productExists($id)) {
                switch ($action) {
                    case "add":
                        $this->cartModel->addProduct($id);
                        break;

                    case "remove":
                        $this->cartModel->removeProduct($id);
                        break;

                    case "increase":
                        $this->cartModel->increaseQuantity($id);
                        break;

                    case "decrease":
                        $this->cartModel->decreaseQuantity($id);
                        break;
                }
            }

            header("Location: index.php");
            exit;
        }

        $products = $this->productModel->getAllProducts();
        $cartModel = $this->cartModel;

        require __DIR__ . "/../views/CatalogView.php";
    }
}