<?php
// Controller: Shopping Cart page (shows items and totals, handles Check Out)
require_once __DIR__ . '/../models/Cart.php';

class CartController {
    public function index(): void {
        $pageTitle = 'Shopping Cart';
        $items     = Cart::getItems();
        $totals    = Cart::totals($items);
        $flash     = takeFlash();
        require __DIR__ . '/../views/cart.php';
    }

    public function checkout(): void {
        $items = Cart::getItems();
        if (count($items) === 0) {
            flash('error', 'Your cart is empty. Add a product before checking out.');
            redirect('cart');
        }

        $totals = Cart::totals($items);
        $order  = [
            'number'     => 'ORD-' . date('Ymd') . '-' . str_pad((string)random_int(1, 9999), 4, '0', STR_PAD_LEFT),
            'date'       => date('l, F j, Y \a\t g:i A'),
            'item_count' => array_sum(array_column($items, 'quantity')),
            'total'      => $totals['total'],
        ];
        Cart::clear();

        $pageTitle = 'Order Confirmation';
        require __DIR__ . '/../views/confirmation.php';
    }
}