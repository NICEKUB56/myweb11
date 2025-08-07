<?php
    include 'condb.php';

    $id = $_POST['id'];
    $sername = $_POST['sername'];
    $lastname = $_POST['lastname'];
    $Tel = $_POST['Tel'];
    $nickname = $_POST['nickname'];
    $sex = $_POST['sex'];
    $address = $_POST['address'];

    $sql = "UPDATE tbmember set sername = '$sername',lastname ='$lastname',Tel = '$Tel', nickname = '$nickname' ,sex = '$sex',address = '$address' WHERE id = '$id' ";
    $result =mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('แก้ไขข้อมูลสำเร็จ');</script>";
        echo "<script>window.location='show_member.php';</script>";
    } else {
        echo "<script>aleart('เกิดข้อผิดพลาด');</script>";
    }
    mysqli_close($conn); //ปิดการเชื่อมต่อฐานข้อมูล
?>