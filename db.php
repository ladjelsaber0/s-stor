<?php
// إعدادات الاتصال
$host = "localhost";
$user = "root";
$pass = "";
$db   = "shop_db";

// محاولة الاتصال
$conn = new mysqli($host, $user, $pass, $db);

// التحقق من وجود خطأ في الاتصال
if ($conn->connect_error) {
    // إيقاف البرنامج مع رسالة خطأ آمنة
    error_log("Database Connection Failed: " . $conn->connect_error);
    die("❌ حدث خطأ في الاتصال بقاعدة البيانات. يرجى المحاولة لاحقاً.");
}

// تعيين مجموعة الأحرف UTF-8 لدعم اللغة العربية بشكل صحيح
if (!$conn->set_charset("utf8mb4")) {
    error_log("Error setting charset: " . $conn->error);
}

// تحسين: تعريف وظيفة لجلب المنتج بواسطة المعرّف
function get_product($conn, $id) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}
?>