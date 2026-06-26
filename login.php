<?php
session_start();


if(isset($_POST["user"] , $_POST["pass"])){

$username=$_POST["user"];
$password=$_POST["pass"];


$conn = new mysqli("localhost", "root", "", "js_first");

if ($conn->connect_error) {
  die("Connection failed");
}

$sql = "SELECT * FROM users WHERE username='$username'";

$result=$conn->query($sql);
$data=$result->fetch_assoc();
 if($data&&password_verify($password,$data['password'])){
    $_SESSION['admin']=true;
     header("Location: admin.php");
    exit;
 }


$conn->close();



}


?>



<!DOCTYPE html>
<html>
    <head>
            <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="./styles.css" rel="stylesheet">
    <title>سالن زیبایی رز</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    </head>


    <body class="bg-sky-900">
<div class="flex flex-wrap justify-center items-center mt-32 bg-sky-700 m-16 p-16 rounded-xl">
<form class="text-center" method="post" action="">
<label for="user">
  <span class="text-sm font-medium text-gray-700"> نام کاربری </span>

  <div class="relative shadow-md">
    <input type="text" id="user" name="user" class="mt-0.5 w-full rounded border-gray-300 pe-8 shadow-sm sm:text-sm">


  </div>
</label>
<label for="pass">
  <span class="text-sm font-medium text-gray-700"> رمز عبور </span>

  <div class="relative shadow-md">
    <input type="password" id="pass" name="pass" class="mt-0.5 w-full rounded border-gray-300 pe-8 shadow-sm sm:text-sm">


    </span>
  </div>
</label>

<button type="submit" class="bg-green-200 p-4 rounded-sm mt-4 hover:text-sky-900" >ورود  </button>

</form>
<div>
    <div><img src="/roze_beauty/public/login.svg" alt="" class="w-64 h-64" /></div>

    </body>
</html>
