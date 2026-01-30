<?php
include 'db.php';
$msg="";

if(isset($_POST['sell'])){
    $id=$_POST['medicine_id'];
    $qty=$_POST['quantity'];

    $res=mysqli_query($conn, "SELECT * FROM medicines where id=$id");
    $row=mysqli_fetch_assoc($res);

    if($row && $row['quantity'] >=$qty){
        $total=$row['price'] *$qty;

        mysqli_query($conn, "UPDATE medicines set quantity= quantity-$qty where id=$id");

        mysqli_query($conn,"INSERT INTO sales (medicine_id, quantity_sold, total_price, sale_date) VALUES ($id,$qty,$total,CURDATE())");

        $msg="تم البيع بنجاح - المبلغ:$total";

        


    }
    else{
        $msg="الكمية غير موجودة او المنتج غير موجود ";
    }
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
    <h2>بيع الدواء</h2>

    <form method="post">
<input type="number" name="medicine_id" placeholder="رقم الدواء" required>
<input type="number" name="quantity" placeholder="الكمية" required>

<button type="submit" name="sell">بيع</button>


<?php
echo "<p>$msg</p>";
?>

    </form>
    <ul>
        <li><a href="dashboard.php">لوحة التحكم</a></li>
    </ul>
</body>
</html>