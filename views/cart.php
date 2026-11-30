<?php require __DIR__ . '/layout/header.php'; ?>
<h2>Shopping Cart</h2>
<?php if (count($items) === 0): ?>
    <p class="empty">Your cart is empty.</p>
<?php else: ?>
<table>
    <thead>
        <tr><th>Product</th><th class="num">Quantity</th><th class="num">Cost</th><th class="num">Product Total</th></tr>
    </thead>
    <tbody>
    <?php foreach ($items as $item): ?>
        <tr>
            <td><?= e($item['product_name']) ?></td>
            <td class="num"><?= (int)$item['quantity'] ?></td>
            <td class="num"><?= money($item['product_cost']) ?></td>
            <td class="num"><?= money($item['product_total']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr><td colspan="3">Subtotal</td><td class="num"><?= money($totals['subtotal']) ?></td></tr>
        <tr><td colspan="3">Sales Tax (5%)</td><td class="num"><?= money($totals['tax']) ?></td></tr>
        <tr><td colspan="3">Shipping &amp; Handling (10%)</td><td class="num"><?= money($totals['shipping']) ?></td></tr>
        <tr class="grand"><td colspan="3">Order Total</td><td class="num"><?= money($totals['total']) ?></td></tr>
    </tfoot>
</table>
<?php endif; ?>
<a class="button" href="index.php?page=catalog">Continue Shopping</a>
<form method="post" action="index.php?page=checkout" class="inline">
    <button type="submit" class="button" <?= count($items) === 0 ? 'disabled' : '' ?>>Check Out</button>
</form>
<?php require __DIR__ . '/layout/footer.php'; ?>