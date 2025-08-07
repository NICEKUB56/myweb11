<?php
   include 'condb.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css">
    <title>หน้าแสดงข้อมูลสมาชิก</title>
</head>
<body>
    <div class="container">
    <div class= "h3 text-center alert alert-secondary mb-4 mt-4">ข้อมูลสมาชิก</div>
    <a href="fr_member.php" class="btn btn-success mb-4">เพิ่มข้อมูลสมาชิก</a>
    
    <table class="table table-striped">
    <tr>
        <th>รหัสสมาชิก</th>
        <th>ชื่อสมาชิก</th>
        <th>นามสกุล</th>
        <th>ชื่อเล่น</th>
        <th>เพศ</th>
        <th>ที่อยู่</th>
        <th>เบอร์โทรศัพท์</th>
        <th>Edit</th>
        <th>Delate</th>
    </tr>
        <?php
            $sql = "SELECT * FROM tbmember";
            $result = mysqli_query($conn, $sql);
        
            while ($row = mysqli_fetch_array($result)) {
        ?>
    <tr>
        <td><?=$row['id']?></td>
        <td><?=$row['sername']?></td>
        <td><?=$row['lastname']?></td>
        <td><?=$row['nickname']?></td>
        <td><?=$row['sex']?></td>
        <td><?=$row['address']?></td>
        <td><?=$row['Tel']?></td>
        <td><a href="edit_member.php?id=<?=$row["id"]?>" class = "btn btn-warning" >Edit</a></td>
        <td><a href="delete_member.php?id=<?=$row["id"] ?>" class = "btn btn-danger" onclick="Del(this.href); return false;"> Delete</a></td>
        </tr>
        <?php
            }
            mysqli_close($conn); //ปิดการเชื่อมต่อฐานข้อมูล
            
        ?>
    </table>
    </div>
</body>
</html>

<script language= "JavaScript">;
    function Del(mypage) {
        var agree = confirm("ยืนยันการลบข้อมูล");
        if (agree) {
            window.location = mypage;
        }

    }
    
</script>