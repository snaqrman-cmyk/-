<?php
// Include the database connection file
// تضمين ملف الاتصال بقاعدة البيانات
include 'db.php';

// Start a new session or resume the existing one
// بدء جلسة جديدة أو استئناف الجلسة الحالية
session_start();

// Check if the login button was pressed
// التحقق مما إذا تم الضغط على زر تسجيل الدخول
if (isset($_POST['btn_login'])) {
    
    // Store user inputs into descriptive variables
    // تخزين مدخلات المستخدم في متغيرات وصفية واضحة
    $usernameInput = $_POST['user'];
    $passwordInput = $_POST['pass'];

    // Execute SQL query to find matching user credentials
    // تنفيذ استعلام قاعدة البيانات للعثور على بيانات مستخدم مطابقة
    $queryResult = mysqli_query($conn, "SELECT * FROM users WHERE username='$usernameInput' AND password='$passwordInput'");

    // Validate if the query returned any matching rows
    // التحقق مما إذا كان الاستعلام قد أعاد أي صفوف مطابقة
    if (mysqli_num_rows($queryResult) > 0) {
        // Set session variable for the authenticated user
        // تعيين متغير الجلسة للمستخدم الذي تمت المصادقة عليه
        $_SESSION['admin'] = $usernameInput;
        
        // Redirect to the book viewing page upon success
        // التوجيه إلى صفحة عرض الكتب عند النجاح
        header("Location: view_books.php");
        exit();
    } else {
        // Display an alert message if login fails
        // عرض رسالة تنبيه في حال فشل تسجيل الدخول
        echo "<script>alert('خطأ في اسم المستخدم أو كلمة المرور');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول - مكتبة نغم</title>
    <style>
        /* General page layout styling */
        /* تنسيق المخطط العام للصفحة */
        body { font-family: sans-serif; background-color: #f0f2f5; margin: 0; display: flex; flex-direction: column; align-items: center; }
        
        /* Navigation bar styling */
        /* تنسيق شريط التنقل */
        nav { background: #333; padding: 15px; width: 100%; text-align: center; margin-bottom: 50px; }
        nav a { color: white; margin: 0 15px; text-decoration: none; font-weight: bold; }
        
        /* Login container and form styling */
        /* تنسيق حاوية تسجيل الدخول والنموذج */
        .login-container { background-color: #ffffff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 350px; text-align: center; }
        h2 { color: #1a73e8; margin-bottom: 20px; }
        input { width: 90%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { width: 95%; padding: 10px; background-color: #1a73e8; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background-color: #1557b0; }
    </style>
</head>
<body>
    <nav>
        <a href="register.php">تسجيل جديد</a>
        <a href="login.php">دخول</a>
        <a href="add_book.php">إضافة كتاب</a>
        <a href="view_books.php">عرض الكتب</a>
    </nav>

    <div class="login-container">
        <form method="post">
            <h2>تسجيل الدخول</h2>
            <input type="text" name="user" placeholder="اسم المستخدم" required>
            <input type="password" name="pass" placeholder="كلمة المرور" required>
            <button type="submit" name="btn_login">دخول</button>
        </form>
    </div>
</body>
</html>