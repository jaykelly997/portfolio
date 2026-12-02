<?php

session_start();
$user = $_SESSION['id'];

$message ="";

include "db.php";


if(isset($_GET["id"])){
    $query = "SELECT * FROM user WHERE id= $id ";
    $row =$result->fetch_assoc($query);

    if($row > 1){

    }
}

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $courses = $_POST['course'];
    $gender = $_POST['gender'];
    $phone = $_POST['phone'];
    $DOB = $_POST['birth'];

    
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
        $query= "UPDATE users SET name='$name', email='$email', phone_no ='$phone', DOB ='$DOB'  ";
        $results = mysqli_query($db, $query);
        $_session['email'] = $email;
        header("location:login.php");

        if(!results){
            
            $message = "fail to register";
        }

    }

}

?>