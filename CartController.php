<?php
// Controller: Shopping Cart page
// TODO (Week 4): load cart items, calculate totals, handle Check Out.
class CartController {
    public function index(): void {
        $pageTitle = 'Shopping Cart';
        require __DIR__ . '/../views/cart.php';
    }
}