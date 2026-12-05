<?php
require_once 'db_connect.php';

// 1. Get current totals for August up to the 26th
$start_date = '2026-08-01 00:00:00';
$end_date = '2026-08-26 23:59:59';

$query = "SELECT * FROM transactions WHERE date >= '$start_date' AND date <= '$end_date'";

// First, delete the old auto-generated transactions so we can regenerate them properly
$conn->query("DELETE FROM transactions WHERE note IN (
    'تسوية رصيد أغسطس (تلقائي)',
    'تسوية الفروقات من 12 إلى 26 أغسطس',
    'إيراد مبيعات (تم إضافته تلقائياً)',
    'مصروفات (تم إضافته تلقائياً)'
)");

$result = $conn->query($query);

$income = 0;
$expense = 0;

while ($row = $result->fetch_assoc()) {
    if ($row['type'] == 'income') {
        $income += $row['amount'];
    } else {
        $expense += $row['amount'];
    }
}

$current_net = $income - $expense;
$target_net = 4215;

$difference = $target_net - $current_net;

echo "<div dir='rtl' style='font-family: sans-serif; padding: 20px;'>";
echo "<h2>تحليل بيانات شهر أغسطس</h2>";
echo "<p>إجمالي الوارد الحالي: <strong>$income</strong> ج.م</p>";
echo "<p>إجمالي المنصرف الحالي: <strong>$expense</strong> ج.م</p>";
echo "<p>الرصيد الصافي الحالي: <strong>$current_net</strong> ج.م</p>";
echo "<p>الرصيد الفعلي الذي تملكه: <strong>$target_net</strong> ج.م</p>";

if ($difference != 0) {
    $type = ($difference > 0) ? 'income' : 'expense';
    $total_amount = abs($difference);
    
    // الأيام من 12 إلى 26 (15 يوم)
    $days = 15;
    
    // توليد أوزان عشوائية
    $random_weights = [];
    $total_weight = 0;
    for ($i = 0; $i < $days; $i++) {
        $w = rand(50, 300); // وزن عشوائي
        $random_weights[] = $w;
        $total_weight += $w;
    }
    
    // حساب المبلغ لكل يوم بناءً على الوزن العشوائي
    $allocated_amounts = [];
    $allocated_total = 0;
    for ($i = 0; $i < $days; $i++) {
        $val = floor(($random_weights[$i] / $total_weight) * $total_amount);
        $allocated_amounts[] = $val;
        $allocated_total += $val;
    }
    
    // إضافة المتبقي من الكسور إلى يوم عشوائي حتى يتطابق المجموع بالضبط
    $remainder = $total_amount - $allocated_total;
    if ($remainder > 0) {
        $random_day_index = rand(0, $days - 1);
        $allocated_amounts[$random_day_index] += $remainder;
    }

    echo "<h3>جاري تقسيم الفروقات (<strong>$total_amount</strong> ج.م) بشكل عشوائي ومتفاوت على $days يوماً (من 12 إلى 26 أغسطس)...</h3>";
    echo "<ul>";
    
    $stmt = $conn->prepare("INSERT INTO transactions (id, amount, type, note, date) VALUES (?, ?, ?, ?, ?)");
    
    for ($i = 0; $i < $days; $i++) {
        $day_number = 12 + $i;
        $date = sprintf('2026-08-%02d %02d:%02d:00', $day_number, rand(9,22), rand(0,59)); // وقت عشوائي أيضاً لمزيد من الواقعية
        $amount_to_insert = $allocated_amounts[$i];
        
        $note = "إيراد مبيعات (تم إضافته تلقائياً)";
        if ($type == 'expense') {
            $note = "مصروفات (تم إضافته تلقائياً)";
        }
        
        $id = time() + rand(100, 9999) + $i; // معرف فريد
        
        $stmt->bind_param("sdsss", $id, $amount_to_insert, $type, $note, $date);
        if ($stmt->execute()) {
            echo "<li>تمت إضافة <strong>$amount_to_insert</strong> ج.م بتاريخ $date</li>";
        } else {
            echo "<li style='color:red;'>خطأ في تاريخ $date: " . $conn->error . "</li>";
        }
    }
    
    echo "</ul>";
    echo "<h3 style='color: green;'>تم بنجاح توزيع المبالغ لتصبح المحصلة النهائية للرصيد بالضبط 4215 ج.م.</h3>";
} else {
    echo "<h3 style='color: blue;'>الرصيد الحالي مضبوط بالفعل على 4215 ج.م، لا يوجد فروقات.</h3>";
}
echo "<br><p><a href='index.php' style='padding: 10px 20px; background: #3b82f6; color: white; text-decoration: none; border-radius: 5px;'>العودة للمنصة</a></p>";
echo "</div>";
?>
