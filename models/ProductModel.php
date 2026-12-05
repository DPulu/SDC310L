<?php

class ProductModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getAllProducts()
    {
        $sql = "SELECT * FROM products ORDER BY product_id";
        return $this->conn->query($sql);
    }

    public function productExists($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT product_id FROM products WHERE product_id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->store_result();

        $exists = $stmt->num_rows > 0;

        $stmt->close();

        return $exists;
    }
}