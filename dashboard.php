<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>لوحة تحكم الصيدلية</h2>

    <ul>
        <li><a href="add_medicine.php">اضافة دواء</a></li>
        <li><a href="sell_medicine.php">بيع دواء</a></li>
        <li><a href="menu.php">الأدوية</a></li>
        <li><a href="logout.php">تسجيل خروج</a></li>
    </ul>
</body>
</html>