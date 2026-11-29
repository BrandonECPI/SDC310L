<?php
require 'db_connect.php';

// Handle checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'checkout') {
    $db->exec("UPDATE cart SET quantity = 0");
    header('Location: index.php');
    exit;
}

// Load items with a quantity of 1 or more
$query = "SELECT p.product_id, p.product_name, p.product_cost, c.quantity
          FROM products p
          JOIN cart c ON p.product_id = c.product_id
          WHERE c.quantity >= 1
          ORDER BY p.product_id";
$items = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);

// Calculate totals
$subtotal = 0;
foreach ($items as $item) {
    $subtotal += $item['product_cost'] * $item['quantity'];
}
$tax = $subtotal * 0.05;
$shipping = $subtotal * 0.10;
$orderTotal = $subtotal + $tax + $shipping;

include 'header.php';
?>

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

<form method="post" class="inline-form" style="display:inline;">
    <button type="submit" name="action" value="checkout">Check Out</button>
</form>

<?php include 'footer.php'; ?>