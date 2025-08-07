<?php
    include "condb.php";
    
    $sername = $_POST['sername'];
    $lastname = $_POST['lastname'];
    $Tel = $_POST['Tel'];
    $nickname = $_POST['nickname'];
    $sex = $_POST['sex'];
    $address = $_POST['address'];

    $sql = "INSERT INTO tbmember (sername, lastname, Tel,nickname,sex,address) VALUES ('$sername', '$lastname', '$Tel','$nickname','$sex','$address')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('บันทึกข้อมูลสำเร็จ');</script>";
        echo "<script>window.location='show_member.php';</script>";
    } else {
        echo "<script>aleart('เกิดข้อผิดพลาด');</script>";
    } 
    mysqli_close($conn); //ปิดการเชื่อมต่อฐานข้อมูล

?>