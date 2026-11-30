<?php
require_once __DIR__ . '/config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');
verify_csrf();
if (!empty($_SESSION['customer_id'])) {
    try {
        db()->exec("CREATE TABLE IF NOT EXISTS customer_cart_snapshots (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,customer_id BIGINT UNSIGNED NOT NULL,cart_json JSON NOT NULL,saved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX idx_cart_customer_saved(customer_id,saved_at),CONSTRAINT fk_cart_snapshot_customer FOREIGN KEY(customer_id) REFERENCES customer_accounts(id) ON DELETE CASCADE) ENGINE=InnoDB");
        $cart = json_decode($_POST['cart_json'] ?? '[]', true);
        if (!is_array($cart)) $cart = [];
        $cart = array_values(array_filter($cart, static fn($item) => is_array($item) && isset($item['id'], $item['name'], $item['price'], $item['quantity'])));
        db()->prepare('INSERT INTO customer_cart_snapshots(customer_id,cart_json) VALUES(?,?)')->execute([(int)$_SESSION['customer_id'], json_encode($cart, JSON_UNESCAPED_UNICODE)]);
    } catch (Throwable $exception) {
        // Logout still completes if optional snapshot storage is unavailable.
    }
}
unset($_SESSION['customer_id'], $_SESSION['customer_name'], $_SESSION['customer_class']);
redirect('index.php');
