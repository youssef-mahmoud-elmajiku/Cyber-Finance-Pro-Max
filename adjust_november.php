<?php
require_once 'db_connect.php';

// ضبط المنطقة الزمنية
date_default_timezone_set('Africa/Cairo');

// مسح أي معاملات مسجلة مسبقاً لهذه التسوية لمنع التكرار عند إعادة التحميل
$cleanup_sql = "DELETE FROM `transactions` 
                WHERE (`note` IN ('إيراد مبيعات', 'إيراد يومي', 'باقة الانترنت')) 
                AND `date` >= '2026-11-01 00:00:00' 
                AND `date` <= '2026-11-21 23:59:59'";
$conn->query($cleanup_sql);

// نمط توزيع الإيرادات اليومية المقترح من المستخدم
$pattern = [30, 50, 15, 20, 130, 100, 55, 15];
$pattern_count = count($pattern);

$inserted_records = [];
$total_income = 0;
$total_expenses = 0;

$stmt = $conn->prepare("INSERT INTO `transactions` (`id`, `amount`, `type`, `note`, `date`) VALUES (?, ?, ?, ?, ?)");

// 1. إضافة الإيرادات اليومية من يوم 1 إلى 21 نوفمبر 2026
for ($day = 1; $day <= 21; $day++) {
    $amount = $pattern[($day - 1) % $pattern_count];
    $hour = rand(13, 21);
    $minute = rand(10, 59);
    $date = sprintf('2026-11-%02d %02d:%02d:00', $day, $hour, $minute);
    
    $id = 'tx_' . strtotime($date) . '_' . rand(100, 999);
    $type = 'income';
    $note = 'إيراد مبيعات';
    
    $stmt->bind_param("sdsss", $id, $amount, $type, $note, $date);
    if ($stmt->execute()) {
        $total_income += $amount;
        $inserted_records[] = [
            'id' => $id,
            'day' => $day,
            'date' => $date,
            'type' => 'income',
            'note' => $note,
            'amount' => $amount,
            'status' => 'success'
        ];
    } else {
        $inserted_records[] = [
            'id' => $id,
            'day' => $day,
            'date' => $date,
            'type' => 'income',
            'note' => $note,
            'amount' => $amount,
            'status' => 'error: ' . $stmt->error
        ];
    }
}

// 2. إضافة خصم باقة الإنترنت (310 ج.م) يوم 15 نوفمبر
$exp_day = 15;
$exp_amount = 310.00;
$exp_date = '2026-11-15 12:30:00';
$exp_id = 'tx_' . strtotime($exp_date) . '_net';
$exp_type = 'expense';
$exp_note = 'باقة الانترنت';

$stmt->bind_param("sdsss", $exp_id, $exp_amount, $exp_type, $exp_note, $exp_date);
if ($stmt->execute()) {
    $total_expenses += $exp_amount;
    $inserted_records[] = [
        'id' => $exp_id,
        'day' => $exp_day,
        'date' => $exp_date,
        'type' => 'expense',
        'note' => $exp_note,
        'amount' => $exp_amount,
        'status' => 'success'
    ];
} else {
    $inserted_records[] = [
        'id' => $exp_id,
        'day' => $exp_day,
        'date' => $exp_date,
        'type' => 'expense',
        'note' => $exp_note,
        'amount' => $exp_amount,
        'status' => 'error: ' . $stmt->error
    ];
}

$stmt->close();
$net_balance = $total_income - $total_expenses;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسوية حسابات شهر نوفمبر 2026 - Cyber Finance</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Alexandria', sans-serif; background-color: #09090b; color: #f4f4f5; }
    </style>
</head>
<body class="p-4 md:p-8">
    <div class="max-w-4xl mx-auto bg-zinc-900 border border-zinc-800 rounded-2xl p-6 md:p-8 shadow-2xl">
        <div class="flex items-center justify-between pb-6 border-b border-zinc-800">
            <div>
                <h1 class="text-2xl font-bold text-white flex items-center gap-2">
                    <span class="text-blue-500">⚡</span> تسوية معاملات شهر نوفمبر 2026
                </h1>
                <p class="text-zinc-400 text-sm mt-1">تم إدخال الإيرادات اليومية من 1 إلى 21 نوفمبر + خصم باقة الإنترنت يوم 15</p>
            </div>
            <a href="index.php" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-medium transition text-sm flex items-center gap-2">
                العودة للمنصة &larr;
            </a>
        </div>

        <!-- ملخص الحسابات -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 my-6">
            <div class="bg-zinc-950 border border-zinc-800/80 rounded-xl p-4">
                <span class="text-xs text-zinc-500 font-semibold block mb-1">إجمالي الوارد (1 - 21 نوفمبر)</span>
                <span class="text-2xl font-bold text-emerald-400"><?= number_format($total_income, 2) ?> <span class="text-xs">ج.م</span></span>
                <span class="text-xs text-zinc-500 block mt-1">21 يوم عمل</span>
            </div>
            <div class="bg-zinc-950 border border-zinc-800/80 rounded-xl p-4">
                <span class="text-xs text-zinc-500 font-semibold block mb-1">إجمالي المنصرف (باقة الإنترنت)</span>
                <span class="text-2xl font-bold text-rose-400"><?= number_format($total_expenses, 2) ?> <span class="text-xs">ج.م</span></span>
                <span class="text-xs text-zinc-500 block mt-1">يوم 15 نوفمبر</span>
            </div>
            <div class="bg-zinc-950 border border-zinc-800/80 rounded-xl p-4">
                <span class="text-xs text-zinc-500 font-semibold block mb-1">الصافي المتبقي</span>
                <span class="text-2xl font-bold <?= $net_balance >= 0 ? 'text-blue-400' : 'text-rose-400' ?>">
                    <?= number_format($net_balance, 2) ?> <span class="text-xs">ج.م</span>
                </span>
                <span class="text-xs text-zinc-500 block mt-1">الفارق بين الوارد والمنصرف</span>
            </div>
        </div>

        <!-- جدول العمليات -->
        <div class="overflow-x-auto rounded-xl border border-zinc-800 mt-6">
            <table class="w-full text-right text-sm">
                <thead class="bg-zinc-950 text-zinc-400 text-xs uppercase border-b border-zinc-800">
                    <tr>
                        <th class="p-3">اليوم</th>
                        <th class="p-3">التاريخ والوقت</th>
                        <th class="p-3">النوع</th>
                        <th class="p-3">البيان</th>
                        <th class="p-3">المبلغ</th>
                        <th class="p-3">الحالة</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/50">
                    <?php foreach ($inserted_records as $rec): ?>
                        <tr class="hover:bg-zinc-800/30 transition">
                            <td class="p-3 text-zinc-300 font-medium">يوم <?= $rec['day'] ?></td>
                            <td class="p-3 text-zinc-400 text-xs font-mono"><?= $rec['date'] ?></td>
                            <td class="p-3">
                                <?php if ($rec['type'] == 'income'): ?>
                                    <span class="px-2 py-0.5 rounded text-xs bg-emerald-950/80 text-emerald-400 border border-emerald-800/40">وارد (+)</span>
                                <?php else: ?>
                                    <span class="px-2 py-0.5 rounded text-xs bg-rose-950/80 text-rose-400 border border-rose-800/40">منصرف (-)</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-3 text-white font-medium"><?= htmlspecialchars($rec['note']) ?></td>
                            <td class="p-3 font-bold <?= $rec['type'] == 'income' ? 'text-emerald-400' : 'text-rose-400' ?>">
                                <?= $rec['type'] == 'income' ? '+' : '-' ?><?= number_format($rec['amount'], 2) ?> ج.م
                            </td>
                            <td class="p-3">
                                <?php if ($rec['status'] == 'success'): ?>
                                    <span class="text-emerald-400 text-xs font-semibold">✓ تم الحفظ</span>
                                <?php else: ?>
                                    <span class="text-rose-400 text-xs"><?= htmlspecialchars($rec['status']) ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-8 text-center">
            <a href="index.php" class="inline-block bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-semibold px-8 py-3 rounded-xl shadow-lg transition">
                فتح لوحة التحكم ومراجعة الرصيد في Cyber Finance &larr;
            </a>
        </div>
    </div>
</body>
</html>
