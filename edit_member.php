<?php
    include 'condb.php';

        $id = $_GET['id'];
         $sql = "SELECT * FROM tbmember WHERE id ='$id' "; 
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_array($result);
?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css">
        <title>แก้ไขข้อมูลสมาชิก</title>
    </head>
    <body>
    <div class="container">
     <div class="row">
    
        
            <div class="col-sm-6">
    <div class= "h3 text-center alert alert-primary">เเก้ไขข้อมูลสมาชิก</div>


     <form method="POST" action="update_member.php">
            <label>รหัสสมาชิก</label>
            <input type="text" name="id" value="<?=$row['id']?>" class="form-control mb-3" readonly>
            
            <label>ชื่อสมาชิก</label>
            <input type="text" name="sername" value="<?=$row['sername'] ?>" class="form-control"><br>
            
            <label>นามสกุล</label>
            <input type="text" name="lastname" value="<?=$row['lastname'] ?>" class="form-control"><br>

            <label>ชื่อเล่น</label>
            <input type="text" name="nickname" value="<?=$row['nickname'] ?>" class="form-control"><br>

            <label>เพศ</label>
            <input type="text" name="sex" value="<?=$row['sex'] ?>" class="form-control"><br>

            <label>ที่อยู่</label>
            <input type="text" name="address" value="<?=$row['address'] ?>" class="form-control"><br>

            <label>เบอร์โทร</label>
            <input type="number" name="Tel"  value="<?=$row['Tel'] ?>" class="form-control"><br>

            <input type="submit" value="แก้ไขข้อมูล" class="btn btn-primary mt-3">
            <a href="show_member.php" class="btn btn-danger">ยกเลิก</a>
        </form>
</div>
</body>
</html>