<?php
require_once __DIR__ . '/config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');
verify_csrf();
$action = $_POST['action'] ?? 'login';
$redirectPath = ($_POST['redirect'] ?? 'index.php') === 'checkout.php' ? 'checkout.php' : 'index.php';
$email = strtolower(trim($_POST['email'] ?? ''));
try {
    db()->exec("CREATE TABLE IF NOT EXISTS customer_accounts (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,class_name VARCHAR(80) NOT NULL,email VARCHAR(160) NOT NULL UNIQUE,password_hash VARCHAR(255) NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,INDEX idx_customer_email(email)) ENGINE=InnoDB");
    if ($action === 'register') {
        $name = trim($_POST['name'] ?? ''); $className = trim($_POST['class_name'] ?? ''); $password = $_POST['password'] ?? '';
        if ($name === '' || $className === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) redirect('index.php?auth_error=invalid');
        $check = db()->prepare('SELECT id FROM customer_accounts WHERE email=?'); $check->execute([$email]);
        if ($check->fetchColumn()) redirect('index.php?auth_error=exists');
        $query = db()->prepare('INSERT INTO customer_accounts(name,class_name,email,password_hash) VALUES(?,?,?,?)');
        $query->execute([$name, $className, $email, password_hash($password, PASSWORD_DEFAULT)]);
        session_regenerate_id(true); $_SESSION['customer_id'] = (int)db()->lastInsertId(); $_SESSION['customer_name'] = $name; $_SESSION['customer_class'] = $className;
    } else {
        $query = db()->prepare('SELECT * FROM customer_accounts WHERE email=?'); $query->execute([$email]); $customer = $query->fetch();
        if (!$customer || !password_verify($_POST['password'] ?? '', $customer['password_hash'])) redirect('index.php?auth_error=login');
        session_regenerate_id(true); $_SESSION['customer_id'] = (int)$customer['id']; $_SESSION['customer_name'] = $customer['name']; $_SESSION['customer_class'] = $customer['class_name'];
    }
    redirect($redirectPath);
} catch (Throwable $exception) { redirect('index.php?auth_error=system'); }
