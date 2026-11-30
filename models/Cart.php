<?php
// Model: Cart (CREATE, READ, UPDATE, DELETE on the cart_items table)
class Cart {
    const TAX_RATE      = 0.05;  // 5% sales tax
    const SHIPPING_RATE = 0.10;  // 10% shipping & handling

    // READ: items in the cart with their line totals.
    public static function getItems(): array {
        $sql = 'SELECT p.product_id, p.product_name, p.product_cost, c.quantity,
                       (p.product_cost * c.quantity) AS product_total
                FROM cart_items c
                JOIN products p ON p.product_id = c.product_id
                WHERE c.quantity > 0
                ORDER BY p.product_id';
        return getConnection()->query($sql)->fetchAll();
    }

    // READ: current quantity of one product (0 if it isn't in the cart).
    public static function getQuantity(int $productId): int {
        $stmt = getConnection()->prepare('SELECT quantity FROM cart_items WHERE product_id = ?');
        $stmt->execute([$productId]);
        $qty = $stmt->fetchColumn();
        return $qty === false ? 0 : (int)$qty;
    }

    // CREATE or UPDATE: set a product's quantity (never below 0).
    public static function setQuantity(int $productId, int $quantity): void {
        $quantity = max(0, $quantity);
        $db = getConnection();
        $check = $db->prepare('SELECT COUNT(*) FROM cart_items WHERE product_id = ?');
        $check->execute([$productId]);

        if ((int)$check->fetchColumn() > 0) {
            $stmt = $db->prepare('UPDATE cart_items SET quantity = ? WHERE product_id = ?');
            $stmt->execute([$quantity, $productId]);
        } else {
            $stmt = $db->prepare('INSERT INTO cart_items (product_id, quantity) VALUES (?, ?)');
            $stmt->execute([$productId, $quantity]);
        }
    }

    public static function add(int $productId): void {
        self::setQuantity($productId, self::getQuantity($productId) + 1);
    }

    public static function decrease(int $productId): void {
        self::setQuantity($productId, self::getQuantity($productId) - 1);
    }

    // DELETE: take one product out of the cart.
    public static function remove(int $productId): void {
        $stmt = getConnection()->prepare('DELETE FROM cart_items WHERE product_id = ?');
        $stmt->execute([$productId]);
    }

    // DELETE: empty the whole cart (used by Check Out).
    public static function clear(): void {
        getConnection()->exec('DELETE FROM cart_items');
    }

    // Builds the totals as an associative array, rounded to cents.
    public static function totals(array $items): array {
        $subtotal = 0.0;
        foreach ($items as $item) {
            $subtotal += (float)$item['product_total'];
        }
        $tax      = round($subtotal * self::TAX_RATE, 2);
        $shipping = round($subtotal * self::SHIPPING_RATE, 2);
        return [
            'subtotal' => round($subtotal, 2),
            'tax'      => $tax,
            'shipping' => $shipping,
            'total'    => round($subtotal + $tax + $shipping, 2),
        ];
    }
}