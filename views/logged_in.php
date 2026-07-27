<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>LMS | Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{

height:100vh;

display:flex;

justify-content:center;

align-items:center;

background:
linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)),
url("../images/login-bg.jpg")
background-size:cover;

background-position:center;

}

.login-box{

width:430px;

background:rgba(255,255,255,.95);

backdrop-filter:blur(12px);

padding:40px;

border-radius:20px;

box-shadow:0 20px 40px rgba(0,0,0,.35);

transition:.3s;

}

.login-box:hover{

transform:translateY(-5px);

}

.logo{

text-align:center;

font-size:65px;

margin-bottom:10px;

}

.login-box h2{

text-align:center;

color:#1b3c73;

margin-bottom:8px;

}

.subtitle{

text-align:center;

color:#666;

margin-bottom:25px;

font-size:15px;

}

.input-group{

display:flex;

align-items:center;

border:1px solid #ddd;

border-radius:10px;

margin-bottom:18px;

overflow:hidden;

background:#fff;

}

.input-group i{

padding:15px;

background:#f3f3f3;

font-size:18px;

color:#1b3c73;

}

.input-group input{

width:100%;

padding:14px;

border:none;

outline:none;

font-size:15px;

}

.options{

display:flex;

justify-content:space-between;

align-items:center;

margin-bottom:20px;

font-size:14px;

}

.options a{

text-decoration:none;

color:#1b3c73;

font-weight:500;

}

.login-btn{

width:100%;

padding:14px;

border:none;

border-radius:10px;

background:#1b3c73;

color:#fff;

font-size:16px;

font-weight:bold;

cursor:pointer;

transition:.3s;

}

.login-btn:hover{

background:#2d5aa0;

}

.register{

text-align:center;

margin-top:25px;

font-size:15px;

}

.register a{

text-decoration:none;

font-weight:bold;

color:#1b3c73;

}

.alert{

padding:12px;

border-radius:8px;

margin-bottom:15px;

text-align:center;

font-size:14px;

}

.error{

background:#fdeaea;

color:#c0392b;

border:1px solid #f5c6cb;

}

.success{

background:#eafaf1;

color:#1e7e34;

border:1px solid #c3e6cb;

}

.footer{

margin-top:20px;

text-align:center;

font-size:13px;

color:#777;

}

</style>

</head>

<body>

<div class="login-box">

<div class="logo">
🎓
</div>

<h2>

Welcome Back 👋

</h2>

<p class="subtitle">

Learning Management System

</p>

<?php

if(isset($login))
{

if($login->errors)
{

foreach($login->errors as $error)
{

echo "<div class='alert error'>$error</div>";

}

}

if($login->messages)
{

foreach($login->messages as $message)
{

echo "<div class='alert success'>$message</div>";

}

}

}

?>

<form method="post" action="index.php">

<div class="input-group">

<i class="bi bi-person-fill"></i>

<input
type="text"
name="user_name"
placeholder="Username or Email"
required>

</div>

<div class="input-group">

<i class="bi bi-lock-fill"></i>

<input
type="password"
name="user_password"
id="password"
placeholder="Password"
required>

<i
class="bi bi-eye-fill"
style="cursor:pointer;padding:15px;background:white;"
onclick="togglePassword()"
id="eye">
</i>

</div>

<div class="options">

<label>

<input type="checkbox">

Remember Me

</label>

<a href="#">

Forgot Password?

</a>

</div>

<button
class="login-btn"
type="submit"
name="login">

<i class="bi bi-box-arrow-in-right"></i>

Login

</button>

</form>

<div class="register">

Don't have an account?

<a href="register.php">

Create Account

</a>

</div>

<div class="footer">

© <?php echo date("Y"); ?>

Learning Management System

</div>

</div>

<script>

function togglePassword(){

var password=document.getElementById("password");

var eye=document.getElementById("eye");

if(password.type==="password")
{

password.type="text";

eye.className="bi bi-eye-slash-fill";

}
else
{

password.type="password";

eye.className="bi bi-eye-fill";

}

}

</script>

</body>

</html>