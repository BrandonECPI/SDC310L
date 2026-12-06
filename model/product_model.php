<?php
// Gets every product with its cart quantity
function get_products($db) {
    $query = "SELECT p.product_id, p.product_name, p.product_description, p.product_cost, c.quantity
              FROM products p
              JOIN cart c ON p.product_id = c.product_id
              ORDER BY p.product_id";
    return $db->query($query)->fetchAll(PDO::FETCH_ASSOC);
}

// Gets only products with a quantity of 1 or more
function get_cart_items($db) {
    $query = "SELECT p.product_id, p.product_name, p.product_cost, c.quantity
              FROM products p
              JOIN cart c ON p.product_id = c.product_id
              WHERE c.quantity >= 1
              ORDER BY p.product_id";
    return $db->query($query)->fetchAll(PDO::FETCH_ASSOC);
}

// Sets a product's quantity to 1
function add_to_cart($db, $productId) {
    $stmt = $db->prepare("UPDATE cart SET quantity = 1 WHERE product_id = ?");
    $stmt->execute([$productId]);
}

// Raises a product's quantity by 1
function increase_quantity($db, $productId) {
    $stmt = $db->prepare("UPDATE cart SET quantity = quantity + 1 WHERE product_id = ?");
    $stmt->execute([$productId]);
}

// Lowers a product's quantity by 1, but never below 0
function decrease_quantity($db, $productId) {
    $stmt = $db->prepare("UPDATE cart SET quantity = GREATEST(quantity - 1, 0) WHERE product_id = ?");
    $stmt->execute([$productId]);
}

// Sets a product's quantity back to 0
function remove_from_cart($db, $productId) {
    $stmt = $db->prepare("UPDATE cart SET quantity = 0 WHERE product_id = ?");
    $stmt->execute([$productId]);
}

// Clears every item from the cart
function clear_cart($db) {
    $db->exec("UPDATE cart SET quantity = 0");
}
?>