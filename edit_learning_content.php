<?php

$conn = new mysqli("localhost","root","","login");


$id = $_GET['id'];



$result = $conn->query("SELECT * FROM learning_content 
WHERE content_id='$id'");


$data = $result->fetch_assoc();



if(isset($_POST['update']))
{


$title = $_POST['title'];

$description = $_POST['description'];

$display_order = $_POST['display_order'];



$sql = "UPDATE learning_content SET

title='$title',

description='$description',

display_order='$display_order'

WHERE content_id='$id'";



if($conn->query($sql))
{

header("Location: manage_learning_content.php");

}


}


?>


<!DOCTYPE html>

<html>


<head>

<title>Edit Content</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body class="bg-light">


<div class="container mt-5">


<div class="card p-4">


<h2>Edit Learning Content</h2>


<form method="post">


<label class="mt-3">
Title
</label>


<input type="text"
name="title"
class="form-control"
value="<?php echo $data['title']; ?>">



<label class="mt-3">
Description
</label>


<textarea name="description"
class="form-control"><?php echo $data['description']; ?></textarea>



<label class="mt-3">
Display Order
</label>


<input type="number"
name="display_order"
class="form-control"
value="<?php echo $data['display_order']; ?>">



<button name="update"
class="btn btn-primary mt-3">

Update

</button>


<a href="manage_learning_content.php"
class="btn btn-secondary mt-3">

Back

</a>


</form>


</div>


</div>


</body>


</html>