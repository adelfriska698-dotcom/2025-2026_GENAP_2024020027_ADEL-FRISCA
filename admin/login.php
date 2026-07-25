<?php
session_start();
include "../config/koneksi.php";

if(isset($_POST['login'])){

    $username=mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $cek=mysqli_query($conn,"SELECT * FROM admin
    WHERE username='$username'
    AND password='$password'");

    if(mysqli_num_rows($cek)>0){

        $_SESSION['login']=true;
        header("Location: dashboard.php");
        exit;

    }else{

        $error="Username atau Password salah.";

    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login Admin</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,Helvetica,sans-serif;
}

body{

background:linear-gradient(135deg,#2563eb,#1e3a8a);
height:100vh;
display:flex;
justify-content:center;
align-items:center;

}

.login-box{

background:#fff;
width:380px;
padding:40px;
border-radius:15px;
box-shadow:0 10px 30px rgba(0,0,0,.2);

}

.login-box h2{

text-align:center;
margin-bottom:30px;
color:#2563eb;

}

.login-box input{

width:100%;
padding:12px;
margin:10px 0;
border:1px solid #ccc;
border-radius:8px;
font-size:15px;

}

.login-box button{

width:100%;
padding:12px;
background:#2563eb;
color:white;
border:none;
border-radius:8px;
font-size:16px;
cursor:pointer;

}

.login-box button:hover{

background:#1d4ed8;

}

.error{

background:#ffe5e5;
color:red;
padding:10px;
margin-bottom:15px;
border-radius:5px;

}

.logo{

font-size:55px;
text-align:center;
margin-bottom:10px;

}

</style>

</head>

<body>

<div class="login-box">

<div class="logo">🎓</div>

<h2>Login Admin</h2>

<?php
if(isset($error)){
echo "<div class='error'>$error</div>";
}
?>

<form method="POST">

<input
type="text"
name="username"
placeholder="Username"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button
type="submit"
name="login">

Masuk

</button>

</form>

</div>

</body>
</html>