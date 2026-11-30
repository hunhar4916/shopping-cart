<?php
// Model: Product (READ operations on the products table)
class Product {
    // Returns every product with the quantity currently in the cart (0 if none).
    public static function getAll(): array {
        $sql = 'SELECT p.product_id, p.product_name, p.product_description, p.product_cost,
                       COALESCE(c.quantity, 0) AS quantity
                FROM products p
                LEFT JOIN cart_items c ON c.product_id = p.product_id
                ORDER BY p.product_id';
        return getConnection()->query($sql)->fetchAll();
    }

    // Returns one product, or null if the ID doesn't exist.
    public static function getById(int $productId): ?array {
        $stmt = getConnection()->prepare('SELECT * FROM products WHERE product_id = ?');
        $stmt->execute([$productId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}