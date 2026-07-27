<?php

session_start();


$conn=new mysqli("localhost","root","","login");


if($conn->connect_error)
{
    die("Database Error");
}


if(!isset($_GET['course_id']))
{
    exit();
}


$course_id=(int)$_GET['course_id'];



$result=$conn->query("

SELECT 

module_id,

module_title


FROM course_modules


WHERE course_id=$course_id


ORDER BY module_order


");



echo '<option value="">Select Module</option>';



while($row=$result->fetch_assoc())
{

echo '

<option value="'.$row['module_id'].'">

'.$row['module_title'].'

</option>

';


}

?>