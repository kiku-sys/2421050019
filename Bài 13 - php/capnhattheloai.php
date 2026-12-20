<?php
    $id = $_GET['id'];
    $sqlTheloai = "select * from the_loai where id = $id";
    $ketQua = mysqli_query($conn, $sqlTheloai);
    $theloai = mysqli_fetch_assoc($ketQua);
    if(isset($_POST['tenTheLoai'])){
            $tenTheLoai = $_POST['tenTheLoai'];
            if(!empty($tenTheLoai)){
                $sql = "UPDATE `the_loai` 
                SET `ten_the_loai`='$tenTheLoai' 
                WHERE `id`='$id'";

                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=theloai");
                }
                else{
                    echo "cập nhật không thành công!";
                }
            }else{
                echo "Vui lòng nhập đầy đủ thông tin!";
            }
        }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        
    ?>
    <h1>Cập nhật thể loại</h1>
    <form action="index.php?trang=capnhattheloai&id=<?php echo $id ?>" method="POST">
        <div>
            <p>Tên đăng nhập</p>
            <input name="tenTheLoai" value="<?php echo $theloai['ten_the_loai'] ?>" type="text">
        </div>
        <div>
           <button>Cập nhật</button>
        </div>
    </form>
</body>
</html>