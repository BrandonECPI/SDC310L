<?php
require 'model/database.php';
require 'model/product_model.php';
require 'controller/product_controller.php';

// Get the action from a form (POST) or a link (GET)
$action = $_POST['action'] ?? $_GET['action'] ?? 'show_catalog';
$productId = (int) ($_POST['product_id'] ?? 0);

switch ($action) {
    case 'add':
    case 'increase':
    case 'decrease':
    case 'remove':
        handle_cart_action($db, $action, $productId);
        break;
    case 'checkout':
        checkout($db);
        break;
    case 'view_cart':
        show_cart($db);
        break;
    default:
        show_catalog($db);
        break;
}
?>