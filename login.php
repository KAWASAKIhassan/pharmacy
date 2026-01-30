<?php
#تسجيل دخول المسؤل

session_start();

include 'db.php';
$error="";

if(isset($_POST['login'])){

    $username=$_POST['username'];
    $password=$_POST['password'];

    $query=" SELECT * FROM users where username='$username' and password='$password'";

    $result=mysqli_query($conn, $query);

    if(mysqli_num_rows($result)==1){
        $_SESSION['admin']= $username;
        header("Location: dashboard.php");
        exit;

    }
    else{

        $error="اسم المستخدم او كلمة المرور غير صحيحة";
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
    <h2>تسجيل دخول الصيدلية</h2>

    <form method="post">
<input type="text" name="username" placeholder="اسم المستخدم" required>
<input type="password" name="password" placeholder="كلمة المرور" required>

<button type="submit" name="login">دخول</button>

<?php
echo "<p style=color:red>$error</p>";
?>
    </form>
</body>
</html>
