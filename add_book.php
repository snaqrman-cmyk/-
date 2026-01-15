<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; margin: 0; }
        nav { background: #333; padding: 15px; text-align: center; }
        nav a { color: white; margin: 0 15px; text-decoration: none; font-weight: bold; }
        .container { max-width: 500px; margin: 30px auto; background: white; padding: 20px; border-radius: 8px; }
        input { width: 90%; padding: 10px; margin: 5px 0; border: 1px solid #ddd; }
        button { width: 95%; padding: 10px; background: #f39c12; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <nav>
        <a href="register.php">تسجيل جديد</a>
        <a href="login.php">دخول</a>
        <a href="add_book.php">إضافة كتاب</a>
        <a href="view_books.php">عرض الكتب</a>
    </nav>
    <div class="container">
        <form method="post">
            <h2>إضافة كتاب للمخزن</h2>
            <input type="text" name="title" placeholder="عنوان الكتاب" required>
            <input type="text" name="author" placeholder="المؤلف" required>
            <input type="number" step="0.01" name="price" placeholder="السعر" required>
            <input type="number" name="stock" placeholder="الكمية" required>
            <button name="btn_add">إضافة الكتاب</button>
        </form>
        <?php
      if (isset($_POST['btn_add'])) {
    // 1. استقبال البيانات وتنظيفها
    $t = mysqli_real_escape_string($conn, $_POST['title']);
    $a = mysqli_real_escape_string($conn, $_POST['author']);
    
    // 2. معالجة السعر: تحويله لرقم عشري (float) لضمان صحة العملة
    $p = floatval($_POST['price']); 
    $s = intval($_POST['stock']);

    // 3. إدخال البيانات (السعر يُخزن كرقم فقط بدون علامة $)
    $query = "INSERT INTO books (title, author, price, stock_level) VALUES ('$t', '$a', '$p', '$s')";
    
    if (mysqli_query($conn, $query)) {
        // 4. تنسيق السعر عند العرض في رسالة النجاح
        $formatted_price = "$" . number_format($p, 2);
        echo "<p style='color:green'>تمت إضافة الكتاب بنجاح بسعر $formatted_price!</p>";
    } else {
        echo "<p style='color:red'>حدث خطأ أثناء الإضافة.</p>";
    }
}
        ?>
    </div>
</body>
</html>