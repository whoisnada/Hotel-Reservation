<?php 
    session_start();
    include('server.php');

    $errors = array();

    if(isset($_POST['login_user'])){
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);

        if(empty($username)) {
            array_push($errors, "Username is required");
        }

        if(empty($password)) {
            array_push($errors, "Password is required");
        }

        if (count($errors) == 0) {
            $password = md5($password);
            $query = " SELECT username, password FROM user WHERE username = '$username'or password = '$password'LIMIT 1";
            $result = mysqli_query($conn, $query);


            if (mysqli_num_rows($result) == 1) {
                $_SESSION['username'] = "$username";
                $_SESSION['success'] = "Your are now logged in";
                header("location: index.php");
            } else {
                array_push($errors, "Wrong username/password combination ");
                $_SESSION['error'] = "Wrong username or password try again! ".mysqli_num_rows($result);
                header("location: register.php");
            }            
        }
    }
?>
