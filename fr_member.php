<?php
include 'condb.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css">
    <title>เพิ่มข้อมูลสมาชิก</title>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
    <div class= "h3 text-center alert alert-primary">เพิ่มข้อมูลสมาชิก</div>
        <form method="POST" action="insert_member.php">
        <div class="container">
            <label>ชื่อสมาชิก</label>
            <input type="text" name="sername" class="form-control"><br>
            
            <label>นามสกุล</label>
            <input type="text" name="lastname" class="form-control"><br>
            
            <label>เบอร์โทร</label>
            <input type="number" name="Tel" class="form-control"><br>

            <label>ชื่อเล่น</label>
            <input type="text" name="nickname" class="form-control"><br>

            <label>เพศ</label>
            <input type="text" name="sex" class="form-control"><br>

            <label>ที่อยู่</label>
            <input type="text" name="address" class="form-control"><br>

            <input type="submit" value="บันทึกข้อมูล" class="btn btn-primary mt-3">
            <a href="show_member.php" class="btn btn-danger">ยกเลิก</a>
        </form>
</div>
</body>
</html>