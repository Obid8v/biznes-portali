<?php
declare(strict_types=1);

function bazaUlanish(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = '127.0.0.1';
    $db   = 'obidov_portal';
    $user = 'root';
    $pass = ''; // XAMPP standart holatda bo'sh
    $dsn  = "mysql:host={$host};dbname={$db};charset=utf8mb4";

    try {
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        // Ichki xatoni faqat server logiga yozamiz (tashrifchiga ko'rsatmaymiz)
        error_log('MySQL ulanish xatosi: ' . $e->getMessage());

        http_response_code(500);
        exit('Tizimda vaqtincha texnik muammo yuz berdi. Iltimos, birozdan so‘ng qayta urinib ko‘ring.');
    }

    return $pdo;
}