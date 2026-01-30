<?php
// // 1. الاتصال بقاعدة البيانات
// $conn = new mysqli("localhost", "root", "", "pharmacy_db");

// // التحقق من الاتصال
// if (!$conn) {
//     die("فشل الاتصال: " );
// }

include 'db.php';

// 2. جلب الأدوية
$sql = "SELECT * FROM medicines";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>عرض الأدوية</title>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>

    <h2>قائمة الأدوية الموجودة</h2>
    
    <!-- زر الطباعة -->
    <button class="print-btn" onclick="window.print()">طباعة هذه القائمة</button>

    <table>
        <thead>
            <tr>
                <th>الرقم</th>
                <th>اسم الدواء</th>
                <th>السعر</th>
                <th>الكمية</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $row["id"] . "</td>
                            <td>" . $row["name"] . "</td>
                            <td>" . $row["price"] . "</td>
                            <td>" . $row["quantity"] . "</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>لا توجد أدوية حالياً</td></tr>";
            }
            ?>
        </tbody>
    </table>
     <ul>
        <li><a href="dashboard.php">لوحة التحكم</a></li>
    </ul>

</body>
</html>
<?php $conn->close(); ?>