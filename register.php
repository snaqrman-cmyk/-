<?php 
// Include the database connection file
// تضمين ملف الاتصال بقاعدة البيانات
include 'db.php'; 
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل جديد - مكتبة نغم</title>
    <style>
        /* Styles for the registration form container and layout */
        /* تنسيقات حاوية نموذج التسجيل والمخطط العام */
        body { font-family: sans-serif; background-color: #f4f4f4; margin: 0; }
        nav { background: #333; padding: 15px; text-align: center; }
        nav a { color: white; margin: 0 15px; text-decoration: none; font-weight: bold; }
        .container { max-width: 400px; margin: 50px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); text-align: center; }
        input { width: 90%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        button { width: 95%; padding: 10px; background-color: #28a745; color: white; border: none; cursor: pointer; border-radius: 4px; }
        button:hover { background-color: #218838; }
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
            <h2>إنشاء حساب مدير</h2>
            <input type="text" name="user" placeholder="اسم المستخدم" required>
            <input type="password" name="pass" placeholder="كلمة المرور" required>
            <button type="submit" name="btn_save">حفظ الحساب</button>
        </form>

        <?php
        // Logic to save new user credentials to the database
        // منطق حفظ بيانات الاعتماد للمستخدم الجديد في قاعدة البيانات
        if (isset($_POST['btn_save'])) {
            
            // Using descriptive variable names for user input
            // استخدام أسماء متغيرات وصفية لمدخلات المستخدم
            $newUsername = $_POST['user'];
            $newPassword = $_POST['pass'];

            // SQL insert query for user registration
            // استعلام إدخال قاعدة البيانات لعملية تسجيل المستخدم
            $insertStatement = "INSERT INTO users (username, password) VALUES ('$newUsername', '$newPassword')";
            
            // Execute query and provide visual feedback
            // تنفيذ الاستعلام وتقديم تغذية راجعة مرئية
            if (mysqli_query($conn, $insertStatement)) {
                echo "<p style='color:green; font-weight:bold;'>!تم تسجيل الحساب بنجاح</p>";
            } else {
                echo "<p style='color:red;'>حدث خطأ أثناء التسجيل</p>";
            }
        }
        ?>
    </div>
</body>
</html>