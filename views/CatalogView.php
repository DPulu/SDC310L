<!DOCTYPE html>
<html>
<head>
    <title>Product Catalog</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Product Catalog</h1>

    <a href="cart.php">View Shopping Cart</a>

    <br><br>

    <table>
        <tr>
            <th>Product ID</th>
            <th>Product Name</th>
            <th>Description</th>
            <th>Product Cost</th>
            <th>Quantity in Cart</th>
            <th>Actions</th>
        </tr>

        <?php while ($product = $products->fetch_assoc()) {
            $id = $product["product_id"];
            $quantity = $cartModel->getQuantity($id);
        ?>

        <tr>
            <td><?php echo $id; ?></td>
            <td>
                <?php echo htmlspecialchars($product["product_name"]); ?>
            </td>
            <td>
                <?php echo htmlspecialchars($product["product_description"]); ?>
            </td>
            <td>
                $<?php echo number_format($product["product_cost"], 2); ?>
            </td>
            <td><?php echo $quantity; ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="product_id"
                           value="<?php echo $id; ?>">

                    <button name="action" value="add">Add</button>
                    <button name="action" value="remove">Remove</button>
                    <button name="action" value="increase">+</button>
                    <button name="action" value="decrease">-</button>
                </form>
            </td>
        </tr>

        <?php } ?>
    </table>
</body>
</html>