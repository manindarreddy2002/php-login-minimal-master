<?php

if (session_status() == PHP_SESSION_NONE) 
{
    session_start();
}


if (!isset($_SESSION['user_id'])) 
{
    header("Location:index.php");
    exit();
}



$conn = new mysqli("localhost","root","","login");


if ($conn->connect_error) 
{
    die("Connection Failed : ".$conn->connect_error);
}



require_once "classes/Completion.php";
require_once "classes/Certificate.php";
require_once "classes/Notification.php";



$student_id = (int)$_SESSION['user_id'];



$assignment_id = (int)($_POST['assignment_id'] ?? 0);



if($assignment_id <= 0)
{
    header("Location:my_assignments.php");
    exit();
}





/*
=================================
GET ASSIGNMENT DETAILS
=================================
*/


$aStmt=$conn->prepare("

SELECT 

a.*,

cm.course_id

FROM assignments a


INNER JOIN course_modules cm

ON a.module_id=cm.module_id


WHERE a.assignment_id=?

");


$aStmt->bind_param("i",$assignment_id);


$aStmt->execute();


$assignmentRow=$aStmt->get_result()->fetch_assoc();



if(!$assignmentRow)
{
    die("Assignment Not Found");
}







/*
=================================
CHECK DUE DATE
=================================
*/


if(date("Y-m-d") > $assignmentRow['due_date'])
{

echo "

<script>

alert('Due Date Expired');

history.back();

</script>

";

exit();

}






/*
=================================
CHECK FILE
=================================
*/


if(empty($_FILES['assignment_file']['name']))
{

echo "

<script>

alert('Please select a file');

history.back();

</script>

";

exit();

}






$file=$_FILES['assignment_file'];



$file_name=$file['name'];

$file_tmp=$file['tmp_name'];

$file_size=$file['size'];






/*
=================================
FILE TYPE VALIDATION
=================================
*/


$allowed_extensions=array(

"pdf",
"doc",
"docx",
"jpg",
"jpeg",
"png"

);



$extension=strtolower(

pathinfo($file_name,PATHINFO_EXTENSION)

);



if(!in_array($extension,$allowed_extensions))
{


echo "

<script>

alert('Invalid File Type');

history.back();

</script>

";


exit();


}






/*
=================================
FILE SIZE VALIDATION
=================================
*/


$max_size=$assignmentRow['max_file_size'] * 1024 * 1024;



if($file_size > $max_size)
{


echo "

<script>

alert('File size exceeded limit');

history.back();

</script>

";


exit();


}






/*
=================================
UPLOAD FILE
=================================
*/


$folder="uploads/assignments/";



if(!is_dir($folder))
{
    mkdir($folder,0777,true);
}




$new_name=time()."_".basename($file_name);



$file_path=$folder.$new_name;



if(!move_uploaded_file($file_tmp,$file_path))
{

die("File Upload Failed");

}







/*
=================================
INSERT OR UPDATE SUBMISSION
=================================
*/


$check=$conn->prepare("

SELECT submission_id

FROM assignment_submissions

WHERE assignment_id=?

AND student_id=?

");



$check->bind_param(

"ii",

$assignment_id,

$student_id

);



$check->execute();



$result=$check->get_result();





if($result->num_rows>0)
{


$update=$conn->prepare("

UPDATE assignment_submissions

SET 

submitted_file=?,

submission_date=NOW(),

status='Submitted'

WHERE assignment_id=?

AND student_id=?

");



$update->bind_param(

"sii",

$file_path,

$assignment_id,

$student_id

);



$update->execute();



}

else
{


$insert=$conn->prepare("

INSERT INTO assignment_submissions

(

assignment_id,

student_id,

submitted_file,

status

)

VALUES

(?,?,?,'Submitted')

");



$insert->bind_param(

"iis",

$assignment_id,

$student_id,

$file_path

);



$insert->execute();


}








/*
=================================
NOTIFICATION
=================================
*/


$notif=new Notification($conn);



$course_id=(int)$assignmentRow['course_id'];



$notif->send(

$student_id,

"Assignment submitted: ".$assignmentRow['assignment_title'],

'assignment'

);







/*
=================================
COURSE COMPLETION CHECK
=================================
*/


$completion=new Completion($conn);



if($completion->checkAndComplete($student_id,$course_id))
{


$certificate=new Certificate($conn);



$certificate->issue(

$student_id,

$course_id

);



$notif->send(

$student_id,

"Congratulations! You completed the course. Certificate generated.",

'certificate'

);


}







echo "

<script>

alert('Assignment Submitted Successfully');

window.location='my_assignments.php';

</script>

";



?>