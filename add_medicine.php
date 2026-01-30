<?php
include 'db.php';
$message="";

if(isset($_POST['add'])){
    $name=$_POST['name'];
    $price=$_POST['price'];
    $quantity=$_POST['quantity'];

    mysqli_query($conn, "INSERT INTO medicines(name,price,quantity) values('$name','$price','$quantity')");
    $message="تم اضافة الدواء بنجاح";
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
    <h2>اضافة دواء</h2>

    <form method="post">
<input type="text" name="name" placeholder="اسم الدواء" required>
<input type="number" name="price" placeholder="السعر" required>
<input type="number" name="quantity" placeholder="الكمية" required>
<button type="submit" name="add">اضافة</button>

<?php
echo "<p style=color:green>$message</p>";
?>


    </form>
    <ul>
        <li><a href="dashboard.php">لوحة التحكم</a></li>
    </ul>
</body>
</html>