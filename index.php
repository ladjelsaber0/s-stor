<?php
require 'db.php';
// استخدام استعلام آمن بدون متغيرات خارجية
$result = $conn->query("SELECT id, name, price, images FROM products ORDER BY id DESC");
$products = $result->fetch_all(MYSQLI_ASSOC);
?><!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>المتجر الإلكتروني الفاخر</title>
<style>
  /* الخطوط والألوان */
  body { 
    font-family: 'Tajawal', Tahoma, Arial, sans-serif; 
    background-color: #f0f2f5; 
    padding: 30px; 
    color: #333;
  }
  h1 { 
    text-align: center; 
    color: #007bff; 
    margin-bottom: 40px;
    font-size: 2.5em;
    border-bottom: 3px solid #007bff;
    padding-bottom: 10px;
    text-shadow: 0px 0px 15px green;
  }
  /* شبكة المنتجات */
  .product-grid { 
    display: grid; 
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); 
    gap: 30px; 
    max-width: 1200px;
    margin: 0 auto;
  }
  /* بطاقة المنتج */
  .product-card { 
    background: white; 
    border-radius: 12px; 
    padding: 20px; 
    text-align: center; 
    box-shadow: 0 8px 15px rgba(0,0,0,0.1); 
    transition: transform 0.3s, box-shadow 0.3s;
    overflow: hidden;
  }
  .product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
  }
  .product-card img { 
    width: 100%; 
    max-height: 250px; 
    object-fit: cover;
    border-radius: 8px; 
    margin-bottom: 15px; 
  }
  .product-card h2 { 
    font-size: 1.4em; 
    color: #444; 
    margin: 10px 0; 
  }
  .product-card p { 
    font-size: 1.3em; 
    color: #e91e63; /* لون جذاب للسعر */
    font-weight: bold; 
    margin-bottom: 20px; 
  }
  .product-card a { 
    display: block; 
    padding: 12px; 
    background: #28a745; /* زر أخضر جذاب */
    color: white; 
    text-decoration: none; 
    border-radius: 8px; 
    font-weight: bold;
    transition: background 0.3s; 
  }
  .product-card a:hover { 
    background: #218838; 
  }

  /* زر الإدارة العائم */
  #adminBtn {
    position: fixed;
    bottom: 20px;
    left: 20px;
    background-color: #ffc107;
    color: #333;
    border: none;
    border-radius: 50%;
    width: 60px;
    height: 60px;
    font-size: 1.5em;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    cursor: pointer;
    transition: background-color 0.3s, transform 0.3s;
    z-index: 1000;
  }
  #adminBtn:hover {
    background-color: #e0a800;
    transform: scale(1.05);
  }
</style>
</head>
<body>
<h1>🛍️ منتجاتنا المميزة</h1>

<?php if (empty($products)): ?>
  <p style="text-align: center;">لا توجد منتجات معروضة حاليا</p>
<?php else: ?>
<div class="product-grid">
<?php foreach($products as $p):
  $imgs = json_decode($p['images'], true) ?? [];
  $name = htmlspecialchars($p['name']);
  $price = htmlspecialchars($p['price']);
  $img_src = htmlspecialchars($imgs[0] ?? "placeholder.png"); 
?>
  <div class="product-card">
    <img src="<?= $img_src ?>" alt="<?= $name ?>">
    <h2><?= $name ?></h2>
    <p><?= $price ?> دج</p>
    <a href="product.php?id=<?= (int)$p['id'] ?>">شاهد التفاصيل وقم بالطلب</a>
  </div>
<?php endforeach; ?>
</div>
<?php endif; ?>

<button id="adminBtn" onclick="promptAdminAccess()">🔑</button>

<script>
  function promptAdminAccess() {
    // كلمة المرور السرية
    const SECRET_CODE = "hani2011"; 
    
    // طلب إدخال كلمة المرور من المستخدم
    const inputCode = prompt("أدخل رمز الوصول السري:");
    
    // التحقق من الرمز
    if (inputCode === SECRET_CODE) {
      alert("✅ رمز صحيح! يتم تحويلك إلى لوحة التحكم.");
      window.location.href = "admin.php"; // التوجيه لصفحة إضافة المنتجات
    } else if (inputCode !== null && inputCode !== "") {
      alert("❌ رمز خاطئ. يرجى المحاولة مرة أخرى.");
    }
    // إذا ضغط المستخدم على إلغاء (Cancel) فلا يحدث شيء
  }
</script>

</body>
</html>