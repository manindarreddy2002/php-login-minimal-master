<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Register | LMS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#87CEFA,#E0F7FF);
}


/* Register Card */

.register-card{

    width:100%;
    max-width:520px;
    border:none;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 15px 35px rgba(0,0,0,.25);
}


/* Header */

.card-header{

    background:#4DA3FF;
    color:white;
    padding:30px;
    text-align:center;

}


.card-header h2{

    font-weight:bold;
    margin-bottom:10px;

}


/* Body */

.card-body{

    padding:35px;
    background:white;

}


/* Inputs */

.form-control{

    height:50px;
    border-radius:10px;

}


.form-control:focus{

    border-color:#4DA3FF;
    box-shadow:0 0 5px rgba(77,163,255,.5);

}


.input-group-text{

    background:#EAF6FF;
    border-radius:10px 0 0 10px;

}


/* Register Button */

.btn-register{

    height:50px;
    font-size:18px;
    font-weight:bold;
    border-radius:10px;
    background:#4DA3FF;
    border:none;

}


.btn-register:hover{

    background:#1E90FF;

}


/* Login Link */

.login-link{

    text-align:center;
    margin-top:20px;

}


.login-link a{

    color:#1E90FF;
    text-decoration:none;
    font-weight:bold;

}


.login-link a:hover{

    text-decoration:underline;

}


/* Alerts */

.alert{

    border-radius:10px;
    margin-bottom:20px;

}

</style>

</head>


<body>


<div class="card register-card">


<div class="card-header">


<h2>

<i class="bi bi-person-plus-fill"></i>

Create Account

</h2>


<p class="mb-0">

Learning Management System

</p>


</div>



<div class="card-body">


<?php

if(isset($registration))
{

if($registration->errors)
{

foreach($registration->errors as $error)
{

?>


<div class="alert alert-danger auto-hide">

<i class="bi bi-exclamation-triangle-fill"></i>

<?php echo htmlspecialchars($error); ?>

</div>


<?php

}

}



if($registration->messages)
{

foreach($registration->messages as $message)

{

?>


<div class="alert alert-success auto-hide">

<i class="bi bi-check-circle-fill"></i>

<?php echo htmlspecialchars($message); ?>

</div>


<?php

}

}

}

?>



<form method="post" action="register.php" name="registerform">



<div class="mb-3">


<label class="form-label">

Username

</label>


<div class="input-group">


<span class="input-group-text">

<i class="bi bi-person-fill"></i>

</span>



<input

id="login_input_username"

class="form-control"

type="text"

pattern="[a-zA-Z0-9]{2,64}"

name="user_name"

placeholder="Enter Username"

required>


</div>


<small class="text-muted">

Only letters and numbers (2-64 characters)

</small>


</div>





<div class="mb-3">


<label class="form-label">

Email Address

</label>


<div class="input-group">


<span class="input-group-text">

<i class="bi bi-envelope-fill"></i>

</span>



<input

id="login_input_email"

class="form-control"

type="email"

name="user_email"

placeholder="Enter Email"

required>


</div>


</div>





<div class="mb-3">


<label class="form-label">

Password

</label>


<div class="input-group">


<span class="input-group-text">

<i class="bi bi-lock-fill"></i>

</span>



<input

id="login_input_password_new"

class="form-control"

type="password"

name="user_password_new"

pattern=".{6,}"

placeholder="Minimum 6 characters"

required

autocomplete="off">


</div>


</div>





<div class="mb-4">


<label class="form-label">

Confirm Password

</label>


<div class="input-group">


<span class="input-group-text">

<i class="bi bi-lock-fill"></i>

</span>



<input

id="login_input_password_repeat"

class="form-control"

type="password"

name="user_password_repeat"

pattern=".{6,}"

placeholder="Repeat Password"

required

autocomplete="off">


</div>


</div>





<div class="d-grid">


<button

type="submit"

name="register"

class="btn btn-register text-white">


<i class="bi bi-person-check-fill"></i>

Register


</button>


</div>





<div class="login-link">


Already have an account?


<a href="index.php">

Login Here

</a>


</div>



</form>


</div>


</div>





<script>


setTimeout(function(){

document.querySelectorAll(".auto-hide").forEach(function(alert){

alert.classList.remove("show");

alert.classList.add("fade");


setTimeout(function(){

alert.remove();

},500);


});


},3000);


</script>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>