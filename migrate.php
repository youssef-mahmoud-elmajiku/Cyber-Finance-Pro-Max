<?php
require_once 'db_connect.php';

$queries = [
    "CREATE TABLE IF NOT EXISTS `cafeteria_products` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `name` varchar(100) NOT NULL,
      `price` decimal(10,2) NOT NULL,
      `stock` int(11) NOT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",

    "CREATE TABLE IF NOT EXISTS `cafeteria_sales` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `product_id` int(11) NOT NULL,
      `product_name` varchar(100) NOT NULL,
      `quantity` int(11) NOT NULL,
      `type` enum('sale','worker') NOT NULL,
      `worker_name` varchar(100) DEFAULT NULL,
      `total_price` decimal(10,2) NOT NULL,
      `date` datetime NOT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",

    "CREATE TABLE IF NOT EXISTS `closed_months` (
      `id` INT(11) NOT NULL AUTO_INCREMENT,
      `month_key` VARCHAR(7) NOT NULL COMMENT 'YYYY-MM format',
      `total_income` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
      `total_expenses` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
      `net_cash` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
      `notes` TEXT DEFAULT NULL,
      `closed_at` DATETIME NOT NULL,
      PRIMARY KEY (`id`),
      UNIQUE KEY `month_key` (`month_key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;"
];

foreach ($queries as $query) {
    if ($conn->query($query)) {
        echo "Query executed successfully.<br>";
    } else {
        echo "Error executing query: " . $conn->error . "<br>";
    }
}
echo "Migration complete.";
?>
