<?php require __DIR__ . '/layout/header.php'; ?>
<h2>Thank You for Your Order!</h2>
<div class="flash success">
    <p><strong>Order number:</strong> <?= e($order['number']) ?></p>
    <p><strong>Placed on:</strong> <?= e($order['date']) ?></p>
    <p><strong>Items:</strong> <?= (int)$order['item_count'] ?></p>
    <p><strong>Order total:</strong> <?= money($order['total']) ?></p>
</div>
<a class="button" href="index.php?page=catalog">Back to Catalog</a>
<?php require __DIR__ . '/layout/footer.php'; ?>