<?php
require 'db.php';

// التحقق من الـ ID بأمان ومنع SQL Injection
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    die("❌ معرّف المنتج غير صالح.");
}

// استخدام الدالة الآمنة لجلب المنتج
$p = get_product($conn, $id);

if (!$p) {
    die("❌ المنتج المطلوب غير موجود.");
}

// منع XSS
$name = htmlspecialchars($p['name']);
$price = htmlspecialchars($p['price']);
$description = nl2br(htmlspecialchars($p['description'])); // nl2br للحفاظ على تنسيق الوصف
$imgs = json_decode($p['images'], true) ?? [];

?><!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $name ?></title>
<style>
    body { font-family: Tahoma, Arial, sans-serif; background-color: #f8f8f8; padding: 20px; }
    .product-details { background: white; border-radius: 10px; padding: 25px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    h1 { color: #3F51B5; border-bottom: 2px solid #3F51B5; padding-bottom: 10px; margin-bottom: 15px; }
    h3 { color: #E91E63; font-size: 1.5em; margin: 10px 0; }
    .description { background-color: #f0f8ff; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-right: 4px solid #3F51B5; line-height: 1.6; }
    .images-gallery img { max-width: 100%; height: auto; border-radius: 8px; margin-bottom: 10px; border: 1px solid #ddd; }
</style>
</head>
<body>
<div class="product-details">
    <h1><?= $name ?></h1>
    <h3>السعر: <?= $price ?> دج</h3>

    <h2>الوصف:</h2>
    <div class="description">
        <?= $description ?: "لا يوجد وصف متوفر لهذا المنتج." ?>
    </div>

    <h2>صور المنتج:</h2>
    <div class="images-gallery">
        <?php foreach($imgs as $i): ?>
        <img src="<?= htmlspecialchars($i) ?>" alt="صورة المنتج" width="400">
        <?php endforeach; ?>
    </div>

    <hr>
    <?php include "order_form_embedded.html"; ?>
</div>
</body>
</html>
