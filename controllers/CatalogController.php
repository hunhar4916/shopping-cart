<?php
// Controller: Catalog page (shows products, handles Add / Remove / + / - / Update)
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Cart.php';

class CatalogController {
    const ACTIONS = ['add', 'remove', 'increase', 'decrease', 'update'];

    public function index(): void {
        $pageTitle = 'Product Catalog';
        $products  = Product::getAll();
        $flash     = takeFlash();
        require __DIR__ . '/../views/catalog.php';
    }

    // Handles a submitted catalog form, then redirects back (Post/Redirect/Get).
    public function handle(): void {
        $action    = trim($_POST['action'] ?? '');
        $productId = postInt('product_id', 1);

        // Validate the action and the product before touching the database.
        if (!in_array($action, self::ACTIONS, true)) {
            flash('error', 'That action is not allowed.');
            redirect('catalog');
        }
        if ($productId === null || ($product = Product::getById($productId)) === null) {
            flash('error', 'Please choose a valid product.');
            redirect('catalog');
        }

        $name = $product['product_name'];

        switch ($action) {
            case 'add':
            case 'increase':
                Cart::add($productId);
                flash('success', "Added one $name to your cart.");
                break;

            case 'decrease':
                if (Cart::getQuantity($productId) === 0) {
                    flash('error', "$name is already at 0. Quantity can't go below 0.");
                } else {
                    Cart::decrease($productId);
                    flash('success', "Took one $name out of your cart.");
                }
                break;

            case 'remove':
                Cart::remove($productId);
                flash('success', "Removed $name from your cart.");
                break;

            case 'update':
                $qty = postInt('quantity', 0);
                if ($qty === null || $qty > 99) {
                    flash('error', 'Quantity must be a whole number from 0 to 99.');
                } else {
                    Cart::setQuantity($productId, $qty);
                    flash('success', "Set $name quantity to $qty.");
                }
                break;
        }
        redirect('catalog');
    }
}