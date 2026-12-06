<?php include 'view/header.php'; ?>

<h2>Product Catalog</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Description</th>
        <th>Cost</th>
        <th>In Cart</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($products as $product): ?>
    <tr>
        <td><?php echo $product['product_id']; ?></td>
        <td><?php echo htmlspecialchars($product['product_name']); ?></td>
        <td><?php echo htmlspecialchars($product['product_description']); ?></td>
        <td>$<?php echo number_format($product['product_cost'], 2); ?></td>
        <td><?php echo $product['quantity']; ?></td>
        <td>
            <form method="post" action="index.php" class="inline-form">
                <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                <?php if ($product['quantity'] == 0): ?>
                    <button type="submit" name="action" value="add">Add to Cart</button>
                <?php else: ?>
                    <button type="submit" name="action" value="decrease">-</button>
                    <button type="submit" name="action" value="increase">+</button>
                    <button type="submit" name="action" value="remove">Remove</button>
                <?php endif; ?>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<a class="button" href="index.php?action=view_cart">View Cart</a>

<?php include 'view/footer.php'; ?>