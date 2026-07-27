<?php

$conn = new mysqli("localhost", "root", "", "login");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$id = $_GET['id'];

// Update course
if (isset($_POST['update_course'])) {

    $course_title = $_POST['course_title'];
    $course_category = $_POST['course_category'];
    $course_level = $_POST['course_level'];
    $course_description = $_POST['course_description'];

    $duration = $_POST['duration'];
    $prerequisites = $_POST['prerequisites'];
    $learning_outcomes = $_POST['learning_outcomes'];
    $course_status = $_POST['course_status'];

    $sql = "UPDATE courses
            SET
            course_title='$course_title',
            course_category='$course_category',
            course_level='$course_level',
            course_description='$course_description',
            duration='$duration',
            prerequisites='$prerequisites',
            learning_outcomes='$learning_outcomes',
            course_status='$course_status'
            WHERE course_id='$id'";

    if ($conn->query($sql)) {
        header("Location: manage_courses.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}

// Fetch selected course
$result = $conn->query("SELECT * FROM courses WHERE course_id='$id'");
$row = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Course</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow p-4">

<h2>Edit Course</h2>

<form method="POST">

<div class="mb-3">
<label>Course Title</label>
<input type="text"
name="course_title"
class="form-control"
value="<?php echo $row['course_title']; ?>"
required>
</div>

<div class="mb-3">
<label>Course Category</label>
<input type="text"
name="course_category"
class="form-control"
value="<?php echo $row['course_category']; ?>"
required>
</div>

<div class="mb-3">
<label>Course Level</label>

<select name="course_level" class="form-control">

<option value="Beginner"
<?php if($row['course_level']=="Beginner") echo "selected"; ?>>
Beginner
</option>

<option value="Intermediate"
<?php if($row['course_level']=="Intermediate") echo "selected"; ?>>
Intermediate
</option>

<option value="Advanced"
<?php if($row['course_level']=="Advanced") echo "selected"; ?>>
Advanced
</option>

</select>

</div>

<div class="mb-3">
<label>Course Description</label>

<textarea
name="course_description"
class="form-control"
rows="4"><?php echo $row['course_description']; ?></textarea>

</div>

<div class="mb-3">
<label>Duration</label>

<input
type="text"
name="duration"
class="form-control"
value="<?php echo $row['duration']; ?>">

</div>

<div class="mb-3">
<label>Prerequisites</label>

<textarea
name="prerequisites"
class="form-control"
rows="3"><?php echo $row['prerequisites']; ?></textarea>

</div>

<div class="mb-3">
<label>Learning Outcomes</label>

<textarea
name="learning_outcomes"
class="form-control"
rows="3"><?php echo $row['learning_outcomes']; ?></textarea>

</div>

<div class="mb-3">

<label>Course Status</label>

<select name="course_status" class="form-control">

<option value="Active"
<?php if($row['course_status']=="Active") echo "selected"; ?>>
Active
</option>

<option value="Inactive"
<?php if($row['course_status']=="Inactive") echo "selected"; ?>>
Inactive
</option>

</select>

</div>

<button type="submit"
name="update_course"
class="btn btn-primary">
Update Course
</button>

<a href="manage_courses.php"
class="btn btn-secondary">
Cancel
</a>

</form>

</div>

</div>

</body>
</html>