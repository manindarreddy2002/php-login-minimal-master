<?php

$conn=new mysqli("localhost","root","","login");

if($conn->connect_error)
{
die("Connection Failed");
}

$id=$_POST['assignment_id'];

$module_id=$_POST['module_id'];

$title=$_POST['assignment_title'];

$description=$_POST['assignment_description'];

$due_date=$_POST['due_date'];

$marks=$_POST['max_marks'];

$file_types=$_POST['allowed_file_types'];

$file_size=$_POST['max_file_size'];

$stmt=$conn->prepare("

UPDATE assignments

SET

module_id=?,

assignment_title=?,

assignment_description=?,

due_date=?,

max_marks=?,

allowed_file_types=?,

max_file_size=?

WHERE assignment_id=?

");

$stmt->bind_param(

"isssissi",

$module_id,

$title,

$description,

$due_date,

$marks,

$file_types,

$file_size,

$id

);

if($stmt->execute())
{

echo "

<script>

alert('Assignment Updated Successfully');

window.location='manage_assignments.php';

</script>

";

}
else
{

echo $stmt->error;

}

$conn->close();

?>