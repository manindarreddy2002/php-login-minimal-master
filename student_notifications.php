<?php

if(session_status()==PHP_SESSION_NONE)
{
    session_start();
}


if(!isset($_SESSION['user_id']))
{
    header("Location:index.php");
    exit();
}



$conn=new mysqli("localhost","root","","login");


if($conn->connect_error)
{
    die("Connection Failed : ".$conn->connect_error);
}


require_once "classes/Notification.php";


$student_id=$_SESSION['user_id'];


$notification=new Notification($conn);



// Mark all notifications read

if(isset($_GET['read']))
{
    $notification->markAllRead($student_id);

    header("Location:student_notifications.php");
    exit();
}




$notifications=$notification->getByStudent($student_id);


$unread=$notification->countUnread($student_id);


?>



<!DOCTYPE html>

<html>

<head>


<title>
My Notifications
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



<style>


body{

background:#f4f7fc;

font-family:Arial,Helvetica,sans-serif;

}



.card{

border:none;

border-radius:18px;

box-shadow:0 5px 15px rgba(0,0,0,.1);

}



.header{

background:linear-gradient(135deg,#6610f2,#0d6efd);

color:white;

padding:35px;

border-radius:18px 18px 0 0;

}



.notification{

border-radius:15px;

padding:20px;

margin-bottom:15px;

}



.unread{

background:#fff3cd;

border-left:6px solid #ffc107;

}



.read{

background:#f8f9fa;

border-left:6px solid #198754;

}



.badge{

font-size:14px;

}



.btn{

border-radius:12px;

}



</style>



</head>



<body>



<div class="container mt-5">



<div class="card">



<div class="header">


<div class="row align-items-center">


<div class="col-md-8">


<h2>

<i class="bi bi-bell-fill"></i>

My Notifications

</h2>



<p class="mb-0">

Stay updated with your LMS activities

</p>


</div>



<div class="col-md-4 text-center">


<i class="bi bi-bell"

style="font-size:80px;"></i>


</div>



</div>


</div>





<div class="card-body p-4">





<div class="d-flex justify-content-between mb-4">


<h5>


Total Notifications :

<span class="badge bg-primary">

<?php echo count($notifications); ?>

</span>


</h5>



<h5>


Unread :

<span class="badge bg-danger">

<?php echo $unread; ?>

</span>


</h5>



</div>





<div class="text-end mb-4">


<a href="student_notifications.php?read=1"

class="btn btn-success">


<i class="bi bi-check-all"></i>

Mark All Read


</a>


</div>







<?php


if(count($notifications)>0)

{


foreach($notifications as $note)

{


?>



<div class="notification 

<?php echo $note['is_read']==0 ? 'unread':'read'; ?>">





<h5>


<?php


if($note['type']=="certificate")

{

?>


<i class="bi bi-award-fill text-warning"></i>


<?php

}

elseif($note['type']=="assignment")

{

?>


<i class="bi bi-file-earmark-text text-primary"></i>


<?php

}

elseif($note['type']=="lesson")

{

?>


<i class="bi bi-book text-success"></i>


<?php

}

else

{

?>


<i class="bi bi-info-circle text-info"></i>


<?php

}


?>


<?php echo ucfirst($note['type']); ?>



<?php

if($note['is_read']==0)

{

?>

<span class="badge bg-danger">

New

</span>


<?php

}

?>


</h5>






<p class="mb-2">

<?php echo htmlspecialchars($note['message']); ?>

</p>





<small class="text-muted">


<i class="bi bi-clock"></i>


<?php echo $note['created_at']; ?>


</small>



</div>




<?php


}


}

else

{


?>



<div class="alert alert-info text-center p-4">


<h5>


<i class="bi bi-bell-slash"></i>


No Notifications Available


</h5>


</div>



<?php


}


?>






<a href="student_dashboard.php"

class="btn btn-secondary">


<i class="bi bi-arrow-left"></i>


Back Dashboard


</a>




</div>


</div>


</div>



</body>


</html>