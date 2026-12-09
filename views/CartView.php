<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Shopping Cart</h1>

    <a href="index.php">Continue Shopping</a>

    <br><br>

    <table>
        <tr>
            <th>Product ID</th>
            <th>Product Name</th>
            <th>Quantity</th>
            <th>Product Cost</th>
            <th>Product Total</th>
        </tr>

        <?php foreach ($cartProducts as $product) { ?>

        <tr>
            <td><?php echo $product["product_id"]; ?></td>
            <td>
                <?php echo htmlspecialchars($product["product_name"]); ?>
            </td>
            <td><?php echo $product["quantity"]; ?></td>
            <td>
                $<?php echo number_format($product["product_cost"], 2); ?>
            </td>
            <td>
                $<?php echo number_format($product["product_total"], 2); ?>
            </td>
        </tr>

        <?php } ?>
    </table>

    <h2>Order Summary</h2>

    <p>
        Total Quantity: <?php echo $totals["totalQuantity"]; ?>
    </p>

    <p>
        Subtotal: $<?php echo number_format($totals["subtotal"], 2); ?>
    </p>

    <p>
        Tax (5%): $<?php echo number_format($totals["tax"], 2); ?>
    </p>

    <p>
        Shipping and Handling (10%):
        $<?php echo number_format($totals["shipping"], 2); ?>
    </p>

    <p>
        <strong>
            Order Total:
            $<?php echo number_format($totals["orderTotal"], 2); ?>
        </strong>
    </p>

    <form method="POST">
        <button name="action" value="checkout"
            <?php if ($totals["totalQuantity"] === 0) echo "disabled"; ?>>
            Check Out
        </button>
    </form>
</body>
</html>