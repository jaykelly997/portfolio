<?php

session_start();
$user = $_SESSION['id'];

$message ="";

include "../schema/db.php";


// registering users
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    $price = $_POST['price'];

    if(empty($name) && empty($email) && empty($phone) && empty($course) && empty($price)){
        $message ="All field required";
    }
    elseif( empty($name)){
        $message = "name required";
    }elseif(empty($email)){
        $message = "email is required";
    }elseif(empty($phone)){
        $message = "phone number is required";
    }elseif(empty($course)){
        $message = "select a course";
    }else {
        $query= "insert into student (name, email, phone_no, course, price date_of_application) VALUES ($name, $email, $phone_number, $course, $price, TIMESTAMP )";
        $results = mysqli_query($db, $query);
        $_session['email'] = $email;
        header("location:login.php");

        if(!results){

            $message = "fail to register";
        }

    }
    
}


// to login

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    if( empty($name) && empty($password)){
        $message = "all field required";
    }elseif( empty($name)){
        $message = "name required";
    }elseif( empty($password)){
        $message = "input your password";
    }else {
        $query = "SELECT from user WHERE email ='$email' and password ='$password' ";
        $rows = $result ->fetch_assoc();

        if ($row > 1) {
            $_SESSION['email'] = $email ;
            header("location:dashboard.php");
        }else {
            $message ="user does not exist";
        }
        
    }

}







?>