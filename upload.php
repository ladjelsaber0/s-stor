<?php
require 'db.php';

// منع XSS عند قراءة المدخلات
$name = htmlspecialchars(trim($_POST['name'] ?? ''));
$price = intval($_POST['price'] ?? 0); // التأكد من أنه رقم صحيح
$description = htmlspecialchars(trim($_POST['description'] ?? ''));

// تحقق أساسي من البيانات
if (empty($name) || $price <= 0) {
    die("❌ بيانات المنتج غير مكتملة أو غير صالحة.");
}

$paths = [];
$upload_dir = "uploads";

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// تحسين: التحقق من الملفات المرفوعة
if (isset($_FILES['images']) && is_array($_FILES['images']['tmp_name'])) {
    foreach ($_FILES['images']['tmp_name'] as $i => $tmp) {
        if (!$tmp) continue;

        $file_type = mime_content_type($tmp); // الحصول على نوع MIME
        $allowed_types = ['image/jpeg', 'image/png'];

        // تحقق من نوع الملف (أمان أفضل من مجرد فحص الامتداد)
        if (!in_array($file_type, $allowed_types)) {
            error_log("Attempted upload of non-image file: " . $file_type);
            continue; // تجاهل الملف غير الصالح
        }

        // إنشاء اسم ملف فريد وآمن
        $extension = ($file_type === 'image/png') ? ".png" : ".jpg";
        $n = time().rand(1000,9999) . $extension;
        $destination = $upload_dir . "/" . $n;

        if (move_uploaded_file($tmp, $destination)) {
            $paths[] = $destination;
        } else {
            error_log("Failed to move uploaded file.");
        }
    }
}

$imgs = json_encode($paths, JSON_UNESCAPED_UNICODE);

// استخدام الاستعلام المُجهّز (Prepared Statement) لمنع SQL Injection
$stmt = $conn->prepare("INSERT INTO products (name, price, images, description) VALUES (?, ?, ?, ?)");
$stmt->bind_param("siss", $name, $price, $imgs, $description);

if ($stmt->execute()) {
    header("Location: admin.php?status=success");
    exit;
} else {
    error_log("Database insert error: " . $stmt->error);
    die("❌ حدث خطأ في إضافة المنتج إلى قاعدة البيانات.");
}
?>