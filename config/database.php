<?php
declare(strict_types=1);

const DB_HOST = '127.0.0.1';
const DB_NAME = 'rahul_canteen';
const DB_USER = 'root';
const DB_PASS = '';

function db(): PDO
{
    static $pdo;
    if (!$pdo) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    }
    return $pdo;
}

function h(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function money(int|float $value): string { return 'Rp ' . number_format((float)$value, 0, ',', '.'); }
function redirect(string $path): never { header('Location: ' . $path); exit; }
function json_response(array $data, int $status = 200): never { http_response_code($status); header('Content-Type: application/json'); echo json_encode($data); exit; }

if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(24)); return $_SESSION['csrf']; }
function verify_csrf(): void { if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); exit('Sesi formulir kedaluwarsa. Silakan coba lagi.'); } }
function admin_required(): void { if (empty($_SESSION['admin_id']) || ($_SESSION['admin_role'] ?? '') !== 'admin') redirect('login.php?required=1'); }
function customer_required(): void { if (empty($_SESSION['customer_id'])) redirect('index.php?auth_required=1'); }
