<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

$sql = "SELECT * FROM products ORDER BY product_id";
$result = $conn->query($sql);

$subtotal = 0;
$totalQuantity = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
</head>
<body>
    <h1>Shopping Cart</h1>

    <a href="index.php">Continue Shopping</a>

    <br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>Product ID</th>
            <th>Product Name</th>
            <th>Quantity</th>
            <th>Product Cost</th>
            <th>Product Total</th>
        </tr>

        <?php while ($product = $result->fetch_assoc()) {
            $id = $product["product_id"];
            $quantity = $_SESSION["cart"][$id] ?? 0;

            if ($quantity > 0) {
                $productTotal = $product["product_cost"] * $quantity;
                $subtotal += $productTotal;
                $totalQuantity += $quantity;
        ?>

            <tr>
                <td><?php echo $id; ?></td>
                <td>
                    <?php echo htmlspecialchars($product["product_name"]); ?>
                </td>
                <td><?php echo $quantity; ?></td>
                <td>
                    $<?php echo number_format($product["product_cost"], 2); ?>
                </td>
                <td>
                    $<?php echo number_format($productTotal, 2); ?>
                </td>
            </tr>

        <?php
            }
        }
        ?>
    </table>

    <?php
    $tax = round($subtotal * 0.05, 2);
    $shipping = round($subtotal * 0.10, 2);
    $orderTotal = $subtotal + $tax + $shipping;
    ?>

    <h2>Order Summary</h2>

    <p>Total Quantity: <?php echo $totalQuantity; ?></p>

    <p>Subtotal: $<?php echo number_format($subtotal, 2); ?></p>

    <p>Tax (5%): $<?php echo number_format($tax, 2); ?></p>

    <p>Shipping and Handling (10%): 
        $<?php echo number_format($shipping, 2); ?>
    </p>

    <p>
        <strong>
            Order Total: $<?php echo number_format($orderTotal, 2); ?>
        </strong>
    </p>

    <button disabled>Check Out</button>

</body>
</html>

<?php
$conn->close();
?>