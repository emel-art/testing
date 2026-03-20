<?php
include 'config.php';

if(isset($_POST['update'])){
    $id = $_POST['id'];

    $conn->query("UPDATE students SET
        student_id='$_POST[student_id]',
        first_name='$_POST[first_name]',
        last_name='$_POST[last_name]',
        gender='$_POST[gender]',
        section='$_POST[section]',
        birthdate='$_POST[birthdate]',
        age='$_POST[age]',
        father_name='$_POST[father]',
        mother_name='$_POST[mother]',
        address='$_POST[address]',
        contact='$_POST[contact]'
        WHERE id=$id
    ");

    header("Location: students.php?msg=Student updated successfully!");
}
?>