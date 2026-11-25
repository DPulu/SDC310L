<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int) ($_POST["product_id"] ?? 0);
    $action = $_POST["action"] ?? "";

    $stmt = $conn->prepare(
        "SELECT product_id FROM products WHERE product_id = ?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        if (!isset($_SESSION["cart"][$id])) {
            $_SESSION["cart"][$id] = 0;
        }

        switch ($action) {
            case "add":
            case "increase":
                $_SESSION["cart"][$id]++;
                break;

            case "decrease":
                $_SESSION["cart"][$id] = max(
                    0, $_SESSION["cart"][$id] - 1
                );
                break;

            case "remove":
                unset($_SESSION["cart"][$id]);
                break;
        }
    }

    $stmt->close();

    header("Location: index.php");
    exit;
}

$sql = "SELECT * FROM products ORDER BY product_id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Catalog</title>
</head>
<body>
    <h1>Product Catalog</h1>

    <a href="cart.php">View Shopping Cart</a>

    <br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>Product ID</th>
            <th>Product Name</th>
            <th>Description</th>
            <th>Product Cost</th>
            <th>Quantity in Cart</th>
            <th>Actions</th>
        </tr>

        <?php while ($product = $result->fetch_assoc()) {
            $id = $product["product_id"];
            $quantity = $_SESSION["cart"][$id] ?? 0;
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

<?php
$conn->close();
?>