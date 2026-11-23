<?php
// Controller: Catalog page
// TODO (Week 4): load products and cart quantities, handle add/remove/adjust actions.
class CatalogController {
    public function index(): void {
        $pageTitle = 'Product Catalog';
        require __DIR__ . '/../views/catalog.php';
    }
}