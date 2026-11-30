<?php require __DIR__ . '/layout/header.php'; ?>
<h2>Product Catalog</h2>
<table>
    <thead>
        <tr>
            <th>ID</th><th>Product</th><th>Description</th><th class="num">Cost</th>
            <th class="num">In Cart</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($products as $p): $id = (int)$p['product_id']; ?>
        <tr>
            <td><?= $id ?></td>
            <td><?= e($p['product_name']) ?></td>
            <td><?= e($p['product_description']) ?></td>
            <td class="num"><?= money($p['product_cost']) ?></td>
            <td class="num">
                <form method="post" action="index.php?page=catalog" class="inline">
                    <input type="hidden" name="product_id" value="<?= $id ?>">
                    <input type="hidden" name="action" value="update">
                    <input type="number" name="quantity" min="0" max="99" value="<?= (int)$p['quantity'] ?>" aria-label="Quantity">
                    <button type="submit" class="small">Update</button>
                </form>
            </td>
            <td class="actions">
                <?php foreach (['add' => 'Add', 'decrease' => '−', 'increase' => '+', 'remove' => 'Remove'] as $action => $label): ?>
                    <form method="post" action="index.php?page=catalog" class="inline">
                        <input type="hidden" name="product_id" value="<?= $id ?>">
                        <input type="hidden" name="action" value="<?= $action ?>">
                        <button type="submit" class="small <?= $action ?>"
                            <?= ($action === 'decrease' || $action === 'remove') && (int)$p['quantity'] === 0 ? 'disabled' : '' ?>><?= $label ?></button>
                    </form>
                <?php endforeach; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<a class="button" href="index.php?page=cart">Go to Cart</a>
<?php require __DIR__ . '/layout/footer.php'; ?>