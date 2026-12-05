<?php
$servername = "sql309.infinityfree.com";
$username = "if0_39017904";
$password = "cabo1295";
$dbname = "if0_39017904_cyber_finance";

// Create connection — include database name directly
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "فشل الاتصال بقاعدة البيانات: " . $conn->connect_error]));
}

// Set charset to utf8mb4
$conn->set_charset("utf8mb4");

// Create transactions table if not exists
$table_sql = "CREATE TABLE IF NOT EXISTS `transactions` (
    `id` VARCHAR(50) PRIMARY KEY,
    `amount` DECIMAL(10,2) NOT NULL,
    `type` ENUM('income', 'expense') NOT NULL,
    `note` VARCHAR(255) NOT NULL,
    `date` DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (!$conn->query($table_sql)) {
    die(json_encode(["success" => false, "message" => "فشل إنشاء جدول المعاملات: " . $conn->error]));
}

// Create cafeteria_products table if not exists
$cafeteria_products_sql = "CREATE TABLE IF NOT EXISTS `cafeteria_products` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `price` DECIMAL(10,2) NOT NULL,
    `stock` INT(11) NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (!$conn->query($cafeteria_products_sql)) {
    die(json_encode(["success" => false, "message" => "فشل إنشاء جدول المنتجات: " . $conn->error]));
}

// Create cafeteria_sales table if not exists (no FOREIGN KEY for max compatibility)
$cafeteria_sales_sql = "CREATE TABLE IF NOT EXISTS `cafeteria_sales` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `product_id` INT(11) NOT NULL,
    `product_name` VARCHAR(100) NOT NULL,
    `quantity` INT(11) NOT NULL,
    `type` ENUM('sale','worker') NOT NULL,
    `worker_name` VARCHAR(100) DEFAULT NULL,
    `total_price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `date` DATETIME NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (!$conn->query($cafeteria_sales_sql)) {
    die(json_encode(["success" => false, "message" => "فشل إنشاء جدول المبيعات: " . $conn->error]));
}

// Ensure product_name column exists for older database imports
$check_col = $conn->query("SHOW COLUMNS FROM `cafeteria_sales` LIKE 'product_name'");
if ($check_col && $check_col->num_rows == 0) {
    $conn->query("ALTER TABLE `cafeteria_sales` ADD `product_name` VARCHAR(100) NOT NULL AFTER `product_id`");
}

// Create closed_months table if not exists
$closed_months_sql = "CREATE TABLE IF NOT EXISTS `closed_months` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `month_key` VARCHAR(7) NOT NULL COMMENT 'YYYY-MM format',
    `total_income` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `total_expenses` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `net_cash` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `notes` TEXT DEFAULT NULL,
    `closed_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `month_key` (`month_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (!$conn->query($closed_months_sql)) {
    die(json_encode(["success" => false, "message" => "فشل إنشاء جدول الأشهر المقفولة: " . $conn->error]));
}

?>
