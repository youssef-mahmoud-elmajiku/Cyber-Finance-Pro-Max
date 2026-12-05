<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db_connect.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'get':
        $result = $conn->query("SELECT * FROM `transactions` ORDER BY `date` DESC");
        if (!$result) {
            echo json_encode(["success" => false, "message" => "خطأ في قراءة البيانات: " . $conn->error]);
            exit;
        }
        $txs = [];
        while ($row = $result->fetch_assoc()) {
            $row['amount'] = (float)$row['amount'];
            // Convert to HTML datetime-local compatible format 'YYYY-MM-DDTHH:MM'
            $row['date'] = date('Y-m-d\TH:i', strtotime($row['date']));
            $txs[] = $row;
        }
        echo json_encode($txs);
        break;

    case 'add':
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) {
            $data = $_POST;
        }

        $id = isset($data['id']) ? trim($data['id']) : '';
        $amount = isset($data['amount']) ? (float)$data['amount'] : 0;
        $type = isset($data['type']) ? trim($data['type']) : '';
        $note = isset($data['note']) ? trim($data['note']) : '';
        $date = isset($data['date']) ? trim($data['date']) : '';

        if (empty($id) || $amount <= 0 || !in_array($type, ['income', 'expense']) || empty($date)) {
            echo json_encode(['success' => false, 'message' => 'بيانات المعاملة غير مكتملة أو غير صالحة.']);
            exit;
        }

        // Convert HTML datetime-local format to MySQL format (YYYY-MM-DD HH:MM:SS)
        $mysql_date = date('Y-m-d H:i:s', strtotime($date));

        $stmt = $conn->prepare("INSERT INTO `transactions` (id, amount, type, note, date) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE amount=?, type=?, note=?, date=?");
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'خطأ في إعداد الاستعلام: ' . $conn->error]);
            exit;
        }
        $stmt->bind_param("sdsssdsss", $id, $amount, $type, $note, $mysql_date, $amount, $type, $note, $mysql_date);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'خطأ في تنفيذ الاستعلام: ' . $stmt->error]);
        }
        $stmt->close();
        break;

    case 'delete':
        $id = isset($_GET['id']) ? trim($_GET['id']) : '';
        if (empty($id)) {
            echo json_encode(['success' => false, 'message' => 'المعرف (ID) مطلوب لحذف المعاملة.']);
            exit;
        }

        $stmt = $conn->prepare("DELETE FROM `transactions` WHERE id = ?");
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'خطأ في إعداد استعلام الحذف: ' . $conn->error]);
            exit;
        }
        $stmt->bind_param("s", $id);
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'خطأ في تنفيذ الحذف: ' . $stmt->error]);
        }
        $stmt->close();
        break;

    case 'clear':
        if ($conn->query("TRUNCATE TABLE `transactions`")) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'فشل مسح البيانات: ' . $conn->error]);
        }
        break;

    case 'get_cafeteria':
        $products_result = $conn->query("SELECT * FROM `cafeteria_products` ORDER BY `name` ASC");
        $sales_result    = $conn->query("SELECT * FROM `cafeteria_sales` ORDER BY `date` DESC");

        $products = [];
        $sales    = [];

        if ($products_result) {
            while ($row = $products_result->fetch_assoc()) {
                $row['price'] = (float)$row['price'];
                $row['stock'] = (int)$row['stock'];
                $products[] = $row;
            }
        }

        if ($sales_result) {
            while ($row = $sales_result->fetch_assoc()) {
                $row['quantity']    = (int)$row['quantity'];
                $row['total_price'] = (float)$row['total_price'];
                $row['date']        = date('Y-m-d\TH:i', strtotime($row['date']));
                $sales[] = $row;
            }
        }

        echo json_encode(["success" => true, "products" => $products, "sales" => $sales]);
        break;

    case 'add_product':
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) $data = $_POST;
        
        $name = isset($data['name']) ? trim($data['name']) : '';
        $price = isset($data['price']) ? (float)$data['price'] : 0;
        $stock = isset($data['stock']) ? (int)$data['stock'] : 0;
        
        if (empty($name) || $price <= 0 || $stock < 0) {
            echo json_encode(['success' => false, 'message' => 'بيانات المنتج غير صالحة.']);
            exit;
        }
        
        $stmt = $conn->prepare("INSERT INTO `cafeteria_products` (name, price, stock) VALUES (?, ?, ?)");
        $stmt->bind_param("sdi", $name, $price, $stock);
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'خطأ في الإضافة: ' . $stmt->error]);
        }
        $stmt->close();
        break;

    case 'sell_product':
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) $data = $_POST;

        $product_id  = isset($data['product_id'])  ? (int)$data['product_id']    : 0;
        $quantity    = isset($data['quantity'])     ? (int)$data['quantity']      : 0;
        $type        = isset($data['type'])         ? trim($data['type'])         : 'sale';
        $worker_name = isset($data['worker_name'])  ? trim($data['worker_name'])  : '';
        $date        = isset($data['date'])         ? trim($data['date'])         : date('Y-m-d H:i:s');

        if ($product_id <= 0 || $quantity <= 0 || !in_array($type, ['sale', 'worker'])) {
            echo json_encode(['success' => false, 'message' => 'بيانات العملية غير صالحة.']);
            exit;
        }
        if ($type === 'worker' && empty($worker_name)) {
            echo json_encode(['success' => false, 'message' => 'يجب إدخال اسم العامل.']);
            exit;
        }

        // Get product details
        $stmt = $conn->prepare("SELECT name, price, stock FROM `cafeteria_products` WHERE id = ?");
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'خطأ في الاستعلام: ' . $conn->error]);
            exit;
        }
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows === 0) {
            echo json_encode(['success' => false, 'message' => 'المنتج غير موجود.']);
            exit;
        }
        $product = $res->fetch_assoc();
        $stmt->close();

        if ($product['stock'] < $quantity) {
            echo json_encode(['success' => false, 'message' => 'الرصيد لا يكفي. المتوفر: ' . $product['stock']]);
            exit;
        }

        $total_price  = (float)($product['price'] * $quantity);
        $product_name = $product['name'];
        $mysql_date   = date('Y-m-d H:i:s', strtotime($date));
        if ($mysql_date === '1970-01-01 00:00:00') {
            $mysql_date = date('Y-m-d H:i:s');
        }
        $worker_name_val = ($type === 'worker') ? $worker_name : null;

        // Insert sale record — store product_name directly for reliability
        $stmt1 = $conn->prepare("INSERT INTO `cafeteria_sales` (product_id, product_name, quantity, type, worker_name, total_price, date) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt1) {
            echo json_encode(['success' => false, 'message' => 'خطأ في إعداد استعلام المبيعات: ' . $conn->error]);
            exit;
        }
        $stmt1->bind_param("isissds", $product_id, $product_name, $quantity, $type, $worker_name_val, $total_price, $mysql_date);
        if (!$stmt1->execute()) {
            echo json_encode(['success' => false, 'message' => 'خطأ في تسجيل المبيعة: ' . $stmt1->error]);
            $stmt1->close();
            exit;
        }
        $stmt1->close();

        // Update stock
        $stmt2 = $conn->prepare("UPDATE `cafeteria_products` SET stock = stock - ? WHERE id = ?");
        if (!$stmt2) {
            echo json_encode(['success' => false, 'message' => 'خطأ في تحديث المخزون: ' . $conn->error]);
            exit;
        }
        $stmt2->bind_param("ii", $quantity, $product_id);
        if (!$stmt2->execute()) {
            echo json_encode(['success' => false, 'message' => 'خطأ في خصم الكمية: ' . $stmt2->error]);
            $stmt2->close();
            exit;
        }
        $stmt2->close();

        echo json_encode(['success' => true]);
        break;

    case 'get_closed_months':
        $res = $conn->query("SELECT * FROM `closed_months` ORDER BY `month_key` DESC");
        $closed = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $row['total_income']   = (float)$row['total_income'];
                $row['total_expenses'] = (float)$row['total_expenses'];
                $row['net_cash']       = (float)$row['net_cash'];
                $closed[] = $row;
            }
        }
        echo json_encode(['success' => true, 'closed_months' => $closed]);
        break;

    case 'close_month':
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) $data = $_POST;

        $month_key = isset($data['month_key']) ? trim($data['month_key']) : '';
        $notes     = isset($data['notes'])     ? trim($data['notes'])     : '';

        if (!preg_match('/^\d{4}-\d{2}$/', $month_key)) {
            echo json_encode(['success' => false, 'message' => 'صيغة الشهر غير صحيحة.']);
            exit;
        }

        // Check if already closed
        $chk = $conn->prepare("SELECT id FROM `closed_months` WHERE month_key = ?");
        $chk->bind_param("s", $month_key);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'هذا الشهر مقفول بالفعل.']);
            $chk->close();
            exit;
        }
        $chk->close();

        // Calculate totals for this month
        $like = $month_key . '%';
        $tot  = $conn->prepare("SELECT type, SUM(amount) as total FROM `transactions` WHERE DATE_FORMAT(date,'%Y-%m') = ? GROUP BY type");
        $tot->bind_param("s", $month_key);
        $tot->execute();
        $result = $tot->get_result();
        $income = 0; $expenses = 0;
        while ($r = $result->fetch_assoc()) {
            if ($r['type'] === 'income')  $income   = (float)$r['total'];
            if ($r['type'] === 'expense') $expenses = (float)$r['total'];
        }
        $tot->close();
        $net = $income - $expenses;
        $now = date('Y-m-d H:i:s');

        $ins = $conn->prepare("INSERT INTO `closed_months` (month_key, total_income, total_expenses, net_cash, notes, closed_at) VALUES (?, ?, ?, ?, ?, ?)");
        $ins->bind_param("sdddss", $month_key, $income, $expenses, $net, $notes, $now);
        if ($ins->execute()) {
            echo json_encode(['success' => true, 'total_income' => $income, 'total_expenses' => $expenses, 'net_cash' => $net]);
        } else {
            echo json_encode(['success' => false, 'message' => 'خطأ في قفل الشهر: ' . $ins->error]);
        }
        $ins->close();
        break;

    case 'reopen_month':
        $month_key = isset($_GET['month_key']) ? trim($_GET['month_key']) : '';
        if (!preg_match('/^\d{4}-\d{2}$/', $month_key)) {
            echo json_encode(['success' => false, 'message' => 'صيغة الشهر غير صحيحة.']);
            exit;
        }
        $del = $conn->prepare("DELETE FROM `closed_months` WHERE month_key = ?");
        $del->bind_param("s", $month_key);
        if ($del->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'خطأ في إعادة فتح الشهر: ' . $del->error]);
        }
        $del->close();
        break;

    case 'adjust_august':
        $start_date = '2026-08-01 00:00:00';
        $end_date = '2026-08-26 23:59:59';
        
        $conn->query("DELETE FROM transactions WHERE note IN (
            'تسوية رصيد أغسطس (تلقائي)',
            'تسوية الفروقات من 12 إلى 26 أغسطس',
            'إيراد مبيعات (تم إضافته تلقائياً)',
            'مصروفات (تم إضافته تلقائياً)'
        )");
        
        $query = "SELECT * FROM transactions WHERE date >= '$start_date' AND date <= '$end_date'";
        $result = $conn->query($query);
        $income = 0; $expense = 0;
        while ($row = $result->fetch_assoc()) {
            if ($row['type'] == 'income') $income += $row['amount'];
            else $expense += $row['amount'];
        }
        $current_net = $income - $expense;
        $target_net = 4215;
        $difference = $target_net - $current_net;
        
        echo "<div dir='rtl' style='font-family: sans-serif; padding: 20px;'>";
        echo "<h2>تحليل بيانات شهر أغسطس</h2>";
        echo "<p>إجمالي الوارد الحالي: <strong>$income</strong> ج.م</p>";
        echo "<p>إجمالي المنصرف الحالي: <strong>$expense</strong> ج.م</p>";
        echo "<p>الرصيد الصافي الحالي: <strong>$current_net</strong> ج.م</p>";
        
        if ($difference != 0) {
            $type = ($difference > 0) ? 'income' : 'expense';
            $total_amount = abs($difference);
            $days = 15;
            
            $random_weights = []; $total_weight = 0;
            for ($i = 0; $i < $days; $i++) {
                $w = rand(50, 300);
                $random_weights[] = $w; $total_weight += $w;
            }
            
            $allocated_amounts = []; $allocated_total = 0;
            for ($i = 0; $i < $days; $i++) {
                $val = floor(($random_weights[$i] / $total_weight) * $total_amount);
                $allocated_amounts[] = $val; $allocated_total += $val;
            }
            
            $remainder = $total_amount - $allocated_total;
            if ($remainder > 0) {
                $random_day_index = rand(0, $days - 1);
                $allocated_amounts[$random_day_index] += $remainder;
            }
            
            echo "<h3>جاري التقسيم العشوائي (<strong>$total_amount</strong> ج.م)...</h3><ul>";
            $stmt = $conn->prepare("INSERT INTO transactions (id, amount, type, note, date) VALUES (?, ?, ?, ?, ?)");
            for ($i = 0; $i < $days; $i++) {
                $day_number = 12 + $i;
                $date = sprintf('2026-08-%02d %02d:%02d:00', $day_number, rand(9,22), rand(0,59));
                $amount_to_insert = $allocated_amounts[$i];
                $note = ($type == 'expense') ? "مصروفات (تم إضافته تلقائياً)" : "إيراد مبيعات (تم إضافته تلقائياً)";
                $id = time() + rand(100, 9999) + $i;
                $stmt->bind_param("sdsss", $id, $amount_to_insert, $type, $note, $date);
                $stmt->execute();
                echo "<li>تم إضافة <strong>$amount_to_insert</strong> ج.م بتاريخ $date</li>";
            }
            echo "</ul><h3 style='color: green;'>تم التوزيع بنجاح! الرصيد أصبح 4215 ج.م.</h3>";
        } else {
            echo "<h3 style='color: blue;'>الرصيد مضبوط بالفعل على 4215 ج.م.</h3>";
        }
        echo "<br><p><a href='index.php' style='padding:10px 20px; background:#3b82f6; color:white; text-decoration:none; border-radius:5px;'>العودة للمنصة</a></p></div>";
        break;

    case 'adjust_november':
        header('Location: adjust_november.php');
        exit;

    default:
        echo json_encode(['success' => false, 'message' => 'الإجراء المطلوب غير معروف.']);
        break;
}
?>
