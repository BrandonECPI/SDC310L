<?php
// Shows the catalog page
function show_catalog($db) {
    $products = get_products($db);
    include 'view/catalog_view.php';
}

// Shows the cart page with totals
function show_cart($db) {
    $items = get_cart_items($db);

    $subtotal = 0;
    foreach ($items as $item) {
        $subtotal += $item['product_cost'] * $item['quantity'];
    }
    $tax = $subtotal * 0.05;
    $shipping = $subtotal * 0.10;
    $orderTotal = $subtotal + $tax + $shipping;

    include 'view/cart_view.php';
}

// Handles a cart button, then goes back to the catalog
function handle_cart_action($db, $action, $productId) {
    if ($action === 'add') {
        add_to_cart($db, $productId);
    } elseif ($action === 'increase') {
        increase_quantity($db, $productId);
    } elseif ($action === 'decrease') {
        decrease_quantity($db, $productId);
    } elseif ($action === 'remove') {
        remove_from_cart($db, $productId);
    }

    header('Location: index.php');
    exit;
}

// Clears the cart, then goes back to the catalog
function checkout($db) {
    clear_cart($db);
    header('Location: index.php');
    exit;
}
?>