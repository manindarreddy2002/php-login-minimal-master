<?php

/**
 * Class login
 * Handles user's login and logout process
 */
class Login
{

    private $db_connection = null;

    public $errors = array();

    public $messages = array();



    public function __construct()
    {

        session_start();


        // Logout
        if(isset($_GET["logout"]))
        {

            $this->doLogout();

        }


        // Login submit
        elseif(isset($_POST["login"]))
        {

            $this->doLoginWithPostData();

        }

    }




    /**
     * Login with POST data
     */
    private function doLoginWithPostData()
    {


        if(empty($_POST['user_name']))
        {

            $this->errors[]="Username field was empty.";

        }


        elseif(empty($_POST['user_password']))
        {

            $this->errors[]="Password field was empty.";

        }


        else
        {


            $this->db_connection = new mysqli(
                DB_HOST,
                DB_USER,
                DB_PASS,
                DB_NAME
            );



            if(!$this->db_connection->connect_errno)
            {


                $this->db_connection->set_charset("utf8");



                $user_name = 
                $this->db_connection->real_escape_string($_POST['user_name']);



                $sql="
                SELECT 
                user_id,
                user_name,
                user_email,
                user_password_hash,
                role

                FROM users

                WHERE user_name='$user_name'

                OR user_email='$user_name'
                ";



                $result = $this->db_connection->query($sql);



                if($result->num_rows == 1)
                {


                    $user = $result->fetch_object();



                    if(password_verify(
                        $_POST['user_password'],
                        $user->user_password_hash
                    ))
                    {


                        // ============================
                        // CREATE SESSION
                        // ============================


                        $_SESSION['user_id'] = $user->user_id;

                        $_SESSION['user_name'] = $user->user_name;

                        $_SESSION['user_email'] = $user->user_email;


                        // Store role
                        $_SESSION['user_role'] = $user->role;

                        // Compatibility with other pages
                        $_SESSION['role'] = $user->role;


                        $_SESSION['user_login_status'] = 1;




                        // ============================
                        // ROLE BASED REDIRECT
                        // ============================


                        if($user->role == "Admin")
                        {

                            header("Location:admin_dashboard.php");
                            exit();

                        }



                        elseif($user->role == "Instructor")
                        {

                            header("Location:instructor_dashboard.php");
                            exit();

                        }



                        elseif($user->role == "Student")
                        {

                            header("Location:student_dashboard.php");
                            exit();

                        }



                        else
                        {

                            header("Location:index.php");
                            exit();

                        }



                    }

                    else
                    {

                        $this->errors[]="Wrong password. Try again.";

                    }


                }

                else
                {

                    $this->errors[]="This user does not exist.";

                }



            }

            else
            {

                $this->errors[]="Database connection problem.";

            }


        }


    }






    /**
     * Logout
     */
    public function doLogout()
    {

        $_SESSION=array();

        session_destroy();


        $this->messages[]="You have been logged out.";

    }






    /**
     * Check login status
     */
    public function isUserLoggedIn()
    {

        if(
            isset($_SESSION['user_login_status'])
            &&
            $_SESSION['user_login_status']==1
        )
        {

            return true;

        }


        return false;

    }


}

?>