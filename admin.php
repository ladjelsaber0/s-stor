<?php require 'db.php'; // لا يوجد تعديل كبير، فقط لتوحيد نمط الكود ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>إضافة منتج - لوحة التحكم</title>
<style>
    body { font-family: Tahoma, Arial, sans-serif; background-color: #f8f8f8; padding: 20px; }
    form { background: white; padding: 20px; border-radius: 10px; max-width: 500px; margin: 20px auto; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    input[type="text"], input[type="number"], textarea, input[type="file"] { width: 100%; padding: 10px; margin: 5px 0 15px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
    button { background-color: #4CAF50; color: white; padding: 15px 20px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 1.1em; transition: background-color 0.3s; }
    button:hover { background-color: #45a049; }
</style>
</head>
<body>
    <h1>🌟 إضافة منتج جديد</h1>
<form action="upload.php" method="post" enctype="multipart/form-data">
اسم المنتج:<br><input name="name" type="text" required><br>
السعر بالدج:<br><input name="price" type="number" min="1" required><br>
الوصف:<br><textarea name="description" rows="5"></textarea><br>
الصور (JPG/PNG فقط):<br><input type="file" name="images[]" multiple accept=".jpg,.jpeg,.png"><br><br>
<button>أضف المنتج</button>
</form>
</body>
</html>