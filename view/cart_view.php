<?php include 'view/header.php'; ?>

<h2>Shopping Cart</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Quantity</th>
        <th>Cost</th>
        <th>Total</th>
    </tr>
    <?php if (empty($items)): ?>
    <tr>
        <td colspan="5">Your cart is empty.</td>
    </tr>
    <?php else: ?>
        <?php foreach ($items as $item): ?>
        <tr>
            <td><?php echo $item['product_id']; ?></td>
            <td><?php echo htmlspecialchars($item['product_name']); ?></td>
            <td><?php echo $item['quantity']; ?></td>
            <td>$<?php echo number_format($item['product_cost'], 2); ?></td>
            <td>$<?php echo number_format($item['product_cost'] * $item['quantity'], 2); ?></td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>

<div class="totals">
    <p>Subtotal: $<?php echo number_format($subtotal, 2); ?></p>
    <p>Tax (5%): $<?php echo number_format($tax, 2); ?></p>
    <p>Shipping &amp; Handling (10%): $<?php echo number_format($shipping, 2); ?></p>
    <p><strong>Order Total: $<?php echo number_format($orderTotal, 2); ?></strong></p>
</div>

<a class="button" href="index.php">Continue Shopping</a>

<form method="post" action="index.php" class="inline-form" style="display:inline;">
    <button type="submit" name="action" value="checkout">Check Out</button>
</form>

<?php include 'view/footer.php'; ?>