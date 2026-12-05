<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db_connect.php';

// Only accept POST requests with a file
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['csv_file'])) {
    echo json_encode(['success' => false, 'message' => 'لم يتم إرسال ملف.']);
    exit;
}

$file = $_FILES['csv_file'];

// Validate file
if ($file['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'حدث خطأ أثناء رفع الملف.']);
    exit;
}

// Check extension
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if ($ext !== 'csv') {
    echo json_encode(['success' => false, 'message' => 'يجب أن يكون الملف بصيغة CSV فقط.']);
    exit;
}

// Open the uploaded file
$handle = fopen($file['tmp_name'], 'r');
if (!$handle) {
    echo json_encode(['success' => false, 'message' => 'تعذّر قراءة الملف.']);
    exit;
}

// Remove BOM if present (Excel adds BOM to UTF-8 CSVs)
$bom = fread($handle, 3);
if ($bom !== "\xEF\xBB\xBF") {
    rewind($handle); // No BOM, go back to start
}

// Skip header row
$header = fgetcsv($handle);

$inserted  = 0;
$skipped   = 0;
$errors    = [];
$rowNumber = 1;

// Prepare statement (INSERT or UPDATE if ID already exists)
$stmt = $conn->prepare(
    "INSERT INTO `transactions` (id, amount, type, note, date)
     VALUES (?, ?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE amount=VALUES(amount), type=VALUES(type), note=VALUES(note), date=VALUES(date)"
);

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'خطأ في إعداد الاستعلام: ' . $conn->error]);
    fclose($handle);
    exit;
}

while (($row = fgetcsv($handle)) !== false) {
    $rowNumber++;

    // Skip completely empty rows
    if (empty(array_filter($row))) continue;

    // Expect at least 5 columns: id, amount, type, note, date
    if (count($row) < 5) {
        $errors[] = "صف $rowNumber: عدد الأعمدة غير كافٍ (" . count($row) . " بدلاً من 5).";
        $skipped++;
        continue;
    }

    $id     = trim($row[0]);
    $amount = (float) $row[1];
    $type   = trim($row[2]);
    $note   = trim($row[3]);
    $date   = trim($row[4]);

    // Normalize type — accept Arabic or English labels
    if ($type === 'وارد' || $type === 'income') {
        $type = 'income';
    } elseif ($type === 'مصروف' || $type === 'expense') {
        $type = 'expense';
    } else {
        $errors[] = "صف $rowNumber: نوع غير معروف \"$type\" — يجب أن يكون وارد أو مصروف.";
        $skipped++;
        continue;
    }

    // Validate
    if (empty($id)) {
        // Auto-generate ID if missing
        $id = uniqid('csv_', true);
    }
    if ($amount <= 0) {
        $errors[] = "صف $rowNumber: المبلغ غير صالح ($amount).";
        $skipped++;
        continue;
    }
    if (empty($date)) {
        $date = date('Y-m-d H:i:s');
    } else {
        // Normalize date — handle both YYYY-MM-DDTHH:MM and YYYY-MM-DD HH:MM:SS
        $parsed = strtotime($date);
        $date   = $parsed ? date('Y-m-d H:i:s', $parsed) : date('Y-m-d H:i:s');
    }

    $stmt->bind_param("sdsss", $id, $amount, $type, $note, $date);

    if ($stmt->execute()) {
        $inserted++;
    } else {
        $errors[] = "صف $rowNumber: خطأ في الحفظ — " . $stmt->error;
        $skipped++;
    }
}

$stmt->close();
fclose($handle);

echo json_encode([
    'success'  => true,
    'inserted' => $inserted,
    'skipped'  => $skipped,
    'errors'   => $errors,
    'message'  => "تم استيراد $inserted سجل بنجاح" . ($skipped > 0 ? "، تم تخطي $skipped سجل." : ".")
]);
?>
