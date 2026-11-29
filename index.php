<?php
require 'db_connect.php';

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = (int) $_POST['product_id'];
    $action = $_POST['action'];

    if ($action === 'add') {
        $sql = "UPDATE cart SET quantity = 1 WHERE product_id = ?";
    } elseif ($action === 'increase') {
        $sql = "UPDATE cart SET quantity = quantity + 1 WHERE product_id = ?";
    } elseif ($action === 'decrease') {
        $sql = "UPDATE cart SET quantity = GREATEST(quantity - 1, 0) WHERE product_id = ?";
    } elseif ($action === 'remove') {
        $sql = "UPDATE cart SET quantity = 0 WHERE product_id = ?";
    }

    if (isset($sql)) {
        $stmt = $db->prepare($sql);
        $stmt->execute([$productId]);
    }

    header('Location: index.php');
    exit;
}

// Load products with cart quantities
$query = "SELECT p.product_id, p.product_name, p.product_description, p.product_cost, c.quantity
          FROM products p
          JOIN cart c ON p.product_id = c.product_id
          ORDER BY p.product_id";
$products = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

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
            <form method="post" class="inline-form">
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

<a class="button" href="cart.php">View Cart</a>

<?php include 'footer.php'; ?>