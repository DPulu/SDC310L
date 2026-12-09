<?php

class CartModel
{
    public function __construct()
    {
        if (!isset($_SESSION["cart"])) {
            $_SESSION["cart"] = [];
        }
    }

    public function addProduct($id)
    {
        $_SESSION["cart"][$id] = $this->getQuantity($id) + 1;
    }

    public function removeProduct($id)
    {
        unset($_SESSION["cart"][$id]);
    }

    public function increaseQuantity($id)
    {
        $this->addProduct($id);
    }

    public function decreaseQuantity($id)
    {
        $_SESSION["cart"][$id] = max(
            0, $this->getQuantity($id) - 1
        );
    }

    public function getQuantity($id)
    {
        return $_SESSION["cart"][$id] ?? 0;
    }

    public function clearCart()
    {
        $_SESSION["cart"] = [];
    }

    public function getCartProducts($products)
    {
        $cartProducts = [];

        while ($product = $products->fetch_assoc()) {
            $quantity = $this->getQuantity($product["product_id"]);

            if ($quantity > 0) {
                $product["quantity"] = $quantity;
                $product["product_total"] =
                    $product["product_cost"] * $quantity;

                $cartProducts[] = $product;
            }
        }

        return $cartProducts;
    }

    public function calculateTotals($cartProducts)
    {
        $subtotal = 0;
        $totalQuantity = 0;

        foreach ($cartProducts as $product) {
            $subtotal += $product["product_total"];
            $totalQuantity += $product["quantity"];
        }

        $tax = round($subtotal * 0.05, 2);
        $shipping = round($subtotal * 0.10, 2);
        $orderTotal = $subtotal + $tax + $shipping;

        return [
            "totalQuantity" => $totalQuantity,
            "subtotal" => $subtotal,
            "tax" => $tax,
            "shipping" => $shipping,
            "orderTotal" => $orderTotal
        ];
    }
}