<?php

/**
 * A simple, clean and secure PHP Login Script / MINIMAL VERSION
 *
 * Uses PHP SESSIONS, modern password-hashing and salting and gives the basic functions a proper login system needs.
 *
 * @author Panique
 * @link https://github.com/panique/php-login-minimal/
 * @license http://opensource.org/licenses/MIT MIT License
 */

// checking for minimum PHP version
if (version_compare(PHP_VERSION, '5.3.7', '<')) {
    exit("Sorry, Simple PHP Login does not run on a PHP version smaller than 5.3.7 !");
} else if (version_compare(PHP_VERSION, '5.5.0', '<')) {
    require_once("libraries/password_compatibility_library.php");
}

// include database config
require_once("config/db.php");

// load login class
require_once("classes/Login.php");

// create login object
$login = new Login();

// check login status
if ($login->isUserLoggedIn() == true) {

    // Admin
    if ($_SESSION['user_role'] == "Admin") {

        include("admin_dashboard.php");

    }

    // Instructor
    elseif ($_SESSION['user_role'] == "Instructor") {

        include("instructor_dashboard.php");

    }

    // Student
    elseif ($_SESSION['user_role'] == "Student") {

        include("student_dashboard.php");

    }

    // Invalid role
    else {

        echo "<h2>Invalid User Role</h2>";

    }

} else {

    include("views/not_logged_in.php");

}

?>