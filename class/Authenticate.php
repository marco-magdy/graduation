<?php

namespace app;

class Authenticate
{

public function SignUP(){
if (isset($_POST['signUpBtn'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $hashedpassword = password_hash($password, PASSWORD_DEFAULT);
header("Location:index.php");
if ($password != $confirm_password) {
    alert::PrintMessege('Password do not match', 'danger');
    return;
}
//else 
    //alert::PrintMessege('Sign Up Successful', 'success');


$myDB = new DB();
$insertQuery = "INSERT INTO user VALUES (NULL,?,?,?)";
$stmtobj = $myDB->connection->prepare($insertQuery);
$stmtobj->bind_param("sss", $username, $email, $hashedpassword);
$checkquiry = $stmtobj ->execute();
if ($checkquiry) {
    alert::PrintMessege('Sign Up Successful', 'success');
} 
else {
    alert::PrintMessege('Sign Up Failed', 'danger');

}}}
public function SignIn(){
if (!isset($_POST['signInBtn'])){
    return;    
}    
$email = $_POST['email'];
$password = $_POST['password'];
$myDB = new DB();
$selectQuery = "SELECT * FROM user WHERE email=?";
$stmtobj = $myDB->connection->prepare($selectQuery);
$stmtobj->bind_param("s", $email);
$checkquiry = $stmtobj ->execute();
$results = $stmtobj->get_result();
if (!$checkquiry) {
    alert::PrintMessege('Sign In Failed', 'danger');
}
if ($results->num_rows == 0) {
    alert::PrintMessege('Email not found', 'danger');
    return;
}
//alert::PrintMessege('DEBUG', 'success');
$record = $results->fetch_assoc();
if(!password_verify($password, $record['password'])){
    alert::PrintMessege('Password is incorrect', 'danger');
    return;
}
$_SESSION['user_id'] = $record['id'];
$_SESSION['username'] = $record['name'];
header("Location:index.php");

}
public function logout(){
    if(isset($_GET['logout'])){
        session_destroy();
        header("Location:SignIn.php");
    }
    
}



public function isAuthenticated(){
    return isset($_SESSION['user_id']);
}


public function redirectifauthenticated(){
    if ($this->isAuthenticated()) {
        header("Location: index.php");
    }

}
public function redirectifnotauthenticated(){
    if (!$this->isAuthenticated()) {
        header("Location: SignIn.php");
    }

}
}


