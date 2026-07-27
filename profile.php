<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_login_status'])) {
    header("Location: index.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "login");

$message = "";

if (isset($_POST['update'])) {

    $name = trim($_POST['user_name']);
    $email = trim($_POST['user_email']);

    if (empty($name) || empty($email)) {

        $message = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    } else {

        $sql = "UPDATE users
                SET user_name='$name', user_email='$email'
                WHERE user_email='" . $_SESSION['user_email'] . "'";

        if ($conn->query($sql)) {

            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;

            $message = "Profile updated successfully.";

        } else {

            $message = "Update failed.";
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>My Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card p-4 shadow">

<h2>My Profile</h2>

<?php
if($message!="")
{
?>

<div class="alert alert-success">

<?php echo $message; ?>

</div>

<?php
}
?>

<form method="POST">

<div class="mb-3">

<label>Full Name</label>

<input
type="text"
name="user_name"
class="form-control"
value="<?php echo $_SESSION['user_name']; ?>"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="user_email"
class="form-control"
value="<?php echo $_SESSION['user_email']; ?>"
required>

</div>

<button
type="submit"
name="update"
class="btn btn-primary">

Update Profile

</button>

<a href="index.php" class="btn btn-secondary">

Back

</a>

</form>

</div>

</div>

</body>

</html>