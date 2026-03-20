<?php
session_start();
include 'config.php';

// REGISTER
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = md5($_POST['password']);
    $confirm = md5($_POST['confirm']);

    if($pass == $confirm){
        $conn->query("INSERT INTO users(name,email,password) VALUES('$name','$email','$pass')");
        header("Location: login.php");
    } else {
        echo "Password not match!";
    }
}

// LOGIN
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass = md5($_POST['password']);

    $res = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$pass'");
    
    if($res->num_rows > 0){
        $_SESSION['user'] = $email;
        header("Location: dashboard.php");
    } else {
        echo "Invalid login!";
    }
}

// RESET PASSWORD
if(isset($_POST['reset'])){
    $email = $_POST['username'];
    $old = md5($_POST['old_password']);
    $new = md5($_POST['new_password']);

    $res = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$old'");
    
    if($res->num_rows > 0){
        $conn->query("UPDATE users SET password='$new' WHERE email='$email'");
        echo "Password updated!";
    } else {
        echo "Wrong credentials!";
    }
}

// ADD STUDENT
if(isset($_POST['add_student'])){

    $conn->query("INSERT INTO students
    (student_id, gender, first_name, last_name, grade, section, birthdate, age, father_name, mother_name, address, contact, status)
    
    VALUES(
    '$_POST[student_id]',
    '$_POST[gender]',
    '$_POST[first_name]',
    '$_POST[last_name]',
    '$_POST[grade]',
    '$_POST[section]',
    '$_POST[birthdate]',
    '$_POST[age]',
    '$_POST[father]',
    '$_POST[mother]',
    '$_POST[address]',
    '$_POST[contact]',
    'Active'
    )");

    header("Location: students.php?msg=Student added successfully!");
}

    header("Location: students.php");

?>