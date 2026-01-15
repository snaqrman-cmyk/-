<?php
// Include the database connection file to access the books table
// تضمين ملف الاتصال بقاعدة البيانات للوصول إلى جدول الكتب
include 'db.php';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>قائمة كتب المكتبة - مكتبة نغم</title>
    <style>
        /* General page and navigation styling */
        /* التنسيق العام للصفحة وشريط التنقل */
        body { font-family: sans-serif; background-color: #f4f4f4; margin: 0; }
        nav { background: #333; padding: 15px; text-align: center; }
        nav a { color: white; margin: 0 15px; text-decoration: none; font-weight: bold; }
        
        /* Table styling for displaying book inventory */
        /* تنسيق الجدول المخصص لعرض مخزون الكتب */
        table { width: 90%; margin: 30px auto; border-collapse: collapse; background: white; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
        th { background: #333; color: white; }
    </style>
</head>
<body>
    <nav>
        <a href="register.php">تسجيل جديد</a>
        <a href="login.php">دخول</a>
        <a href="add_book.php">إضافة كتاب</a>
        <a href="view_books.php">عرض الكتب</a>
    </nav>

    <h2 style="text-align:center;">قائمة كتب المكتبة</h2>

    <table>
        <tr>
            <th>العنوان</th>
            <th>المؤلف</th>
            <th>السعر</th>
            <th>الكمية</th>
        </tr>
        <?php
        // Execute SQL query to fetch all books from the database
        // تنفيذ استعلام قاعدة البيانات لجلب جميع الكتب من القاعدة
        $booksQuery = mysqli_query($conn, "SELECT * FROM books");

        // Loop through each book record and display it in a table row
        // التكرار عبر كل سجل كتاب وعرضه في صف داخل الجدول
        while ($bookRow = mysqli_fetch_assoc($booksQuery)) {
            echo "<tr>
                    <td>{$bookRow['title']}</td>
                    <td>{$bookRow['author']}</td>
                    <td>{$bookRow['price']}</td>
                    <td>{$bookRow['stock_level']}</td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>