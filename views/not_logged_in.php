<?php
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;

    background-image: url("images/login-bg.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

.login-box{
    width:380px;
    background:white;
    padding:40px;
    border-radius:15px;
    box-shadow:0px 10px 25px rgba(0,0,0,0.2);
}

.login-box h2{
    text-align:center;
    margin-bottom:25px;
    color:#333;
}

.login-box label{
    display:block;
    margin-bottom:8px;
    color:#555;
    font-weight:bold;
}

.login_input{
    width:100%;
    padding:12px;
    margin-bottom:20px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:15px;
}

.login_input:focus{
    border-color:#667eea;
    outline:none;
}

input[type="submit"]{
    width:100%;
    padding:12px;
    background:#667eea;
    color:white;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
}

input[type="submit"]:hover{
    background:#5563d8;
}

.register{
    text-align:center;
    margin-top:20px;
}

.register a{
    color:#667eea;
    text-decoration:none;
    font-weight:bold;
}

.alert{
    width:100%;
    padding:12px;
    margin-bottom:20px;
    border-radius:8px;
    text-align:center;
    font-size:15px;
    font-weight:bold;
}

.success{
    background:#d4edda;
    color:#155724;
    border:1px solid #c3e6cb;
}

.error{
    background:#fdecea;
    color:#b71c1c;
    border:1px solid #f5c6cb;
}

</style>

</head>
<script>
setTimeout(function () {

    var alertBox = document.querySelector(".alert");

    if (alertBox) {
        alertBox.style.display = "none";
    }

}, 3000);
</script>

<body>

<div class="login-box">

<h2>Welcome Back</h2>


<?php
if (isset($login)) {

    if ($login->errors) {
        foreach ($login->errors as $error) {
            echo '<div class="alert error">'.$error.'</div>';
        }
    }

    if ($login->messages) {
        foreach ($login->messages as $message) {
            echo '<div class="alert success">'.$message.'</div>';
        }
    }
}
?>

<form method="post" action="index.php" name="loginform">

<label for="login_input_username">
Username
</label>

<input
id="login_input_username"
class="login_input"
type="text"
name="user_name"
placeholder="Enter username"
required />

<label for="login_input_password">
Password
</label>

<input
id="login_input_password"
class="login_input"
type="password"
name="user_password"
placeholder="Enter password"
autocomplete="off"
required />

<input type="submit" name="login" value="Login" />

</form>

<div class="register">
<a href="register.php">
Create New Account
</a>
</div>

</div>

</body>
</html>